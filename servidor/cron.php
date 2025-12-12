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
//$dia = date('d');
$dia = 1;
$mes = date('m');
$ano = date('Y');
//$dia = 5;
$fecha = date("Y-m-d");
 
//  -------------------------------------------------------------- Generar recibos Propietarios a Cliente

$base = new BD();
$reciboClass = new contratoInquilino();
$Cliente = new BD();
$consulta = $base->query("SELECT * FROM contratoUsuario WHERE vigente=1");
// echo "SELECT * FROM contratoUsuario WHERE vigente=1 and dia_pago = $dia";
echo count($consulta)."<br>";
foreach ($consulta as $recibo){
    echo "RECIBO: ";
    //print_r($recibo);
    echo "<br>";
       $recibo['usuario'] = "0";
       $recibo['fecha'] = $fecha;
       $mesEscrito = $base->query("SELECT nombre from meses where mes=".date("m"));
     
       $recibo['descripcion'] = "Mensualidad perteneciente al mes de ".$mesEscrito[0]['nombre'];
       echo $recibo['descripcion']." |-> ";
       //echo $recibo['descripcion'];
       //var_dump($recibo);
       //creacion recibo  
       $reciboId = $reciboClass->nuevaFactura($recibo);
       echo $reciboId;
       $keys = ['vivienda_id','propietario_id','fecha','descripcion','importe','pagada','creador_id'];
       $valores = [$recibo['vivienda_id'],$recibo['propietario_id'],$recibo['fecha'],$recibo['descripcion'],$recibo['importe'],0,$recibo['usuario']];
       //print_r($valores);
       $reciboId = $base->nuevoRegistro("facturas",$keys,$valores);
       echo "recibo: ".$reciboId." | "; 
       $keysLog = ["tipo","descripcion"];
       $valoresLog=["alquiler","Se realiza recibo de la vivienda ".$datos['direccionInquilino']." del mes de ".$mesEscrito[0][0]];
       $log = $base->nuevoRegistro("log", $keysLog,$valoresLog);
       echo "log: ".$log." | "; 
       if(!is_null($reciboId)){
                $keys = ['nombre','descripcion','categoria','tipo','importe','fecha','idInquilino','idPropietario','idVivienda','cts'];
                $valores = ["alquiler",$recibo['descripcion'],'Alquiler','1',$recibo['importe'],$fecha,$recibo['inquilino_id'],$recibo['propietario_id'],$recibo['vivienda_id'],date("Y-m-d H:i:s")]; 
                //apunte contabilidad
                //print_r($valores);
                //echo "<br>";
                $conta = $base->nuevoRegistro("contabilidad", $keys,$valores);
                echo "conta: ".$conta." | "; 

        }
       
       echo $reciboId."<br>"; 
    
}


//-----------------------------------------------------------------------Generar Informes a cliente

// // generamos fechas
// $diaUno = date("Y-m-d",strtotime($ano."-".$mes."-01"));
// $ffinicio = date("Y-m-d",strtotime($diaUno."- 1 month"));
// $ffin = date("Y-m-d",strtotime($diaUno."- 1 day"));
// $mes = $base->query("SELECT nombre from meses where mes=".date("m"));
// $mesEscrito = $base->query("SELECT nombre FROM meses WHERE mes=".date("m",strtotime($diaUno."- 1 month")));
// // Revisamos por propietarios autoinforme y dias de informe
// $listaProp = $base->query("SELECT id FROM tercero WHERE autoinforme = '1' AND diaInforme = $dia");
// // Creamos informes
// $keys = ["propietario_id","finicio","ffin","factura","contabilidad","caja","mantenimiento","observaciones"];
// foreach($listaProp as $fila){
//     $propietario_id = $fila['id'];
//     $datosProp = $base->registroID("tercero",$propietario_id);
//     $valores = [$propietario_id,$ffinicio,$ffin,$datosProp['facturaInforme'],$datosProp['conInforme'],$datosProp['balInforme'],$datosProp['rmaInforme'],"Informe generado mensual"];
//     // creamos informe
//     $informeNuevo = $base->nuevoRegistro("informe", $keys,$valores);
//     // creamos log
//     $keysLog = ["tipo","descripcion"];
//     $valoresLog=["informes","Se realiza informe al propietario: ".$datosProp['nombre']." ".$datosProp['apellido1']." ".$datosProp['apellido2']." del mes de ".$mesEscrito[0][0]." de ".$ano];
//     $log = $base->nuevoRegistro("log", $keysLog,$valoresLog);
//     //enviamos por email
//     $datos = generaDatosInforme($informeNuevo);
//     enviaPDF('plantilla/informe/plantllaInforme.html',$datos,"../files/informes",$datosProp['email'], "Informe de sus inmuebles del mes de ".$mesEscrito[0][0], "Informe mensual de sus inmuebles");
//     echo $fila['id'];
// } 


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

// //GENERAR DIA
// $dia = date('d');
// $mes = date('m');
// $ano = date('Y');
// //$dia = 5;
// $fecha = date("Y-m-d");
// // ENVIO CRON PUNTUAL
// $diaUno = date("Y-m-d",strtotime($ano."-".$mes."-01"));
// $ffinicio = date("Y-m-d",strtotime($diaUno."- 1 month"));
// $ffin = date("Y-m-d",strtotime($diaUno."- 1 day"));
// $mes = $base->query("SELECT nombre from meses where mes=".date("m"));
// $mesEscrito = $base->query("SELECT nombre FROM meses WHERE mes=".date("m",strtotime($diaUno."- 1 month")));
// // Revisamos por propietarios autoinforme y dias de informe
// $listaProp = $base->query("SELECT id FROM tercero WHERE autoinforme = '1'");
// // Creamos informes
// $keys = ["propietario_id","finicio","ffin","factura","contabilidad","caja","mantenimiento","observaciones"];
// foreach($listaProp as $fila){
//     echo $fila['id'];
//     $propietario_id = $fila['id'];
//     $datosProp = $base->registroID("tercero",$propietario_id);
//     $valores = [$propietario_id,$ffinicio,$ffin,$datosProp['facturaInforme'],$datosProp['conInforme'],$datosProp['balInforme'],$datosProp['rmaInforme'],"Informe generado mensual"];
//     // creamos informe
//     $informeNuevo = $base->nuevoRegistro("informe", $keys,$valores);
//     // creamos log
//     $keysLog = ["tipo","descripcion"];
//     $valoresLog=["informes","Se realiza informe al propietario: ".$datosProp['nombre']." ".$datosProp['apellido1']." ".$datosProp['apellido2']." del mes de ".$mesEscrito[0][0]." de ".$ano];
//     $log = $base->nuevoRegistro("log", $keysLog,$valoresLog);
//     //enviamos por email
//     $datos = generaDatosInforme($informeNuevo);
//     enviaPDF('plantilla/informe/plantllaInforme.html',$datos,"../files/informes",$datosProp['email'], "Informe de sus inmuebles del mes de ".$mesEscrito[0][0], "Informe mensual de sus inmuebles.");
//     echo $fila['id'];
// } 

