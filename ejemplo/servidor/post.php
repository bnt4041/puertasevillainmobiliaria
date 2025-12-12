<?php
if (isset($_POST['preguntaServidor'])){
    $dato = $_POST['datos'];
    if ($dato == "hombre"){
        $respuesta = "masculino";
    }else{
        $respuesta = "femenino";
        }
    echo $respuesta;
}

if (isset($_POST['preguntaServidorAjax'])){
    $dato = $_POST['datos'];
    $datosenArray[0] = $dato." pasado por Servidor";
    $datosenArray[1] = $dato;
    echo json_encode($datosenArray);
}