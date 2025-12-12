<?php
    /*
        ROL INQUILINO ->  CARGAR INCIDENCIAS
    */

    session_start();
    include("../conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    if (isset($_POST['preguntaServidorAjax'])){
        

        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            /*
                Para filtrar qué se muestra lo hacemos a través del id del inquilino
                que la obtenemos de la variable de sesión
            */
            $idInquilino = $_SESSION['inquilinoIntroducido'];
            $sqlMantenimiento = "SELECT * from mantenimiento WHERE idInquilino = ".$idInquilino;
            $resultadoMantenimiento = $con->query($sqlMantenimiento);

            $index = 0;

            if ($resultadoMantenimiento->num_rows > 0) {
                while ($row = $resultadoMantenimiento->fetch_assoc()){
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['concepto'] = $row['concepto'];
                    $datosenArray[$index]['descripcion'] = $row['descripcion'];
                    $datosenArray[$index]['observaciones'] = $row['observaciones'];
                    if (!$row['estado']) {
                        $datosenArray[$index]['estado'] = "Sin revisar";
                    } else {
                        $datosenArray[$index]['estado'] = "Revisado";
                    }
                    $datosenArray[$index]['idInquilino'] = $row['idInquilino'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }
?>