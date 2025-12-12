<?php
    /*
        ROL ADMINISTRADOR -> CARGAR VIVIENDAS
    */
    session_start(); 
    include("../conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    if (isset($_POST['preguntaServidorAjax'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sqlViviendas = "SELECT * from vivienda";
            $resultadoViviendas = $con->query($sqlViviendas);
            $index = 0;

            if ($resultadoViviendas->num_rows > 0) {
                while ($row = $resultadoViviendas->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['ref'] = $row['ref'];
                    $datosenArray[$index]['direccion'] = $row['direccion'];

                    /*
                        SQL PARA OBTENER LOS NOMBRE DE LOS PROPIETARIOS E INQUILINOS, A TRAVÉS, DE 
                        SUS ID
                    */
//                    $sqlNombreInquilino = "SELECT CONCAT(nombre,' ',apellido1,' ',apellido2) AS 'nombre' FROM tercero WHERE id = ".$row['inquilino_id'];
//                    $resultadoNombreI = $con->query($sqlNombreInquilino);
//                    $sqlNombrePropietario = "SELECT CONCAT(nombre,' ',apellido1,' ',apellido2) AS 'nombre' FROM tercero WHERE id = ".$row['propietario_id'];
//                    $resultadoNombreP = $con->query($sqlNombrePropietario);
//
//                    if ($resultadoNombreI = $con->query($sqlNombreInquilino) ){
//                        if ($resultadoNombreI->num_rows > 0) {
//                            while ($row = $resultadoNombreI->fetch_assoc()) {
//                                $datosenArray[$index]['idInquilino'] = $row['nombre'];
//                            }
//                        } else {
//                            $datosenArray[$index]['idInquilino'] = "No tiene";
//                        }
//                    } else {
//                        $datosenArray[$index]['idInquilino'] = "No tiene";
//                    }
//
//                    if ($resultadoNombreP->num_rows > 0) {
//                        while ($row = $resultadoNombreP->fetch_assoc()) {
//                            $datosenArray[$index]['idPropietario'] = $row['nombre'];
//                        }
//                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }
?>