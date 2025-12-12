<?php
    session_start();

    /*
        FUNCIÓN QUE INSERTA UNA NUEVA FACTURA DE CONTABILDIAD
    */
   
            $nombre = $_REQUEST['nombre']; 
            $descripcion = $_REQUEST['descripcion']; 
            $categoria = $_REQUEST['categoria'];
            $importe = $_REQUEST['importe'];
            $idVivienda = $_REQUEST['viviendas'];
            $forma = $_REQUEST['forma'];
            $tipo = $_REQUEST['tipo'];
            $fecha = $_REQUEST['fecha'];
            $recurrente = $_REQUEST['recurrente']=="on"?"1":"0";
            $siemprePagada = $_REQUEST['siemprePagada']=="on"?"1":"0";
            if($siemprePagada == "1"){
                $cantidadPagada  = $importe;
                $estado = 1;
            }else{
                $cantidadPagada  = 0;
                $estado = 0;
            }
        
            include("../../../../BD.php");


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
                
                            $sqlCrearFactura = "INSERT INTO 
                                contabilidad (fecha,nombre, descripcion, categoria, tipo, importe, idInquilino, idPropietario, idVivienda,recurrente,pagadoDefecto,cantidadPagada,estado)
                                VALUES ('".$fecha."', '".$nombre."', '".$descripcion."', '".$categoria."', '".$tipo.
                                "', '".$importe."', ".$idInquilino.", ".$idPropietario.", ".$idVivienda.", ".$recurrente.", ".$siemprePagada.", ".$cantidadPagada.", ".$estado.")";
            
                            if (mysqli_query($con, $sqlCrearFactura)) {
                                echo $con->insert_id;
                                //echo "ok";
                            } else {
                                //echo "Error: ".$sqlCrearFactura."<br>".mysqli_error($con);
                                echo "ko";
                            }
                       
                mysqli_close($con);
                
            }
        
    
            
             
?>