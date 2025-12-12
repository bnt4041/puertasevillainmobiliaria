<?php
    session_start();
    include("../../conexion/conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    /*
        BUSCAR LOS PROPIETARIOS CON COINCIDENCIAS
    */
    if (isset($_POST['preguntaServidorAjax'])){
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $textoIntroducido = $_REQUEST['direccion'];
            $sqlPropietarios = "SELECT * from propietarios 
                WHERE nombre LIKE '%".$textoIntroducido."%'
                OR apellido1 LIKE '%".$textoIntroducido."%'
                OR apellido2 LIKE '%".$textoIntroducido."%'
                OR nif LIKE '%".$textoIntroducido."%'
                OR idUsuario LIKE '%".$textoIntroducido."%'";
            $resultadoPropietarios = $con->query($sqlPropietarios);

            $index = 0;

            if ($resultadoPropietarios->num_rows > 0) {
                while ($row = $resultadoPropietarios->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['nombre'] = $row['nombre'];
                    $datosenArray[$index]['apellido1'] = $row['apellido1'];
                    $datosenArray[$index]['apellido2'] = $row['apellido2'];
                    $datosenArray[$index]['nif'] = $row['nif'];
                    $datosenArray[$index]['email'] = $row['idUsuario'];

                    $index++;
                }

                echo json_encode($datosenArray);
            } else {
                $datosenArray[$index]['id'] = "Sin coincidencias";
                $datosenArray[$index]['nombre'] = "Sin coincidencias";
                    $datosenArray[$index]['apellido1'] = "Sin coincidencias";
                    $datosenArray[$index]['apellido2'] = "Sin coincidencias";
                    $datosenArray[$index]['nif'] = "Sin coincidencias";
                    $datosenArray[$index]['email'] = "Sin coincidencias";

                echo json_encode($datosenArray);
            }
        }
    }
?>
