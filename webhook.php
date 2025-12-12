<?php

include_once('servidor/BD.php');
$base = new BD();
/* Leemos los datos proporcionados en los parámetros GET */
$datos = $_REQUEST;
$datos2 = $_POST;
var_dump($datos);
/* Guardamos la información en un archivo de registro */
file_put_contents(
  'registro.log',
   date("Y-m-d H:i:s").": ".$datos['csv']." - ESTADO: ".$datos['estado']. PHP_EOL,

  FILE_APPEND
);

//NOMBRE DEL PDF
$nombre = substr($_FILES['docoriginal']['name'],0,-4);

foreach ($_FILES as $file){
  $file =$_FILES["name"]; //Nombre de nuestro archivo
$url_temp = $_FILES["tmp_name"]; //Ruta temporal a donde se carga el archivo 
$contrato = move_uploaded_file($url_temp, '/files/contratoInquilino/'.$file."_Firmafy.pdf");
}

//FIRMADO
$file =$_FILES['docsigned']["name"]; //Nombre de nuestro archivo
$url_temp = $_FILES['docsigned']["tmp_name"]; //Ruta temporal a donde se carga el archivo 
$contrato = move_uploaded_file($url_temp, '/files/contratoInquilino/'.$nombre."_FIRMADO.pdf");

//CERTIFICADO
$file =$_FILES['docaudit']["name"]; //Nombre de nuestro archivo
$url_temp = $_FILES['docaudit']["tmp_name"]; //Ruta temporal a donde se carga el archivo 
$contrato = move_uploaded_file($url_temp, '/files/contratoInquilino/'.$nombre."_CERTIFICADO.pdf");

//CONFIRMA FIRMA
$key = ['fk_doc_firma','fk_doc_certificado'];
$valores =[1,1];
$base->query("update firma set fk_doc_firma=1,fk_doc_certificado=1 where fk_doc=".$nombre); 

file_put_contents(
  'registro.log',
   date("Y-m-d H:i:s").": DOC FIRMA: ".$nombre. PHP_EOL,

  FILE_APPEND
);





?>