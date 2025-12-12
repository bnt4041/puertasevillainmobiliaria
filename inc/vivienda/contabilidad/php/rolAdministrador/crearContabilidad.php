<?php


//INCLUIR LA CLASE BD
include ("../../../../../servidor/BD.php");
//INCLUIR LA CLASE BD PARA REALIZAR LA CONEXION
$base = new BD();

$datos = $_REQUEST["datos"];

//INICIALIZAR VARIABLES
            $nombre = $_REQUEST['nombre']; 
            $descripcion = $_REQUEST['descripcion']; 
            $categoria = $_REQUEST['categoria'];
            $importe = $_REQUEST['importe'];
            $idVivienda = $_REQUEST['viviendas'];
            $tipo = $_REQUEST['tipo'];


$keys = ["nombre", "descripcion", "tipo", "categoria", "importe", "idInquilino", "idPropietario", "idVivienda"];
$values = [$nombre,$descripcion,$tipo,$categoria,$importe,$idInquilino,$idPropietario,$idVivienda];

$salida = $base->nuevoRegistro("contabilidad",$keys,$values);
echo "ok";
?>