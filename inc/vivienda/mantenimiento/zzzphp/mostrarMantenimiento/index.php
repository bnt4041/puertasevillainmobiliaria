<?php

    /*
        ROL ADMINISTRADOR -> CARGAR TODAS LAS INCIDENCIAS
    */

    session_start();
    include("../conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    if (isset($_POST['preguntaServidorAjax'])){
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            if (!empty($_POST['vivienda'])){
                $sqlMantenimiento = "SELECT * from mantenimiento where idVivienda = ".$_POST['vivienda'];
            }else{
                $sqlMantenimiento = "SELECT * from mantenimiento";
            }
            
            $resultadoMantenimiento = $con->query($sqlMantenimiento);

            $index = 0;

            if ($resultadoMantenimiento->num_rows > 0) {
                while ($row = $resultadoMantenimiento->fetch_assoc()){
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['concepto'] = $row['concepto'];
                    $datosenArray[$index]['descripcion'] = $row['descripcion'];
                    $datosenArray[$index]['observaciones'] = $row['observaciones'];
                    if (!$row['estado']) {
                        $datosenArray[$index]['estado'] = "Sin revisar";
                    } else {
                        $datosenArray[$index]['estado'] = "Revisado";
                    }
                    $datosenArray[$index]['idInquilino'] = $row['idInquilino'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];
                    $datosenArray[$index]['id'] = $row['id'];
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }
?>