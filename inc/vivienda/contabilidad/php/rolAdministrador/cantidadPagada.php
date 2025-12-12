<?php
    session_start();
    include("../../conexion/conexion.inc.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

    /*
        FUNCIÓN PARA AÑADIR UNA CANTIDAD PAGADA EN UNA FACTURA DE CONTABILDIAD
    */
    if (isset($_REQUEST['id']) && isset($_REQUEST['cantidad'])) {
        if ($_REQUEST['id'] != "" && $_REQUEST['cantidad'] != "") {
            $idContabilidad = $_REQUEST['id'];
            $importe = $_REQUEST['cantidad'];

            $sqlCantidadPagada = "SELECT cantidadPagada FROM contabilidad WHERE id = ".$idContabilidad;
            $resultadoCantidadPagada = $con->query($sqlCantidadPagada);

            if ($resultadoCantidadPagada->num_rows > 0) {
                while ($row = $resultadoCantidadPagada->fetch_assoc()) {
                    $cantidadPagada = intval($row['cantidadPagada']);
                    $importeInt = intval($importe);

                    $cantidadTotal = $importe;
                    $cantidadString = strval($cantidadTotal);

                    $sqlActualizar = "UPDATE contabilidad
                        SET cantidadPagada = '".$cantidadString."'
                        WHERE id = ".$idContabilidad;

                    if (mysqli_query($con, $sqlActualizar)) {
                        /*
                            COMPROBAMOS SI EL IMPORTE QUE TIENE QUE PAGAR Y LO QUE PAGA ES IGUAL
                            PARA PONERLA EL PAGADO A TRUE
                        */
                        $sqlImporte = "SELECT importe,nombre,descripcion FROM contabilidad WHERE id = ".$idContabilidad;
                        $resultadoImp = $con->query($sqlImporte);

                        if ($resultadoImp->num_rows > 0) {
                            while ($row = $resultadoImp->fetch_assoc()) {
                                if ($row['importe'] == $cantidadString) {
                                    if($row['nombre'] == "Servicios Morriña"){
                                        $referencia = substr($row['descripcion'],13);
                                        $sqlFacPagada = "UPDATE facturaProp SET pagada = '1' FROM facturaProp WHERE referencia = ".$referencia;
                                        $resul = mysqli_query($con,$sqlFacPagada);
                                    }
                                    $sqlPagada = "UPDATE contabilidad
                                        SET pago = true
                                        WHERE id = ".$idContabilidad;

                                    if (mysqli_query($con, $sqlPagada)) {
                                        header('Location: ../../front/rolAdministrador/index.html');
                                    } else {
                                        echo "Error: ".$sqlPagada."<br>".mysqli_error($con)."<br>";
                                        echo "<a href='../../front/rolAdministrador/index.html'>Volver atrás</a>";
                                    }
                                } else {
                                    header('Location: ../../front/rolAdministrador/index.html');
                                }   
                            }
                        }
                    } else {
                        echo "Error: ".$sqlActualizar."<br>".mysqli_error($con)."<br>";
                        echo "<a href='../../front/rolAdministrador/index.html'>Volver atrás</a>";
                    }
                    mysqli_close($con);
                }
            }

            
        }
    }
?>