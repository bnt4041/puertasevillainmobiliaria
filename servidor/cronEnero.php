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
$dia = 5;
$mes = date('m');
$ano = date('Y');
//$dia = 5;
$fecha = date("Y-m-d");
 
//  -------------------------------------------------------------- Generar recibos Propietarios a Cliente

$base = new BD();
$reciboClass = new contratoInquilino();
$Cliente = new BD();
$consulta = $base->query("SELECT * FROM contratoUsuario WHERE dia_pago = $dia");

foreach ($consulta as $recibo){
    if ($recibo['autofactura'] == 1 && $recibo['vigente'] == 1 ){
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
