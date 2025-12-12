<?php
    /*
        ROL INQUILINO -> CREAR INCIDENCIA
    */
    session_start();
    include("../conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    if (isset($_REQUEST['concepto']) && isset($_REQUEST['descripcion'])) {
        if ($_REQUEST['concepto'] != "" && $_REQUEST['descripcion'] != "") {
            $concepto = $_REQUEST['concepto']; 
            $descripcion = $_REQUEST['descripcion']; 
            $usuarioCreador = $_SESSION['usuario']['id'];

            if (!$con) {
                die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
            } else {
                /*
                    Para el insert necesitamos:
                    - Id inquilino -> Lo obtenemos con la variable de sesión
                    - Id vivienda -> Con un select a la tabla viviendas haciendo referencia
                    al id del inquilino que se guarda en la variable de sesión
                */
//                $sqlVivienda = "SELECT id FROM viviendas WHERE idInquilino = ".$idInquilino;
//                $resultadoVivienda = $con->query($sqlVivienda);

                if ($resultadoVivienda->num_rows > 0) {
                    while ($row = $resultadoVivienda->fetch_assoc()){
                        $idVivienda = $row['id'];

                        $sqlCrearIncidencia = "INSERT INTO 
                            mantenimiento (concepto, descripcion, idVivienda, idInquilino,estado)
                            VALUES ('".$concepto."', '".$descripcion."', ".$idInquilino.", ".$idVivienda.", ".0.)";

                        if (mysqli_query($con, $sqlCrearIncidencia)) {
                            header('Location: ../../front/rolInquilino/index.html');
                        } else {
                            header('Location: ../../front/rolInquilino/index.html');
                        }
                        mysqli_close($con);
                    }
                }
            }
        }
    }
?>