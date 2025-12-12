<?php

/**
 * Accesos a Login
 *
 * @author Benito Barrios Voluta Estudio
 */

include_once "BD.php";

class contrato extends BD {
    
    
    //NUEVO CONTRATO
    public function nuevoContrato($valores){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("INSERT INTO `contratoPropietario` (`id`, `vigente`,"
                    . " `frenov`, `vivienda_id`, `propietario_id`, `finicio`, `ffin`,"
                    . " `periodo`, `importe`, `clausulaInc`, `clausulaExc`, `plantilla`,"
                    . " `autofactura`, `firma`, `firma_id`, `documento`,`creador_id`, `cts`) "
                    . "VALUES"
                    . " (NULL, :vigencia, '', :vivienda, "
                    . "     (SELECT `propietario_id` "
                    . "         FROM `vivienda`"
                    . "         WHERE `id` = :vivienda), "
                    . ":finicio,:ffinal, :periodo,"
                    . " :importe, :clausulainc, :clausulaexc, '', :autofactura, :firma, '',"
                    . " '',:creador, NULL);"); // Preparamos la consulta
            $consulta->bindParam(':vigencia', $valores['vigente']);
            $consulta->bindParam(':vivienda', $valores['vivienda_id']);
            $consulta->bindParam(':finicio', $valores['finicio']);
            $consulta->bindParam(':ffinal', $valores['ffinal']);
            $consulta->bindParam(':periodo', $valores['periodo']);
            $consulta->bindParam(':importe',$valores['Importe']);
            $consulta->bindParam(':clausulainc',$valores['clausulaInc']);
            $consulta->bindParam(':clausulaexc', $valores['ClausulaExc']);
            $consulta->bindParam(':autofactura', $valores['autofactura']);
            $consulta->bindParam(':firma', $valores['firma']);
            $consulta->bindParam(':creador', $valores['usuario']);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
            $id = $base->lastInsertId();
            if($valores['vigente'] == 1){
                $consulta = $base->prepare("UPDATE contratoPropietario SET vigente = 0 WHERE id != ".$id." AND vivienda_id=".$valores['vivienda_id']);
                $consulta->setFetchMode(PDO::FETCH_ASSOC);
                $consulta->execute();
            }
            
            return $id;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    //VIGENCIA CONTRATO
    public function vigencia($id,$vivienda){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE `contratoPropietario` SET "
                    . "`vigente` = 0 WHERE ("
                    . "`contratoPropietario`.`vivienda_id` = ".$vivienda." AND `contratoPropietario`.`id` != ".$id.")"); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
        } catch (PDOException $error_listado) {
           return "error";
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
               $consultaVivienda = "vivienda_id =".$vivienda;
            }
            
