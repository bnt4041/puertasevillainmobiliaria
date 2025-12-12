<?php
    session_start();
    include("../../conexion/conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    /*
        CARGAR TODAS LAS FACTURAS DE CONTABILIDAD QUE ESTÉN ACTIVAS PARA
        VOLCARLAS EN EL SELECT DE CERRAR FACTURAS
    */
    if (isset($_REQUEST['facturasAct'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sqlContabilidad = "SELECT * from contabilidad WHERE estado = false";
            $resultadoContabilidad = $con->query($sqlContabilidad);

            $index = 0;

            if ($resultadoContabilidad->num_rows > 0) {
                while ($row = $resultadoContabilidad->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['nombre'] = $row['nombre'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];

                    $sqlNombreProp = "SELECT nombre FROM propietarios WHERE id = ".$row['idPropietario'];
                    $resultadoNomP = $con->query($sqlNombreProp);

                    if ($resultadoNomP->num_rows > 0) {
                        while ($row = $resultadoNomP->fetch_assoc()) {
                            $datosenArray[$index]['idPropietario'] = $row['nombre'];
                        }
                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }

    /*
        FUNCIÓN PARA CERRAR UNA FACTURA DE CONTABILIDAD
    */
    if (isset($_REQUEST['cerrarFacturas'])) {
        if (isset($_REQUEST['facturasActivas'])) {
            if ($_REQUEST['facturasActivas'] != "") {
                $idContabilidad = $_REQUEST['facturasActivas'];

                $sqlActualizar = "UPDATE contabilidad
                    SET estado = true
                    WHERE id = ".$idContabilidad;

                if (mysqli_query($con, $sqlActualizar)) {
                    header('Location: ../../front/rolAdministrador/index.html');
                } else {
                    echo "Error: ".$sqlActualizar."<br>".mysqli_error($con)."<br>";
                    echo "<a href='../../front/rolAdministrador/index.html'>Volver atrás</a>";
                }
            }
        }
    }
?>