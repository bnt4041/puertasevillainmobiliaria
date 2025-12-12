<?php

include_once "servidor.php";
include_once "whatsapp.php";

// Generar objetos

$base = new BD();
$whatsapp = new Whatsapp();


//GENERAR DIA
$dia = date('d');
$mes = date('m');
$ano = date('Y');
//$dia = 5;
$fecha = date("Y-m-d");
$mesArray = $base->query("SELECT nombre from meses where mes=".$mes);
$mesEscrito = $mesArray[0]['nombre'];




/////////// ENVIO RECORDATORIO PAGO INQUILINOS

$listado = $base->query("SELECT dia_pago,vivienda.direccion, CONCAT(nombre,' ',apellido1,' ',apellido2) AS 'inquilino', telefono, (SELECT iban FROM tercero WHERE contratoUsuario.propietario_id = tercero.id) AS 'iban' FROM contratoUsuario LEFT JOIN tercero ON contratoUsuario.inquilino_id = tercero.id LEFT JOIN vivienda ON vivienda.id = contratoUsuario.vivienda_id WHERE contratoUsuario.vigente = 1 AND dia_pago = ".$dia);
$mensajeArray = $base->query("SELECT descripcion from config where seccion = 'whatsapp'");
$mensaje = $mensajeArray[0]['descripcion'];
foreach ($listado as $recibo){
    $mensaje = str_replace('%%MES%%',$mesEscrito,$mensaje);
    $mensaje = str_replace('%%ccc%%',$recibo['iban'],$mensaje);
    $mensaje = strip_tags($mensaje);
    $telefono = "34".$recibo['telefono'];
    $envio = $whatsapp -> envioMensaje($telefono,$mensaje);
    $keysLog = ["tipo","descripcion"];
    $valoresLog=["aviso Whatsapp","Se avisa al inquilino de la vivienda ".$recibo['direccion']." del pago del mes de ".$mesEscrito];
    $log = $base->nuevoRegistro("log", $keysLog,$valoresLog);
    echo $envio;
}
    
    
?>