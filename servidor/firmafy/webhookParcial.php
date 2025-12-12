<?php
$ficheroFirmado = base64_decode($_GET['file']);
$ruta = dirname($ficheroFirmado);
$nombreDoc = pathinfo(basename($ficheroFirmado), PATHINFO_FILENAME);

$file = $_FILES['archivo']['name'];
$url_temp = $_FILES['archivo']['tmp_name'];
move_uploaded_file($url_temp,  '../'.$ruta.'/contratoInquilino/'.$nombreDoc.'_PARCIAL.pdf');