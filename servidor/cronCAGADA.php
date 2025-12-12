<?php

/* 
 * @author: Benito Barrios
 * Voluta Estudio
 * Tareas Programadas Cron
 */

// Includes

include_once "servidor.php";
include_once "whatsapp.php";

//GENERAR DIA
$dia = date('d');
$mes = date('m');
$ano = date('Y');
//$dia = 5;
$fecha = date("Y-m-d");
 
//  -------------------------------------------------------------- Generar recibos Propietarios a Cliente

$base = new BD();
$reciboClass = new contratoInquilino();
$Cliente = new BD();
$consulta = $base->query("SELECT * FROM contratoUsuario WHERE vigente=1 AND id = 837 ");
echo "SELECT * FROM contratoUsuario WHERE vigente=1 AND id = 837 ";
foreach ($consulta as $recibo){
    if ($recibo['autofactura'] == 1 && $recibo['vigente'] == 1 ){
        echo "hola";
       $recibo['usuario'] = "0";
       $recibo['fecha'] = $fecha;
       $mesEscrito = $base->query("SELECT nombre from meses where mes=".date("m"));
       $recibo['descripcion'] = "Mensualidad perteneciente al mes de ".$mesEscrito[0]['nombre'];
       //creacion recibo  
       $reciboId = $reciboClass->nuevaFactura($recibo);
       if(!is_null($reciboId)){
                $keys = ['nombre','descripcion','categoria','tipo','importe','fecha','idInquilino','idPropietario','idVivienda'];
                $valores = ["alquiler",$recibo['descripcion'],'Alquiler','1',$recibo['importe'],$fecha,$recibo['inquilino_id'],$recibo['propietario_id'],$recibo['vivienda_id']]; 
                //apunte contabilidad
                $conta = $base->nuevoRegistro("contabilidad", $keys,$valores);
                $datos = $Cliente->registroID('facturas', $reciboId);
                $inquilino = $Cliente->selectMYSQL("inquilino_id", "contratoUsuario", "vigente = 1 AND vivienda_id = ".$datos['vivienda_id']);
                $datosInquilino = $Cliente->registroID('tercero',$inquilino[0][0]);
                //Preparación de datos
                $fechaSalida = date_create_from_format('Y-m-d',$datos['fecha']);
                $datos['fechaDocumento'] = date_format($fechaSalida,'d-m-Y');
                $datos['nombreInquilino'] = $datosInquilino['nombre']." ".$datosInquilino['apellido1']." ".$datosInquilino['apellido2'];
                $datos['direccionInquilino'] = $datosInquilino['direccion'];
                $datos['emailInquilino'] = $datosInquilino['email'];
                $datos['bi'] = $datos['importe']." €";
                $datos['total'] = round($datos['importe']*(100+$datos['iva'])/100,2)." €";
                $datos['referencia'] =  $datos['id'];
                //enviaPDF('plantilla/rec-inquilino/plantillaRecibo.html',$datos,"../files/reciboInquilino",$datos['emailInquilino'],$recibo['descripcion'],"Tienes un nuevo Recibo");
                $keysLog = ["tipo","descripcion"];
                $valoresLog=["alquiler","Se realiza recibo de la vivienda ".$datos['direccionInquilino']." del mes de ".$mesEscrito[0][0]];
                $log = $base->nuevoRegistro("log", $keysLog,$valoresLog);

        }
       
       echo $reciboId."<br>"; 
    }
}


//-----------------------------------------------------------------------Generar Informes a cliente

// generamos fechas
$diaUno = date("Y-m-d",strtotime($ano."-".$mes."-01"));
$ffinicio = date("Y-m-d",strtotime($diaUno."- 1 month"));
$ffin = date("Y-m-d",strtotime($diaUno."- 1 day"));
$mes = $base->query("SELECT nombre from meses where mes=".date("m"));
$mesEscrito = $base->query("SELECT nombre FROM meses WHERE mes=".date("m",strtotime($diaUno."- 1 month")));
// Revisamos por propietarios autoinforme y dias de informe
$listaProp = $base->query("SELECT id FROM tercero WHERE autoinforme = '1' AND diaInforme = $dia");
// Creamos informes
$keys = ["propietario_id","finicio","ffin","factura","contabilidad","caja","mantenimiento","observaciones"];
foreach($listaProp as $fila){
    $propietario_id = $fila['id'];
    $datosProp = $base->registroID("tercero",$propietario_id);
    $valores = [$propietario_id,$ffinicio,$ffin,$datosProp['facturaInforme'],$datosProp['conInforme'],$datosProp['balInforme'],$datosProp['rmaInforme'],"Informe generado mensual"];
    // creamos informe
    $informeNuevo = $base->nuevoRegistro("informe", $keys,$valores);
    // creamos log
    $keysLog = ["tipo","descripcion"];
    $valoresLog=["informes","Se realiza informe al propietario: ".$datosProp['nombre']." ".$datosProp['apellido1']." ".$datosProp['apellido2']." del mes de ".$mesEscrito[0][0]." de ".$ano];
    $log = $base->nuevoRegistro("log", $keysLog,$valoresLog);
    //enviamos por email
    $datos = generaDatosInforme($informeNuevo);
    enviaPDF('plantilla/informe/plantllaInforme.html',$datos,"../files/informes",$datosProp['email'], "Informe de sus inmuebles del mes de ".$mesEscrito[0][0], "Informe mensual de sus inmuebles");
    echo $fila['id'];
} 


