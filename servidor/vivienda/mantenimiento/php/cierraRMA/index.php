<?php
    /*
        ROL ADMINISTRADOR -> CIERRA RMA
    */
    session_start();

    if (isset($_REQUEST['incidencias']) && isset($_REQUEST['cierraRMA'])) {
        if ($_REQUEST['incidencias'] != "") {
            $idIncidencia = $_REQUEST['incidencias']; 
           
            include("../conexion.inc.php");

            $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

            if (!$con) {
                die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
            } else {
                /*
                    Obtenemos todos los datos a través del formulario, con el select traemos la incidencia 
                    a la que añadirle la observación y el contenido de esta
                */
                $sqlCrearObservacion = "UPDATE mantenimiento 
                        SET estado = 1 
                        WHERE id = ".$idIncidencia;

                if (mysqli_query($con, $sqlCrearObservacion)) {
                    echo "cerrado";
                } else {
                    echo "Error en cerrar";
                }
                mysqli_close($con);
            }
        }
    }

    if (isset($_REQUEST['incidencias']) && isset($_REQUEST['borrarRMA'])) {
        if ($_REQUEST['incidencias'] != "") {
            $idIncidencia = $_REQUEST['incidencias']; 
           
            include("../conexion.inc.php");

            $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

            if (!$con) {
                die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
            } else {
                /*
                    Obtenemos todos los datos a través del formulario, con el select traemos la incidencia 
                    a la que añadirle la observación y el contenido de esta
                */
                $sqlCrearObservacion = "DELETE from mantenimiento 
                        WHERE id = ".$idIncidencia;

                if (mysqli_query($con, $sqlCrearObservacion)) {
                    echo "borrado";
                } else {
                    echo "Error en cerrar";
                }
                mysqli_close($con);
            }
        }
    }
?>