            // Cribamos Propietario
            if ($propietario == "vacio" || empty($propietario)){
              $consultaProp = "";
            }else{
                $consultaProp = "propietario_id =".$propietario;
            }
             $consulta = $base->prepare("SELECT * FROM `contratoPropietario` WHERE (".$consultaVivienda.$consultaProp.")");
             $consulta->execute();
             $listado = $consulta->fetchAll();
             return $listado;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    // MODIFICAR CONTRATO
    public function modificarContrato($valores){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE `contratoPropietario` SET "
                    . "`finicio` = '".$valores['finicio']."', "
                    . "`ffin` ='".$valores['ffinal']."', "
                    . "`periodo` = '".$valores['periodo']."', "
                    . "`importe` = '".$valores['Importe']."', "
                    . "`clausulaInc` = :clausulainc, "
                    . "`clausulaExc` = :clausulaexc, "
                    . "`vigente` = '".$valores['vigente']."', "
                    . "`firma` = '".intval($valores['firma'])
                    . "'WHERE "
                    . "`contratoPropietario`.`id` = ".intval($valores['contratoId']).""); // Preparamos la consulta
                    echo $consulta;
            $consulta->bindParam(':clausulainc',$valores['clausulaInc']);
            $consulta->bindParam(':clausulaexc', $valores['ClausulaExc']);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $id = $base->lastInsertId();
            if($valores['vigente'] == 1){
                $consulta = $base->prepare("UPDATE contratoPropietario SET vigente = 0 WHERE id != ".$id." AND vivienda_id=".$valores['vivienda_id']);
                $consulta->setFetchMode(PDO::FETCH_ASSOC);
                $consulta->execute();
            }
            return $valores['contratoId'];
            $consulta = null;
        } catch (PDOException $error_listado) {
           return $valores['contratoId'];
        }
    }
    
    public function nuevaFactura($valores){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("INSERT INTO `facturaProp` "
                    . "(`id`, `vivienda_id`, `propietario_id`, `fecha`, "
                    . "`referencia`, `descripcion`, `importe`, `iva`, `pagada`,"
                    . " `observaciones`, `facturas_id`, `creador_id`, `cts`) VALUES "
                    . " (NULL, :vivienda, :propietario_id, :fecha,'',:descripcion,"
                    . ":importe,:iva,0,:observaciones,'',:creador,NULL);");
                    // Preparamos la consulta
            $consulta->bindParam(':vivienda', $valores['vivienda_id']);
            $consulta->bindParam(':propietario_id', $valores['propietario_id']);
            $consulta->bindParam(':fecha', $valores['fecha']);
            $consulta->bindParam(':descripcion', $valores['descripcion']);
            $consulta->bindParam(':importe',$valores['importe']);
            $consulta->bindParam(':iva',$valores['iva']);
            $consulta->bindParam(':observaciones', $valores['observaciones']);
            $consulta->bindParam(':creador', $valores['usuario']);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $id = $base->lastInsertId();
            $consulta = null;
            
            //CARGO O ABONO
            if ($valores['importe']>0){
            
                //FACTURA O RECIBO
                if ($valores['iva'] == 0){
                    $consulta = $base->prepare("SELECT Max(id) AS 'id_Factura' from facturaProp where SUBSTRING_INDEX(referencia,'-',1) = 'REC'");
                    $consulta->setFetchMode(PDO::FETCH_ASSOC);
                    $consulta->execute();
                    $listado = $consulta->fetchAll();
                    $idultimaFactura = $listado[0]['id_Factura'];
                    $conectaBase = new BD();
                    $refUltimaFactura = $conectaBase->consultaID("facturaProp", $idultimaFactura, "referencia");
                    $facturaArray = explode("-",$refUltimaFactura);
                    $facturaRef = "REC-".($facturaArray[1]+1)."-".date("Y"); 
                    $consulta = null;
                    $consulta = $base->prepare("UPDATE `facturaProp` SET `referencia` = '".$facturaRef."' WHERE `facturaProp`.`id` = ".$id );
                    $consulta->setFetchMode(PDO::FETCH_ASSOC);
                    $consulta->execute();
                    $consulta = null;

                    return $facturaRef;
                }else{
                    $consulta = $base->prepare("SELECT Max(id) AS 'id_Factura' from facturaProp where SUBSTRING_INDEX(referencia,'-',1) = 'MRE'");
                    $consulta->setFetchMode(PDO::FETCH_ASSOC);
                    $consulta->execute();
                    $listado = $consulta->fetchAll();
                    $idultimaFactura = $listado[0]['id_Factura'];
                    $conectaBase = new BD();
                    $refUltimaFactura = $conectaBase->consultaID("facturaProp", $idultimaFactura, "referencia");
                    $facturaArray = explode("-",$refUltimaFactura);
                    $facturaRef = "MRE-".($facturaArray[1]+1)."-".date("Y"); 
                    $consulta = null;
                    $consulta = $base->prepare("UPDATE `facturaProp` SET `referencia` = '".$facturaRef."' WHERE `facturaProp`.`id` = ".$id );
                    $consulta->setFetchMode(PDO::FETCH_ASSOC);
                    $consulta->execute();
                    $consulta = null;

                    return $facturaRef;
                }
            }else{
                //FACTURA O RECIBO
                if ($valores['iva'] == 0){
                    $consulta = $base->prepare("SELECT Max(id) AS 'id_Factura' from facturaProp where SUBSTRING_INDEX(referencia,'-',1) = 'ABREC'");
                    $consulta->setFetchMode(PDO::FETCH_ASSOC);
                    $consulta->execute();
                    $listado = $consulta->fetchAll();
                    $idultimaFactura = $listado[0]['id_Factura'];
                    $conectaBase = new BD();
                    $refUltimaFactura = $conectaBase->consultaID("facturaProp", $idultimaFactura, "referencia");
                    $facturaArray = explode("-",$refUltimaFactura);
                    $facturaRef = "ABREC-".($facturaArray[1]+1)."-".date("Y"); 
                    $consulta = null;
                    $consulta = $base->prepare("UPDATE `facturaProp` SET `referencia` = '".$facturaRef."' WHERE `facturaProp`.`id` = ".$id );
                    $consulta->setFetchMode(PDO::FETCH_ASSOC);
                    $consulta->execute();
                    $consulta = null;

                    return $facturaRef;
                }else{
                    $consulta = $base->prepare("SELECT Max(id) AS 'id_Factura' from facturaProp where SUBSTRING_INDEX(referencia,'-',1) = 'AMRE'");
                    $consulta->setFetchMode(PDO::FETCH_ASSOC);
                    $consulta->execute();
                    $listado = $consulta->fetchAll();
                    $idultimaFactura = $listado[0]['id_Factura'];
                    $conectaBase = new BD();
                    $refUltimaFactura = $conectaBase->consultaID("facturaProp", $idultimaFactura, "referencia");
                    $facturaArray = explode("-",$refUltimaFactura);
                    $facturaRef = "AMRE-".($facturaArray[1]+1)."-".date("Y"); 
                    $consulta = null;
                    $consulta = $base->prepare("UPDATE `facturaProp` SET `referencia` = '".$facturaRef."' WHERE `facturaProp`.`id` = ".$id );
                    $consulta->setFetchMode(PDO::FETCH_ASSOC);
                    $consulta->execute();
                    $consulta = null;
                    return $facturaRef;
                }
                
            }
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    //NUEVO ALBARÁN
    
    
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
             $consulta = $base->prepare("SELECT * FROM `facturaProp` WHERE (`vivienda_id`".$consultaVivienda." AND `propietario_id`".$consultaProp.")");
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
            $consulta = $base->prepare("UPDATE `facturaProp` SET "
                    . "`fecha` = '".$valores['fecha']."', "
                    . "`descripcion` ='".$valores['descripcion']."', "
                    . "`importe` = '".$valores['importe']."', "
                    . "`iva` = '".$valores['iva']."', " 
                    . "`observaciones` = '".$valores['observaciones']."'  WHERE "
                    . "`facturaProp`.`id` = '".$valores['facturaId']."'"); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            var_dump($consulta);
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
            $consulta = $base->prepare("DELETE FROM `facturaProp` WHERE "
                    . "`facturaProp`.`id` = ".$valores.""); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
        } catch (PDOException $error_listado) {
           return $error_listado->getMessage();
        }
    }
    
}