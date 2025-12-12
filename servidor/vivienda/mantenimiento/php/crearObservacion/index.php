<?php
    /*
        ROL ADMINISTRADOR -> CREAR OBSERVACIÓN
    */
    session_start();

    if (isset($_REQUEST['incidencias']) && isset($_REQUEST['inputObservacion'])) {
        if ($_REQUEST['incidencias'] != "" && $_REQUEST['inputObservacion'] != "") {
            $idIncidencia = $_REQUEST['incidencias']; 
            $observacion = $_REQUEST['inputObservacion']; 
        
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
                        SET observaciones = '".$observacion."', estado = 'Tramitándose'
                        WHERE id = ".$idIncidencia;

                if (mysqli_query($con, $sqlCrearObservacion)) {
                    echo "Anotada observación";
                } else {
                    echo "Error en la observación";
                }
                mysqli_close($con);
            }
        }
    }
?>