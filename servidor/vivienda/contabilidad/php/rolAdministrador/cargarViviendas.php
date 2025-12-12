<?php

    session_start();
    include("../../conexion/conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    /*
        CARGAR TODAS LAS VIVIENDAS PARA VOLCARLAS EN UN SELECT
    */
    if (isset($_POST['preguntaServidorAjax'])){
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sqlMantenimiento = "SELECT * from vivienda";
            $resultadoMantenimiento = $con->query($sqlMantenimiento);

            $index = 0;

            if ($resultadoMantenimiento->num_rows > 0) {
                while ($row = $resultadoMantenimiento->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['direccion'] = $row['direccion'];

                    $sqlNombrePropietario = "SELECT CONCAT(nombre,' ',apellido1,' ',apellido2) AS 'nombre' FROM tercero WHERE id = ".$row['propietario_id'];
                    $resultadoNombreP = $con->query($sqlNombrePropietario);

                    if ($resultadoNombreP->num_rows > 0) {
                        while ($row = $resultadoNombreP->fetch_assoc()){
                            $datosenArray[$index]['idPropietario'] = $row['nombre'];
                        }
                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }

    /*
        CARGAR TODAS LAS FACTURAS DE CONTABILIDAD QUE ESTÉN ACTIVAS PARA
        VOLCARLAS EN EL SELECT DE BORRADO
    */
    if (isset($_POST['preguntaFacturas'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sqlContabilidad = "SELECT * from contabilidad WHERE estado = false";
            $resultadoContabilidad = $con->query($sqlContabilidad);

            $index = 0;

            if ($resultadoContabilidad->num_rows > 0) {
                while ($row = $resultadoContabilidad->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['nombre'] = $row['nombre'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];

                    $sqlNombreProp = "SELECT nombre FROM propietarios WHERE id = ".$row['idPropietario'];
                    $resultadoNomP = $con->query($sqlNombreProp);

                    if ($resultadoNomP->num_rows > 0) {
                        while ($row = $resultadoNomP->fetch_assoc()) {
                            $datosenArray[$index]['idPropietario'] = $row['nombre'];
                        }
                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }

    /*
        CARGAR TODAS LAS FACTURAS DE CONTABILIDAD QUE ESTÉN ACTIVAS PARA
        VOLCARLAS EN EL SELECT DE AÑADIR UNA CANTIDAD PAGADA
    */
    if (isset($_POST['respuestaAjax'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sqlContabilidad = "SELECT * from contabilidad WHERE estado = false";
            $resultadoContabilidad = $con->query($sqlContabilidad);

            $index = 0;

            if ($resultadoContabilidad->num_rows > 0) {
                while ($row = $resultadoContabilidad->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['nombre'] = $row['nombre'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];

                    $sqlNombreProp = "SELECT nombre FROM propietarios WHERE id = ".$row['idPropietario'];
                    $resultadoNomP = $con->query($sqlNombreProp);

                    if ($resultadoNomP->num_rows > 0) {
                        while ($row = $resultadoNomP->fetch_assoc()) {
                            $datosenArray[$index]['idPropietario'] = $row['nombre'];
                        }
                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }

    /*
        CARGAR TODAS LAS FACTURAS DE CONTABILIDAD QUE ESTÉN ACTIVAS PARA
        VOLCARLAS EN EL SELECT DE AÑADIR UNA OBSERVACIÓN
    */

    if (isset($_POST['respuestaObser'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sqlContabilidad = "SELECT * from contabilidad 
                WHERE estado = false";
            $resultadoContabilidad = $con->query($sqlContabilidad);

            $index = 0;

            if ($resultadoContabilidad->num_rows > 0) {
                while ($row = $resultadoContabilidad->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['nombre'] = $row['nombre'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];

                    $sqlNombreProp = "SELECT nombre FROM propietarios WHERE id = ".$row['idPropietario'];
                    $resultadoNomP = $con->query($sqlNombreProp);

                    if ($resultadoNomP->num_rows > 0) {
                        while ($row = $resultadoNomP->fetch_assoc()) {
                            $datosenArray[$index]['idPropietario'] = $row['nombre'];
                        }
                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }
?>