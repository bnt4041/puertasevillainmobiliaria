<?php
    session_start();
    $idInquilino = $_SESSION['inquilinoIntroducido'];
    include("../../conexion/conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    /*
        FUNCIÓN PARA CARGAR LAS FACTURAS DE UN INQUILINO
    */
    if (isset($_POST['preguntaServidorAjax'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            /*
                PARA HACER REFERENCIA A ESE INQUILINO ACCEDEMOS A TRAVÉS DE LA VARIABLE DE SESIÓN
            */
            $sqlFacInquilino = "SELECT * from facturasInquilinos WHERE idInquilino = ".$idInquilino;

            $resultadoFacInquilino = $con->query($sqlFacInquilino);

            $index = 0;

            if ($resultadoFacInquilino->num_rows > 0) {
                while ($row = $resultadoFacInquilino->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['emisor'] = $row['emisor'];
                    $datosenArray[$index]['descripcion'] = $row['descripcion'];
                    $datosenArray[$index]['importe'] = $row['importe'];
                    $datosenArray[$index]['iva'] = $row['iva'];
                    if ($row['pagada']) {
                        $datosenArray[$index]['pagada'] = "Pagada";
                    } else {
                        $datosenArray[$index]['pagada'] = "Sin pagar";
                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }

    /*
        FUNCIÓN PARA TRAER TODAS LAS FACTURAS DE CONTABILIDAD DE UN INQUILINO
    */
    if (isset($_POST['preguntaContabilidad'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            /*
                PARA HACER REFERENCIA AL INQUILINO LO HACEMOS A TRAVÉS DE LA VARIABLE DE SESIÓN
            */
            $sqlContInquilino = "SELECT * from contabilidad WHERE idInquilino = ".$idInquilino;

            $resultadoContInquilino = $con->query($sqlContInquilino);

            $index = 0;

            if ($resultadoContInquilino->num_rows > 0) {
                while ($row = $resultadoContInquilino->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['nombre'] = $row['nombre'];
                    $datosenArray[$index]['descripcion'] = $row['descripcion'];
                    $datosenArray[$index]['categoria'] = $row['categoria'];
                    $datosenArray[$index]['importe'] = $row['importe'];
                    $datosenArray[$index]['cantidadPagada'] = $row['cantidadPagada'];
                    $datosenArray[$index]['forma'] = $row['forma'];
                    $datosenArray[$index]['observacion'] = $row['observacion'];
                    if ($row['estado']) {
                        $datosenArray[$index]['estado'] = "Pagada";
                    } else {
                        $datosenArray[$index]['estado'] = "Sin pagar";
                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }
?>