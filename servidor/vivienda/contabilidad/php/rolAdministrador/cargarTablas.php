<?php
    session_start();
    include("../../../conexion.inc.php");
    include("../../../../BD.php");
    $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

       // CARGAR TODAS LAS FACTURAS DE CONTABILIDAD ACTIVAS
    
    if (isset($_POST['preguntaContabilidad'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            if (!empty($_POST['vivienda'])){
               $sqlContInquilino = "SELECT * from contabilidad WHERE idVivienda = ".$_POST['vivienda'];   
            }else if(!empty($_POST['propietario'])){
               $sqlContInquilino = "SELECT * from contabilidad WHERE idPropietario = ".$_POST['propietario']; 
            }else{
               $sqlContInquilino = "SELECT * from contabilidad";
            }
            

            $resultadoContInquilino = $con->query($sqlContInquilino);

            $index = 0;

            if ($resultadoContInquilino->num_rows > 0) {
                while ($row = $resultadoContInquilino->fetch_assoc()){
                    $base = new BD();
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['nombre'] = $row['nombre'];
                    $datosenArray[$index]['fecha'] = date('Y-m-d',strtotime($row['fecha']));
                    $datosenArray[$index]['categoria'] = $row['categoria'];
                    $datosenArray[$index]['descripcion'] = $row['descripcion'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];
                    $datosenArray[$index]['vivienda'] = $base->consultaID("vivienda",$row['idVivienda'],"direccion");
                    $datosenArray[$index]['idPropietario'] = $row['idPropietario'];
                    $datosenArray[$index]['propietario'] = $base->consultaID("tercero",$row['idPropietario'],"nombre")
                                                          ." ".$base->consultaID("tercero",$row['idPropietario'],"apellido1")
                                                          ." ".$base->consultaID("tercero",$row['idPropietario'],"apellido2");
                    $datosenArray[$index]['idInquilino'] = $row['idInquilino'];
                    $datosenArray[$index]['inquilino'] = $base->consultaID("tercero",$row['idInquilino'],"nombre")
                                                          ." ".$base->consultaID("tercero",$row['idInquilino'],"apellido1")
                                                          ." ".$base->consultaID("tercero",$row['idInquilino'],"apellido2");
                    //Ingresos/Gastos
                    if($row['tipo'] == true){
                        $datosenArray[$index]['ingreso'] = $row['importe'];
                        $datosenArray[$index]['gasto'] = 0;
                    }else{
                        $datosenArray[$index]['gasto'] = $row['importe'];
                        $datosenArray[$index]['ingreso'] = 0;
                    }
                    if ($row['estado']) {
                        $datosenArray[$index]['pagada'] = "Pagada";
                    } else {
                        $datosenArray[$index]['pagada'] = "Sin pagar";
                    }
                    // cantidad Pagada
                    if (is_null($row['cantidadPagada'])){
                        $datosenArray[$index]['cantidadPagada'] = 0;
                    }else{
                        $datosenArray[$index]['cantidadPagada'] = $row['cantidadPagada'];
                    }
                    
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }
?>