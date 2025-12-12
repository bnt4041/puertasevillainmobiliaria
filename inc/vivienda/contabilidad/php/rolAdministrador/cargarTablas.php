<?php
    session_start();
    include("../../conexion/conexion.inc.php");
   
    $con = mysqli_connect($servidor, $usuario, $contraseña, $basededatos);
    $con->set_charset("utf8");
    //var_dump($_POST);
    
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    /*
        CARGAR TODAS LAS FACTURAS DE LOS INQUILINOS
    */
    if (isset($_POST['preguntaServidorAjax'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sqlFacInquilino = "SELECT * from facturasInquilinos";

            $resultadoFacInquilino = $con->query($sqlFacInquilino);

            $index = 0;

            if ($resultadoFacInquilino->num_rows > 0) {
                while ($row = $resultadoFacInquilino->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['emisor'] = $row['emisor'];
                    $datosenArray[$index]['descripcion'] = $row['descripcion'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];
                    $datosenArray[$index]['idPropietario'] = $row['idPropietario'];
                    $datosenArray[$index]['idInquilino'] = $row['idInquilino'];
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
        CARGAR TODAS LAS FACTURAS DE CONTABILIDAD ACTIVAS
    */
    if (isset($_POST['preguntaContabilidad'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $sql = "SELECT * from contabilidad 
                    WHERE estado = false 
                    ORDER BY fecha desc
                    LIMIT 45";

            $resultado_tabla = $con->query($sql);
            
            $index = 0;

            if ($resultado_tabla->num_rows > 0) {
                while ($row = $resultado_tabla->fetch_assoc()){
                    $datosenArray[$index]['id'] = $row['id'];
                    $datosenArray[$index]['fecha'] = $row['fecha'];
                    $datosenArray[$index]['nombre'] = $row['nombre'];
                    $datosenArray[$index]['descripcion'] = $row['descripcion'];
                    $datosenArray[$index]['tipo'] = $row['tipo'];
                    $datosenArray[$index]['categoria'] = $row['categoria'];
                    $datosenArray[$index]['idVivienda'] = $row['idVivienda'];
                    $datosenArray[$index]['idPropietario'] = $row['idPropietario'];
                    $datosenArray[$index]['idInquilino'] = $row['idInquilino'];
                    $datosenArray[$index]['importe'] = $row['importe'];
                    $datosenArray[$index]['cantidadPagada'] = $row['cantidadPagada'];
                    $datosenArray[$index]['forma'] = $row['forma'];
                    $datosenArray[$index]['observacion'] = $row['observacion'];
                    if ($row['pago']) {
                        $datosenArray[$index]['pago'] = "Pagada";
                    } else {
                        $datosenArray[$index]['pago'] = "Sin pagar";
                    }
                    
                    $index++;
                }

                echo json_encode($datosenArray);
            }
        }
    }

    
    if (isset($_REQUEST['listadoTabla'])) {
        
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            
            $limit = "";
            $search = "";
            /*---*/
            if(isset($_REQUEST['vivienda_id'])) $vivienda_id = $_REQUEST['vivienda_id'];
            else $vivienda_id = ''; 
           

            $sql = "SELECT contabilidad.*,
            (SELECT direccion FROM vivienda WHERE vivienda.id = contabilidad.idVivienda) AS 'direccion',
            (SELECT CONCAT(nombre,' ',apellido1,' ',apellido2) FROM tercero WHERE tercero.id = contabilidad.idPropietario) AS 'propietario',
            (SELECT CONCAT(nombre,' ',apellido1,' ',apellido2) FROM tercero WHERE tercero.id = contabilidad.idInquilino) AS 'inquilino' 
             FROM contabilidad ";
            
            if(!empty($vivienda_id)) $sql .= " WHERE idVivienda = '".$vivienda_id."' ";
            // if(!empty($categoria)) $sql .= " AND categoria LIKE '%".$categoria."%' ";
            // if(!empty($fecha1)) $sql .= " AND fecha >= '".$fecha1."' ";
            // if(!empty($fecha2)) $sql .= " AND fecha <= '".$fecha2."' ";
            // if(!empty($direccion)) $sql .= " AND direccion LIKE '%".$direccion."%' ";
            // if(!empty($propietario)) $sql .= " AND propietario LIKE '%".$propietario."%' ";
            // if(!empty($inquilino)) $sql .= " AND inquilino LIKE '%".$inquilino."%' ";
            $sql .= "ORDER BY fecha desc";
            // if(!empty($limit)) $sql .= " LIMIT ".$limit." ";
            /*---*/
            // echo $sql;
            $resultados_tabla = $con->query($sql);
            //var_dump( $resultados_tabla->num_rows);
            $index = 0;
            if ($resultados_tabla->num_rows > 0) {
                while ($row = $resultados_tabla->fetch_assoc()){
                    //var_dump($row);
                    $linea['id'] = $row['id'];
                    $linea['fecha'] = $row['fecha'];
                    $linea['nombre'] = $row['nombre'];
                    $linea['descripcion'] = $row['descripcion'];
                    $linea['tipo'] = $row['tipo'];
                    $linea['categoria'] = $row['categoria'];
                    $linea['idVivienda'] = $row['idVivienda'];
                    $linea['direccion'] = $row['direccion'];        //ERRORRRRRRRR
                    $linea['idPropietario'] = $row['idPropietario'];
                    $linea['propietario'] = $row['propietario'];
                    $linea['idInquilino'] = $row['idInquilino'];
                    $linea['inquilino'] = $row['inquilino'];     //ERRORRRRRRRRRRRRRR
                    $linea['importe'] = $row['importe'];
                    $linea['cantidadPagada'] = $row['cantidadPagada'];
                    $linea['forma'] = $row['forma'];
                    $linea['color'] = $row['color'];
                    $linea['observacion'] = $row['observacion'];
                    //CAMPOS CALCULADOS
                    // ingreso/Gasto
    
                    if ($row['tipo'] == "1") {
                        $linea['ingreso'] = $row['importe'];
                    } else {
                        $linea['gasto'] = $row['importe'];
                    }

                    // if($row['cantidadPagada'] >= $row['importe']){
                    //     $linea['pagada'] = "Pagado";
                    // }else{
                    //     $linea['pagada'] = "Sin pagar";
                    // }
                    //contador
                    $datosenArray[]=$linea;
                }
                
                
                
            }
        }
        // var_dump($datosenArray);
        $json = json_encode($datosenArray);
        // var_dump($json);

        if ($json === false) {
            $error = json_last_error();
            $errorMessage = json_last_error_msg();
            echo "Error al codificar JSON. Código de error: $error. Mensaje de error: $errorMessage";
        } else {
            echo $json;
        }
    }


    if (isset($_POST['update_color_row'])) {
        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {

            $tabla = $_POST['tabla'];
            $id = $_POST['id'];
            $color = $_POST['color'];
            /*---*/
            $sqlActualizar = "UPDATE ".$tabla."
            SET color = '".$color."'
            WHERE id = ".$id;
            /*---*/
            mysqli_query($con, $sqlActualizar);

            echo 'ok';

        }
    }
