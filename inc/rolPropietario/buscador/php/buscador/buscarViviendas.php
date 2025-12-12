<?php
    session_start();
    include("../../conexion/conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    /*
        BUSCAR LAS VIVIENDAS CON COINCIDENCIAS
    */
    if (isset($_POST['preguntaServidorAjax'])){
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $textoIntroducido = $_REQUEST['direccion'];
            $tercero = $_REQUEST['tercero'];
            $sqlViviendas = "SELECT vivienda.id, vivienda.direccion, tercero.id as 'propietarioId', CONCAT(tercero.nombre,"
                    . "' ',tercero.apellido1,' ',tercero.apellido2) as 'nombrePropietario',vivienda.estado from tercero,vivienda "
                    . "where ( vivienda.propietario_id = '".$tercero."' and vivienda.propietario_id = tercero.id and (vivienda.direccion LIKE '%".$textoIntroducido."%' OR tercero.nombre LIKE '%".$textoIntroducido.
                    "%' OR tercero.apellido1 LIKE '%".$textoIntroducido."%' OR tercero.apellido2 LIKE '%".$textoIntroducido."%'))";
                    
            $resultadoViviendas = $con->query($sqlViviendas);

            $index = 0;

            if ($resultadoViviendas->num_rows > 0) {
                while ($row = $resultadoViviendas->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['direccion'] = $row['direccion'];
                    $datosenArray[$index]['idPropietario'] = $row['propietarioId'];
                    $datosenArray[$index]['propietario'] = $row['nombrePropietario'];
                    $datosenArray[$index]['estado'] = $row['estado'];
                    
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            } else {
                    $datosenArray[$index]['id'] = "Sin coincidencias";
                    $datosenArray[$index]['direccion']= "Sin coincidencias";
                    $datosenArray[$index]['idPropietario'] = "Sin coincidencias";
                    $datosenArray[$index]['propietario'] = "Sin coincidencias";

                echo json_encode($datosenArray);
            }
        }
    }
?>
