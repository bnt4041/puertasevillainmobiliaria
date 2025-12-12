<?php

/**
 * Accesos a Login
 *
 * @author Benito Barrios Voluta Estudio
 */

include_once "BD.php";

class documento extends BD {
    
    
    //NUEVO DOCUMENTO
    public function nuevoDoc($datos,$extension){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("INSERT INTO `documento` (`id`, `fecha`, `fk_vivienda`, "
                    . "`fk_propietario`, `fk_inquilino`, `fk_gasto`, "
                    . "`fk_rma`, `fk_chat`, `nivel`, `nombre`, "
                    . "`extension`, `observaciones`, `creador_id`, `CTS`) VALUES "
                    . " (NULL,'".date("Y-m-d")."','".$datos['vivienda']."','".$datos['propietario']."','".$datos['inquilino']
                    . "','".$datos['gasto']."','".$datos['rma']."','".$datos['chat']."','".$datos['nivel']
                    ."','".$datos['nombre']."','".$extension."','"
                    . $datos['observaciones']."','".$datos['usuario']."','');"); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $id = $base->lastInsertId();
            return $id;
            $consulta = null;
        } catch (PDOException $error) {
            // return "error";
            echo $error->getMessage();
        }
    }
    
    //LISTADO DOCUMENTOS
    
    public function listar($datos){
         try {
            $base = $this->accesoBD();
            $consultaSelect = "";
            // Cribar nivel de documentos
            $rol = $_POST['rol'];
            if ($rol == "administrador"){
                $nivel = 2;
            }else if ($rol == "propietario"){
                $nivel = 1;
            }else{
                $nivel = 0;
            }
            // Cribamos vivienda
            if (!empty($datos['vivienda'])){
               $consultaSelect .= "fk_vivienda = '".$datos['vivienda']."'";
            }
            // Cribamos propietario
            if (!empty($datos['propietario'])){
               if(!empty($consultaSelect)){
                   $consultaSelect.= " OR "; 
               }
               $consultaSelect .= "fk_propietario='".$datos['propietario']."'";
            }
            // Cribamos gasto
            if (!empty($datos['gasto'])){
                if(!empty($consultaSelect)){
                   $consultaSelect.= " OR "; 
               }
               $consultaSelect .= "fk_gasto='".$datos['gasto']."'";
            }
            
            // Cribamos rma
            if (!empty($datos['rma'])){
                if(!empty($consultaSelect)){
                   $consultaSelect.= " OR "; 
               }
               $consultaSelect .= "fk_rma='".$datos['rma']."'";
            }
            
            // Cribamos chat
            if (!empty($datos['chat'])){
                if(!empty($consultaSelect)){
                   $consultaSelect.= " OR "; 
               }
               $consultaSelect .= "fk_chat='".$datos['chat']."'";
            }
            // $consultaSelect .= "fk_vivienda = '".$datos['vivienda']."'"; 
            // $consultaSelect.= " AND "; 
            // $consultaSelect .= "fk_propietario='".$datos['propietario']."'";
            // $consultaSelect.= " AND ";
            // $consultaSelect .= "fk_gasto='".$datos['gasto']."'";
            // $consultaSelect.= " AND "; 
            // $consultaSelect .= "fk_rma='".$datos['rma']."'";
            // $consultaSelect.= " AND ";
            // $consultaSelect .= "fk_inquilino='".$datos['inquilino']."'";

            $consulta =     "SELECT * FROM `documento` WHERE (".$consultaSelect." AND `documento`.`nivel`<=".$nivel.") ORDER BY id DESC";
                // echo $consulta;

             $consultaDocumento = $base->prepare($consulta);
             $consultaDocumento->execute();
             $listadoDocumento = $consultaDocumento->fetchAll();
             $salida = $listadoDocumento;
             return $salida;
            // // $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }


    
      // ELIMINA DOCUMENTO
    public function borrar($id){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("DELETE FROM `documento` WHERE "
                    . "`facturaProp`.`id` = ".$id.""); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
        } catch (PDOException $error_listado) {
           return $error_listado->getMessage();
        }
    }
    
}