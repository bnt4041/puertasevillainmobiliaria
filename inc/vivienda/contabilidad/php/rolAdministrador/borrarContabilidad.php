<?php
    session_start();

    /*
        FUNCIÓN PARA BORRAR UNA FACTURA DE CONTABILIDAD
    */
    if (isset($_REQUEST['facturasContabilidad'])) {
        if ($_REQUEST['facturasContabilidad'] != "") {
            $idFactura = $_REQUEST['facturasContabilidad']; 
        
            include("../../conexion/conexion.inc.php");

            $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

            if (!$con) {
                die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
            } else {
                $sqlBorrarFactura = "DELETE FROM contabilidad
                                                WHERE id = ".$idFactura;

                if (mysqli_query($con, $sqlBorrarFactura)) {
                    echo "alert('Se ha creado la observación correctamente')";
                    header('Location: ../../front/rolAdministrador/index.html');
                } else {
                    echo "Alert('Error: ".$sqlBorrarFactura."<br>".mysqli_error($con)."')";
                    header('Location: ../../front/rolAdministrador/index.html');
                }
                mysqli_close($con);
            }
        }
    }
?>