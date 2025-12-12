<?php
    session_start();

    /*
        FUNCIÓN QUE INSERTA UNA NUEVA OBSERVACIÓN EN UNA FACTURA DE CONTABILDIAD
    */
    if (isset($_REQUEST['facturasOb']) && isset($_REQUEST['observacion'])) {
        if ($_REQUEST['facturasOb'] != "" && $_REQUEST['observacion'] != "") {
            $idFactura = $_REQUEST['facturasOb']; 
            $observacion = $_REQUEST['observacion']; 
        
            include("../../conexion/conexion.inc.php");

            $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

            if (!$con) {
                die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
            } else {
                /*
                    VEMOS SI YA HAN INTRODUCIDO ANTES OBSERVACIONES:
                    - Si es la primera observación --> Solo añadimos la observación que ha introducido
                    en el formulario.
                    - Si no es la primera observación --> Concatenaremos trayendo desde la base de datos
                    las observaciones con la nueva observación
                */
                
                $sqlObservaciones = "SELECT observacion FROM contabilidad WHERE id = ".$idFactura;
                $resultadoObservacion = $con->query($sqlObservaciones);

                if ($resultadoObservacion->num_rows > 0) {
                    while ($row = $resultadoObservacion->fetch_assoc()){
                        $observaciones = $row['observacion'];

                        if ($observaciones != "") {
                            $observacionesCompletas = $observaciones.", ".$observacion;

                            $sqlActualizarObservaciones = "UPDATE contabilidad
                                SET observacion = '".$observacionesCompletas."'
                                WHERE id = ".$idFactura;
                            
                            if (mysqli_query($con, $sqlActualizarObservaciones)) {
                                header('Location: ../../front/rolAdministrador/index.html');
                            } else {
                                echo "Error: ".$sqlActualizarObservaciones."<br>".mysqli_error($con);
                                echo "<a href='../../front/rolAdministrador/index.html'>Volver atrás</a>";
                            }
                        } else {
                            $sqlCrearObservacion = "UPDATE contabilidad
                                SET observacion = '".$observacion."'
                                WHERE id = ".$idFactura;
                            
                            if (mysqli_query($con, $sqlCrearObservacion)) {
                                header('Location: ../../front/rolAdministrador/index.html');
                            } else {
                                echo "Error: ".$sqlCrearObservacion."<br>".mysqli_error($con);
                                echo "<a href='../../front/rolAdministrador/index.html'>Volver atrás</a>";
                            }
                        }
                    }
                }
                mysqli_close($con);
            }
        }
    }
?>