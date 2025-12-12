<?php
    /*
        ROL ADMINISTRADOR -> CARGAR INCIDENCIAS
    */
    session_start();
    include("../conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    /*
        PARA AÑADIR OBSERVACIONES NECESITAMOS SOLO OBTENER LAS QUE NO ESTÉN REVISADAS
    */
    if (isset($_POST['preguntaServidorAjax'])){
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sqlMantenimiento = "SELECT * from mantenimiento WHERE estado = false";
            $resultadoMantenimiento = $con->query($sqlMantenimiento);

            $index = 0;

            if ($resultadoMantenimiento->num_rows > 0) {
                while ($row = $resultadoMantenimiento->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['concepto'] = $row['concepto'];
                    $datosenArray[$index]['idInquilino'] = $row['idInquilino'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }

    /*
        PARA BORRAR PODEMOS OBTENER CUALQUIER INCIDENCIA
    */
    if (isset($_POST['preguntaBorrar'])){
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sqlMantenimiento = "SELECT * from mantenimiento";
            $resultadoMantenimiento = $con->query($sqlMantenimiento);

            $index = 0;

            if ($resultadoMantenimiento->num_rows > 0) {
                while ($row = $resultadoMantenimiento->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['concepto'] = $row['concepto'];
                    $datosenArray[$index]['idInquilino'] = $row['idInquilino'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }
?>