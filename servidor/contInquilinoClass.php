<?php

/**
 * Accesos a Login
 *
 * @author Benito Barrios Voluta Estudio
 */

include_once "BD.php";

class contratoInquilino extends BD {
    
    
    //NUEVO CONTRATO
    public function nuevoContrato($valores){ //Devuelve ID del contrato generado
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("INSERT INTO `contratoUsuario` (`id`, `vigente`,"
                    . " `frenov`, `vivienda_id`, `propietario_id`,`inquilino_id`,`finicio`, `ffin`,`avalista`,`cif_avalista`,"
                    . " `periodo`,`IVA`, `importe`, `clausulaInc`, `clausulaExc`, `dia_pago`,`representante`,`cif_representante`,`inventario`,"
                    . " `autofactura`,`ccc`, `firma`,  `contratoPropietario`, `firma_id`, `documento`,`creador_id`, `cts`,`inquilino2`,`entidad_ccc`) "
                    . "VALUES"
                    . " (NULL, :vigencia, '', :vivienda, "
                    . "     (SELECT `propietario_id` "
                    . "         FROM `vivienda`"
                    . "         WHERE `id` = :vivienda), "
                    . ":inquilino, :finicio, :ffinal,:avalista,:cif_avalista, :periodo,:iva,"
                    . " :importe, :clausulainc, :clausulaexc, :dia_pago,:representante,:cif_representante,:inventario, :autofactura,:ccc,:firma,:contratoPropietario, '',"
                    . " '',:creador, NULL,:inquilino2,:entidad_ccc);"); // Preparamos la consulta
            $consulta->bindParam(':vigencia', $valores['vigente']);
            $consulta->bindParam(':vivienda', $valores['vivienda_id']);
            $consulta->bindParam(':inquilino', $valores['inquilino']);
            $consulta->bindParam(':avalista', $valores['avalista']);
            $consulta->bindParam(':cif_avalista', $valores['avalistaDNI']);
            $consulta->bindParam(':representante', $valores['representante']);
            $consulta->bindParam(':cif_representante', $valores['representanteDNI']);
            $consulta->bindParam(':finicio', $valores['finicio']);
            $consulta->bindParam(':ffinal', $valores['ffinal']);
            $consulta->bindParam(':periodo', $valores['periodo2']);
            $consulta->bindParam(':importe',$valores['Importe']);
            $consulta->bindParam(':iva',$valores['iva']);
            $consulta->bindParam(':dia_pago',$valores['dia_pago']);
            $consulta->bindParam(':clausulainc',$valores['clausulaInc']);
            $consulta->bindParam(':clausulaexc', $valores['ClausulaExc']);
            $consulta->bindParam(':inventario',$valores['inventario']);
            $consulta->bindParam(':autofactura', $valores['autofactura']);
            $consulta->bindParam(':ccc', $valores['ccc']);
            $consulta->bindParam(':contratoPropietario', $valores['contratoPropietario']);
            $consulta->bindParam(':firma', $valores['firma']);
            $consulta->bindParam(':creador', $valores['usuario']);
            $consulta->bindParam(':inquilino2', $valores['inquilino2']);
            $consulta->bindParam(':entidad_ccc', $valores['entidad_ccc']);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            //echo $consulta->queryString;
            $consulta = null;
            $id = $base->lastInsertId();
            if ($valores['vigente'] == 1){
                $consulta = $base->prepare("UPDATE contratoUsuario SET vigente = 0 WHERE id != ".$id." AND vivienda_id=".$valores['vivienda_id']);
                $consulta->setFetchMode(PDO::FETCH_ASSOC);
                $consulta->execute();
                $consulta = null;
            }
            return $id;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    //LISTADO CONTRATO
    
    public function listar($vivienda,$propietario){
         try {
            $base = $this->accesoBD();
            // Cribamos vivienda
            
            if ($vivienda == "vacio" || empty($vivienda)){
               $consultaVivienda = "";
            }else{
               $consultaVivienda = "=".$vivienda;
            }
            
            // Cribamos Propietario
            if ($propietario == "vacio" || empty($propietario)){
              $consultaProp = "";
            }else{
                $consultaProp = "=".$propietario;
            }
             $consulta = $base->prepare("SELECT * FROM `contratoUsuario` WHERE (`vivienda_id`".$consultaVivienda." AND `propietario_id`".$consultaProp.")");
             $consulta->execute();
             $listado = $consulta->fetchAll();
             return $listado;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    //VIGENCIA CONTRATO
    public function vigencia($id,$vivienda){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE `contratoUsuario` SET "
                    . "`vigente` = 0 WHERE ("
                    . "`contratoUsuario`.`vivienda_id` = ".$vivienda." AND `contratoUsuario`.`id` != ".$id.")"); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
        } catch (PDOException $error_listado) {
           return "error";
        }
    }
    
    
    // MODIFICAR CONTRATO
    public function modificarContrato($valores){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE `contratoUsuario` SET "
                    . "`finicio` = '".$valores['finicio']."', "
                    . "`vigente` = '".$valores['vigente']."', "
                    . "`autofactura` = '".$valores['autofactura']."', "
                    . "`contratoPropietario` = '".$valores['contratoPropietario']."', "
                    . "`ffin` ='".$valores['ffinal']."', "
                    . "`avalista` ='".$valores['avalista']."', "
                    . "`cif_avalista` ='".$valores['avalistaDNI']."', "
                    . "`representante` ='".$valores['representante']."', "
                    . "`cif_representante` ='".$valores['representanteDNI']."', "
                    . "`periodo` = '".$valores['periodo']."', "
                    . "`importe` = '".$valores['Importe']."', "
                    . "`dia_pago` = '".$valores['dia_pago']."', "
                    . "`ccc` = '".$valores['iban']."', "
                    . "`IVA` = '".$valores['iva']."', "
                    . "`entidad_ccc` = '".$valores['entidad_ccc']."', "
                    . "`inquilino2` = '".$valores['inquilino2']."', "
                    . "`inventario` = '".$valores['inventario']."', "
                    . "`firma` = '".intval($valores['firma'])
                    ."'  WHERE "
                    . "`contratoUsuario`.`id` = ".intval($valores['contratoId']).""); // Preparamos la consulta
            // $consulta->bindParam(':clausulainc',$valores['clausulaInc']);
            // $consulta->bindParam(':clausulaexc', $valores['ClausulaExc']);
            // $consulta->bindParam(':inventario', $valores['inventario']);
            // $consulta->setFetchMode(PDO::FETCH_ASSOC);
            //echo "Trying-\n";
            $consulta->execute();
            //echo $consulta->queryString;
            //echo "Modificado-\n";
            return $valores['contratoId'];
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo  $error_listado->getMessage();
            echo "\n !!!->La modificación ha fallado-\n";
           return $valores['contratoId'];
        }
    }
    

    //Nueva Factura
     public function nuevaFactura($valores){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("INSERT INTO `facturas` "
                    . "(`vivienda_id`, `propietario_id`, `fecha`, "
                    . " `descripcion`, `importe`, `pagada`,"
                    . " `creador_id`, `cts`) VALUES "
                    . " (:vivienda, :propietario_id, :fecha,:descripcion,"
                    . ":importe,0,:creador,NULL);");
                    // Preparamos la consulta
            $consulta->bindParam(':vivienda', $valores['vivienda_id']);
            $consulta->bindParam(':propietario_id', $valores['propietario_id']);
            $consulta->bindParam(':fecha', $valores['fecha']);
            $consulta->bindParam(':descripcion', $valores['descripcion']);
            $consulta->bindParam(':importe',$valores['importe']);
            $consulta->bindParam(':creador', $valores['usuario']);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
            $id = $base->lastInsertId();
            return $id;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    
    //LISTA FACTURA
    public function listarFactura($vivienda,$propietario){
         try {
            $base = $this->accesoBD();
            // Cribamos vivienda
            
            if ($vivienda == "vacio" || empty($vivienda)){
               $consultaVivienda = "";
            }else{
               $consultaVivienda = "=".$vivienda;
            }
            
            // Cribamos Propietario
            if ($propietario == "vacio" || empty($propietario)){
              $consultaProp = "";
            }else{
                $consultaProp = "=".$propietario;
            }
             $consulta = $base->prepare("SELECT * FROM `facturas` WHERE (`vivienda_id`".$consultaVivienda." AND `propietario_id`".$consultaProp.")");
             $consulta->execute();
             $listado = $consulta->fetchAll();
             return $listado;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    // MODIFICAR FACTURA
    public function modificarFactura($valores){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE facturas SET "
                    . "fecha = '".$valores['fecha']."', "
                    . "descripcion ='".$valores['descripcion']."', "
                    . "importe = '".$valores['importe']."' "
                    . "WHERE id = '".$valores['facturaId']."'"); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            return $valores['facturaId'];
            $consulta = null;
        } catch (PDOException $error_listado) {
           return $valores['facturaId'];
        }
    }
    
      // ELIMINA FACTURA
    public function eliminaFactura($valores){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("DELETE FROM facturas WHERE "
                    . "id = ".$valores.""); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
        } catch (PDOException $error_listado) {
           return $error_listado->getMessage();
        }
    }
    
}