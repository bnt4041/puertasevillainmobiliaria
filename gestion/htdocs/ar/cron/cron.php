<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../functions.php';
$archivo = 'querys.txt';
 // Leer el archivo línea por línea
 $lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

 if ($lineas === false) {
     echo "Error al leer el archivo $archivo.\n";
     return;
 }

 // Iterar sobre las líneas
 foreach ($lineas as $indice => $linea) {
     // Ejecutar la función para procesar la línea
     $baseAR->queryMod($linea);
     // Eliminar la línea del array
     unset($lineas[$indice]);
 }

 // Convertir el array de líneas de nuevo a una cadena
 $nuevoContenido = implode(PHP_EOL, $lineas);

 // Sobrescribir el archivo con el nuevo contenido
 if (file_put_contents($archivo, $nuevoContenido) !== false) {
     echo "El archivo $archivo fue procesado exitosamente.\n";
 } else {
     echo "Error al escribir el nuevo contenido en el archivo $archivo.\n";
 }


?>