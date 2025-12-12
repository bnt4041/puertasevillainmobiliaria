<?php
    /*
        CARGAR EN LA TABLA LAS INCIDENCIAS DE UN INQUILINO EN CONCRETO
    */

    session_start();
    $idInquilino = $_SESSION['inquilinoIntroducido'];
    include("../conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    if (isset($_POST['preguntaIncidencia'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            /*
                A través del id del inquilino guardado en una variable de sesión, obtenemos
                todos los datos de sus incidencias
            */
            $sqlMantenimiento = "SELECT * from mantenimiento WHERE idInquilino = ".$idInquilino;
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