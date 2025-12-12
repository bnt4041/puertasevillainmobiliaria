<?php

session_start();
include("../../../conexion.inc.php");
include("../../../../BD.php");
$con = mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

/*
  FUNCIÓN PARA AÑADIR UNA CANTIDAD PAGADA EN UNA FACTURA DE CONTABILDIAD
 */
if (isset($_REQUEST['id']) && isset($_REQUEST['cantidad'])) {
    if ($_REQUEST['id'] != "" && $_REQUEST['cantidad'] != "") {
        $idContabilidad = $_REQUEST['id'];
        $importe = $_REQUEST['cantidad'];
                $base = new BD();
                $importeApunte = $base->consultaID("contabilidad", $idContabilidad, "importe");
                if ($importe > $importeApunte) {
                    echo "2";
                } else {
                    $cantidadString = strval($importe);
                    $sqlActualizar = "UPDATE contabilidad
                        SET cantidadPagada = '" . $cantidadString . "'
                        WHERE id = " . $idContabilidad;
                    if (mysqli_query($con, $sqlActualizar)) {
                        if($importe == $importeApunte){
                            $lineaConta = $base->registroID("contabilidad",$idContabilidad);
                            if($lineaConta['nombre'] == "Servicios Morriña"){
                                $referencia = substr($lineaConta['descripcion'],14);
                                $base->query("UPDATE facturaProp SET pagada = '1' WHERE referencia = '".$referencia."'");
                            }
                            $base->modificaID("contabilidad", $idContabilidad,"estado",1);
                        }else{
                             $base->modificaID("contabilidad", $idContabilidad,"estado",0);
                             $lineaConta = $base->registroID("contabilidad",$idContabilidad);
                            if($lineaConta['nombre'] == "Servicios Morriña"){
                                $referencia = substr($lineaConta['descripcion'],14);
                                $base->query("UPDATE facturaProp SET pagada = '0' WHERE referencia = '".$referencia."'");
                            }
                        }
                        echo "1";
                    }else{
                        echo "0";
                    }    
                    mysqli_close($con);
                }
            }
        
    }else{
        echo "0";
    }
?>