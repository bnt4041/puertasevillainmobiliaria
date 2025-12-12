<?php
// /* Leemos los datos proporcionados en los parámetros GET */
// $datos = $_REQUEST;
// $datos2 = $_POST;
// var_dump($datos);
// /* Guardamos la información en un archivo de registro */
// file_put_contents(
//   'registro.log',
//    date("Y-m-d H:i:s").": ".$datos['csv']." - ESTADO: ".$datos['estado']. PHP_EOL,

//   FILE_APPEND
// );

// //CREAR CONTRATOS
// //FIRMADO
// $file = $_FILES["docsigner"]["name"]; //Nombre de nuestro archivo
// $url_temp = $_FILES["docsigner"]["tmp_name"]; //Ruta temporal a donde se carga el archivo 
// $contrato = move_uploaded_file($url_temp,  $datos['csv']."_FIRMADO.pdf");

// //CERTIFICADO
// $file = $_FILES["docaudit"]["name"]; //Nombre de nuestro archivo
// $url_temp = $_FILES["docaudit"]["tmp_name"]; //Ruta temporal a donde se carga el archivo 
// $certificado = move_uploaded_file($url_temp,  $datos['csv']."_CERTIFICADO.pdf");
// file_put_contents(
//   'registro.log',
//    date("Y-m-d H:i:s").": DOC FIRMA: ".$contrato." - AUDITADO: ".$certificado. PHP_EOL,

//   FILE_APPEND
// );

// Abre o crea el archivo log.txt para escribir en él
$file = fopen("log.txt", "a") or die("No se puede abrir el archivo log.txt");

// Escribe los datos de $_REQUEST en el archivo log.txt
foreach ($_REQUEST as $key => $value) {
    fwrite($file, "REQUEST: $key => $value\n");
}

// Manejo de archivos subidos mediante $_FILES
if (!empty($_FILES)) {
    foreach ($_FILES as $fileKey => $fileArray) {
        if ($fileArray['error'] == 0) {
            $filePath = $fileArray['tmp_name'];
            $fileName = $fileArray['name'];
            $fileSize = $fileArray['size'];

            fwrite($file, "FILE: $fileKey => Nombre: $fileName, Tamaño: $fileSize bytes, Ruta: $filePath\n");
        }
    }
}

// Cierra el archivo
fclose($file);

echo "Datos guardados en log.txt";

$ficheroFirmado = base64_decode($_GET['file']);
$ruta = dirname($ficheroFirmado);
$nombreDoc = pathinfo(basename($ficheroFirmado), PATHINFO_FILENAME);

$file = $_FILES['archivo']['name'];
$url_temp = $_FILES['archivo']['tmp_name'];
move_uploaded_file($url_temp,  '../'.$ruta.'/contratoInquilino/'.$nombreDoc.'_FIRMADO.pdf');

$datos = $_POST;

echo json_encode($datos);