<?php
    /*
        ROL ADMINISTRADOR -> CREAR INCIDENCIA
    */
    session_start();
    include("../conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    if (isset($_REQUEST['concepto']) && isset($_REQUEST['descripcion']) && isset($_REQUEST['viviendas'])) {
        if ($_REQUEST['concepto'] != "" && $_REQUEST['descripcion'] != "" && $_REQUEST['viviendas'] != "") {
            $concepto = $_REQUEST['concepto']; 
            $descripcion = $_REQUEST['descripcion']; 
            $idVivienda = $_REQUEST['viviendas'];

            if (!$con) {
                die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
            } else {
                /*
                    Para el insert necesitamos:
                    - Id inquilino -> Lo obtenemos con un select a la tabla viviendas haciendo
                    referencia a la foreign key del id del inquilino
                    - Id vivienda -> Lo obtenemos del select donde se ha elegido la vivienda
                */

                        $sqlCrearIncidencia = "INSERT INTO 
                            mantenimiento (concepto, descripcion, idVivienda, creador_id)
                            VALUES ('".$concepto."', '".$descripcion."', ".$idVivienda.", ".$_SESSION['usuario']['id'].")";

                        if (mysqli_query($con, $sqlCrearIncidencia)) {
                            echo "Incidencia creada correctamente";
                        } else {
                            echo mysqli_query($con, $sqlCrearIncidencia);
                        }
                        mysqli_close($con);
                    }
                }
        } else {
            echo  "Hay datos incorrectos";
        }
?>