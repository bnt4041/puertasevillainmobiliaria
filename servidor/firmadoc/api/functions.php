<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include __DIR__."/info.php";
include __DIR__."/class/BD.php";

//variables

$baseAR = new BD_AR($bd['usuario'],$bd['pass'], $bd['servidor'],$bd['bbdd']);
//variables
$fechaHora = date("Y-m-d H:i:s");
$hoy = date("Y-m-d");
$hora = date("H:i:s");

// //funciones
include_once __DIR__."/class/funciones.php";

//var_dump($baseAR->accesoBD());
// if(isset($_REQUEST['prueba'])){
//     //echo "hola";
//     var_dump($baseAR->registroRowid("vol_user","1"));
// }

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


if(isset($_REQUEST['mailto'])){
    //echo "hola!";
    print_r($configMail);
    $cabeceras = 'From: info@vs78.alrescate.com' . "\r\n" .
    'Reply-To: info@vs78.alrescate.com' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();
    //$envio =  enviarParte($configMail,$_REQUEST['mailto'],"PRUEBA","<h1>AL RESCATE</h1>",[]);
    mail($_REQUEST['mailto'],'prueba','prueba',$cabeceras);
    //echo $envio;
}