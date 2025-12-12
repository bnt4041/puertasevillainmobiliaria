<?php
    session_start();
    include("../../conexion/conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    /*
        BUSCAR LAS INCIDENCIAS CON COINCIDENCIAS
    */
    if (isset($_POST['preguntaServidorAjax'])){
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $textoIntroducido = $_REQUEST['direccion'];
            $sqlMantenimiento = "SELECT * from mantenimiento 
                WHERE descripcion LIKE '%".$textoIntroducido."%'
                OR observaciones LIKE '%".$textoIntroducido."%'";
            $resultadoMantenimiento = $con->query($sqlMantenimiento);

            $index = 0;

            if ($resultadoMantenimiento->num_rows > 0) {
                while ($row = $resultadoMantenimiento->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['concepto'] = $row['concepto'];
                    $datosenArray[$index]['descripcion'] = $row['descripcion'];
                    $datosenArray[$index]['observaciones'] = $row['observaciones'];

                    $sqlNombreProp = "SELECT nombre FROM inquilinos WHERE id = ".$row['idInquilino'];
                    $resultadoNombreP = $con->query($sqlNombreProp);

                    if ($resultadoNombreP->num_rows > 0) {
                        while ($row = $resultadoNombreP->fetch_assoc()) {
                            $datosenArray[$index]['idInquilino'] = $row['nombre'];
                        }
                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            } else {
                $datosenArray[$index]['id'] = "Sin coincidencias";
                $datosenArray[$index]['fecha'] = "Sin coincidencias";
                $datosenArray[$index]['concepto'] = "Sin coincidencias";
                $datosenArray[$index]['descripcion'] = "Sin coincidencias";
                $datosenArray[$index]['observaciones'] = "Sin coincidencias";
                $datosenArray[$index]['idInquilino'] = "Sin coincidencias";

                echo json_encode($datosenArray);
            }
        }
    }
?>
