<?php
    /*
        BORRAR INCIDENCIAS
    */

    session_start();
    include("../conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    /*
        ROL INQUILINO
    */
    if (isset($_REQUEST['incidencias'])) {
        if ($_REQUEST['incidencias'] != "") {
            /*
                A través del id que obtenemos con el menú desplegable con el que se ha seleccionado
                se puede hacer el delete
            */
            $idIncidencia = $_REQUEST['incidencias']; 
            if (!$con) {
                die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
            } else {
                $sqlBorrarIncidencia = "DELETE FROM mantenimiento
                                                WHERE id = ".$idIncidencia;

                if (mysqli_query($con, $sqlBorrarIncidencia)) {
                    header('Location: ../../front/rolInquilino/index.html');
                } else {
                    header('Location: ../../front/rolInquilino/index.html');
                }
                mysqli_close($con);
            }
        }
    }

    /*
        ROL ADMINISTRADOR
    */
    if (isset($_REQUEST['incidenciasB'])) {
        if ($_REQUEST['incidenciasB'] != "") {
            /*
                A través del id que obtenemos con el menú desplegable con el que se ha seleccionado
                se puede hacer el delete
            */
            $idIncidencia = $_REQUEST['incidenciasB'];

            if (!$con) {
                die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
            } else {
                $sqlBorrarIncidencia = "DELETE FROM mantenimiento
                                                WHERE id = ".$idIncidencia;

                if (mysqli_query($con, $sqlBorrarIncidencia)) {
                    echo "Aviso borrado correctamente";
                } else {
                    echo "Algo ha ocurrido...";
                }
                mysqli_close($con);
            }
        }
    }
?>