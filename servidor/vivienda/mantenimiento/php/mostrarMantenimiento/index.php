<?php

    /*
        ROL ADMINISTRADOR -> CARGAR TODAS LAS INCIDENCIAS
    */

    session_start();
    include("../conexion.inc.php");
    include_once("../../../../BD.php"); // vamos a coger funciones básicas de la clase de enlace MYSQL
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
                        $datosenArray[$index]['estado'] = "Tramitándose";
                    } else {
                        $datosenArray[$index]['estado'] = "Cerrado";
                    }
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];
                    $base = new BD();
                    // Mostrar direccion
                    $datosenArray[$index]['direccion'] = $base->consultaID('vivienda', $row['idVivienda'],'direccion');
                    // Mostrar nombre del creador
                    $usuario = $base->consultaID('usuario', $row['creador_id'],'tercero_id');
                    $nombreTercero = $base->consultaID('tercero',$usuario,'nombre');
                    $nombreTercero .=" ";
                    $nombreTercero = $base->consultaID('tercero',$usuario,'apellido1');
                    $nombreTercero .=" ";
                    $nombreTercero = $base->consultaID('tercero',$usuario,'apellido2');
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['creador'] = $nombreTercero;
                    $datosenArray[$index]['idCreador'] = $usuario;
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }
?>