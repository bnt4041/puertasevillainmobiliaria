<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include __DIR__.'/../conf/conf.php';
include __DIR__."/info.php";
include __DIR__."/class/BD.php";
include __DIR__."/class/hookAR.php";

$pref = $dolibarr_main_db_prefix;
$urlRoot = $dolibarr_main_document_root;

//var_dump($dolibarr_main_db_user);
//variables
$baseAR = new BD($dolibarr_main_db_user, $dolibarr_main_db_pass, $dolibarr_main_db_host, $dolibarr_main_db_name);
$hookAR = new hookAR($dolibarr_main_db_user, $dolibarr_main_db_pass, $dolibarr_main_db_host, $dolibarr_main_db_name,$pref,$urlRoot);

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

// if(isset($_REQUEST['mailto'])){
//     //echo "hola!";
//     print_r($configMail);
//     //print_r($configMail);
//     $envio =  enviarParte($configMail,"bbarrios@alrescate.com","info@gestion.carrerovera.es","PRUEBA","<h1>AL RESCATE</h1>",[]);
//     echo $envio;
// }