//------------------------------------------------------------- Generar Pagos recurrentes
//buscar Pagos recurrentes hace 1 mes
$fanterior = date("Y-m-d",strtotime($fecha."- 1 month"));
$gastos = $base->query("SELECT * FROM contabilidad where fecha = '".$fanterior."' and recurrente = '1'");

foreach ($gastos as $apunte){
    //Hacemos nuevo apunte
    $valores = $apunte;
    $id = $apunte['id'];
    $valores = [
        $apunte['nombre'],$apunte['descripcion'],$apunte['categoria'],$apunte['tipo'],$apunte['importe'],$apunte['estado'],$apunte['cantidadPagada'],$fecha,$apunte['observacion'],$apunte['idInquilino'],$apunte['idPropietario'],$apunte['idVivienda'],$apunte['recurrente'],$apunte['pagadoDefecto']
    ];
    $datosViv = $base->registroID("vivienda",$apunte['idVivienda']);
    $keysConta = ['nombre','descripcion','categoria','tipo','importe','estado','cantidadPagada','fecha','observacion','idInquilino','idPropietario','idVivienda','recurrente','pagadoDefecto'];
    $registro = $base->nuevoRegistro("contabilidad",$keysConta,$valores);
    //Desmarcamos el recurrente al antiguo apunte
    $modifica = $base->modificaID("contabilidad", $id,"recurrente","0");
    // creamos log
    $keysLog = ["tipo","descripcion"];
    $valoresLog=["Contabilidad","Se crea apunte recurrente nº: ".$registro." a la vivienda ".$datosViv['direccion']." por el concepto de: ".$apunte['nombre']];
    $log = $base->nuevoRegistro("log", $keysLog,$valoresLog);
}


//--------------------------------------------------------- Envio recordatorio WSP 5 días

$diaPago = date("d",strtotime($fecha."- 5 day"));
$recordatorios = $base->query("SELECT id,propietario_id,importe,dia_pago,ccc,inquilino_id,vigente from contratoUsuario WHERE vigente = 1 and dia_pago ='".$diaPago."'");

$wsp = new Whatsapp();
//recorro contratos
foreach ($recordatorios as $recContrato){
    $cuenta = "";
    $mensaje = $base->consultaID("config",'1','descripcion');
    $telefono = $base->consultaID("tercero", $recContrato['inquilino_id'],'telefono');
    $mesEscrito = $base->query("SELECT nombre FROM meses WHERE mes=".date("m",strtotime($fecha)));
    if (empty($recContrato['ccc']) || is_null($recContrato['ccc'])){
        $cuenta = $base->consultaID("tercero", $recContrato['propietario_id'],'iban');
    }else{
        $cuenta = $recContrato['ccc'];
    }
    $mensaje = str_replace('%%ccc%%',$cuenta,$mensaje);
    $mensaje = str_replace('%%MES%%',$mesEscrito[0][0],$mensaje);
    $mensaje = strip_tags($mensaje);
    $envio  = $wsp->envioMensaje($telefono,$mensaje);
    echo "<br>envio a ".$base->consultaID("tercero", $recContrato['inquilino_id'],'nombre');
    echo "<hr>";
    echo "telefono: $telefono / Mensaje: $mensaje.<br>";
    echo "<br> $cuenta";

   
}

//--------------------------------------------------------- ERROR WSP 5 días DIA 1

$diaPago = date("d",strtotime($fecha."- 6 day"));
$recordatorios = $base->query("SELECT id,propietario_id,importe,dia_pago,ccc,inquilino_id,vigente from contratoUsuario WHERE vigente = 1 and dia_pago ='".$diaPago."'");

$wsp = new Whatsapp();
//recorro contratos
foreach ($recordatorios as $recContrato){
    if($recContrato['propietario_id']!='182'){
        $cuenta = "";
    //$mensaje = $base->consultaID("config",'1','descripcion');
    $mensaje = "_Este es un mensaje automático_ 
    Estimados inquilinos, el mensaje recibido en el día de ayer donde se daba los datos de la cuenta bancaria para hacer el pago del alquiler *es erróneo*.
    Si has realizado el pago en esta cuenta mal indicada, póngase en contacto con nosotros. 
    Si no has hecho el pago aún, le indico la cuenta bancaria correcta: %%ccc%%, rogamos nos envíen el justificante.

    El mensaje anterior, será eliminado.
    
    🏢_Morriña Real Estate_🏢

    *Disculpe las molestias*";
    $telefono = $base->consultaID("tercero", $recContrato['inquilino_id'],'telefono');
    $mesEscrito = $base->query("SELECT nombre FROM meses WHERE mes=".date("m",strtotime($fecha)));
    if (empty($recContrato['ccc']) || is_null($recContrato['ccc'])){
        $cuenta = $base->consultaID("tercero", $recContrato['propietario_id'],'iban');
    }else{
        $cuenta = $recContrato['ccc'];
    }
    $mensaje = str_replace('%%ccc%%',$cuenta,$mensaje);
    $mensaje = str_replace('%%MES%%',$mesEscrito[0][0],$mensaje);
    $mensaje = strip_tags($mensaje);
    $envio  = $wsp->envioMensaje($telefono,$mensaje);
    echo "<br>envio a ".$base->consultaID("tercero", $recContrato['inquilino_id'],'nombre');
    echo "<hr>";
    echo "telefono: $telefono / Mensaje: $mensaje.<br>";
    }
    

   
}



