<?php
    session_start();

    /*
        FUNCIÓN QUE INSERTA UNA NUEVA FACTURA DE CONTABILDIAD
    */
    if (isset($_REQUEST['nombre']) && isset($_REQUEST['descripcion']) && isset($_REQUEST['categoria'])
            && isset($_REQUEST['importe']) && isset($_REQUEST['viviendas'])
            && isset($_REQUEST['tipo'])) {
        if ($_REQUEST['nombre'] != "" && $_REQUEST['descripcion'] != "" && $_REQUEST['categoria'] != ""
                && $_REQUEST['importe'] != "" && $_REQUEST['viviendas'] != ""
                && $_REQUEST['tipo'] != "") {
            $nombre = $_REQUEST['nombre']; 
            $descripcion = $_REQUEST['descripcion']; 
            $observacion = $_REQUEST['observacion']; 
            $categoria = $_REQUEST['categoria'];
            $importe = $_REQUEST['importe'];
            $idVivienda = $_REQUEST['viviendas'];
            $forma = $_REQUEST['forma'];
            $tipo = $_REQUEST['tipo'];
            $fecha = $_REQUEST['fecha'];
            $id = $_REQUEST['id'];
            $recurrente = $_REQUEST['recurrente']=="on"?"1":"0";
            $siemprePagada = $_REQUEST['siemprePagada']=="on"?"1":"0";
            if($siemprePagada == "1"){
                $cantidadPagada  = $importe;
                $estado = 1;
            }else{
                $cantidadPagada  = 0;
                $estado = 0;
            }
        
            include("../../../conexion.inc.php");

            $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

            if (!$con) {
                die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
            } else {
                /*
                    PARA HACER REFERENCIA AL INQUILINO Y AL PROPIETARIO LO HACEMOS A TRAVÉS
                    DE LA FOREIGN KEY QUE UNEN LAS TABLAS
                */
                $sqlIdInquilino = "SELECT inquilino_id FROM contratoUsuario WHERE vigente = 1 and vivienda_id = ".$idVivienda;
                $sqlIdPropietario = "SELECT propietario_id FROM vivienda WHERE id = '".$idVivienda."'";

                $resultadoIdInquilino = mysqli_query($con,$sqlIdInquilino);
                $resultadoIdPropietario = mysqli_query($con,$sqlIdPropietario);
                $idPropietario = $resultadoIdPropietario->fetch_assoc()['propietario_id'];
                $idInquilino = $resultadoIdInquilino->fetch_assoc();
                if($idInquilino == NULL){
                    $idInquilino = 0;
                }else{
                    $idInquilino = $idInquilino['inquilino_id'];
                }
                
                            $sqlCrearFactura = "UPDATE contabilidad 
                                SET
                                fecha = '".$fecha."',nombre= '".$nombre."', descripcion = '".$descripcion."', observacion = '".$observacion."', 
                                    categoria = '".$categoria."', tipo = '".$tipo."', importe = '".$importe."', 
                                    recurrente = '".$recurrente."', cantidadPagada = '".$cantidadPagada."', importe = '".$importe."', 
                                    idInquilino = '".$idInquilino."', idPropietario = '".$idPropietario."', idVivienda = '".$idVivienda."'
                                WHERE id ='".$id."'"; 
                                
            
                            if (mysqli_query($con, $sqlCrearFactura)) {
                                echo $id;
                            } else {
                                echo "error Mysql";
                            }
                       
                mysqli_close($con);
                
            }
        }
    else{
        echo "ko";
    }
            }else{
                echo "nada";
            }
?>