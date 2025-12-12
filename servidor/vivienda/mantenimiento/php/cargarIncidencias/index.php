<?php
    /*
        ROL ADMINISTRADOR -> CARGAR INCIDENCIAS
    */
    session_start();
    include("../conexion.inc.php");
    include_once("../../../../BD.php"); // vamos a coger funciones básicas de la clase de enlace MYSQL
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);
    $con->set_charset("utf8");

    /*
        CARGAR TODAS LAS INCIDENCIAS, PARA AÑADIR OBSERVACIONES, DEPENDIENDO DEL ESTADO SE PODRÁ O NO EN FRONT.-
    */
    if (isset($_REQUEST['preguntaServidorAjax'])){
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            
            $sqlMantenimiento = "SELECT * from mantenimiento where estado = false";
            if(!empty($_POST['vivienda'])){
                $sqlMantenimiento .= " and idVivienda = ".$_POST['vivienda'];
                               }
            $resultadoMantenimiento = $con->query($sqlMantenimiento);

            $index = 0;

            if ($resultadoMantenimiento->num_rows > 0) {
                while ($row = $resultadoMantenimiento->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];  
                    $datosenArray[$index]['concepto'] = $row['concepto'];
                    $datosenArray[$index]['idInquilino'] = $row['idInquilino'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];
                    $base = new BD();
                    $datosenArray[$index]['direccion'] = $base->consultaID('vivienda', $row['idVivienda'],'direccion');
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