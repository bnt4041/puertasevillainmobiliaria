<?php

/**
 * Acceso a BD
 *
 * @author Benito Barrios Voluta Estudio
 */
class Base {

    private $usuario = 'mypuertase86';
    private $pass = "L!LzOTRjNFvVespad4s3" ;
    private $servidor = '185.42.104.166';
    //private $bd = 'puertasevilla';
    private $bd;
    
    public function __construct($base){
        $this->bd = $base;
    }
    

    // ACCESO
    public function accesoBD() {
        try {
            $base = new PDO("mysql:host=$this->servidor;dbname=$this->bd", $this->usuario, $this->pass);
            $base->exec("set names utf8");
            $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $base;
        } catch (PDOException $e) {
            return $error = false;
        }
    }
    
    public function consultaID($tabla, $valor,$campo){
         try {
             $base = $this->accesoBD();       
             $consulta = $base->prepare("SELECT `".$campo."` FROM `".$tabla."` WHERE(`id` = '".$valor."')");
             $consulta->execute();
             $listado = $consulta->fetchAll();
             return $listado[0][0];
             $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function modificaID($tabla, $valor,$campo,$valorCampo){
         try {
             $base = $this->accesoBD();       
             $consulta = $base->prepare("UPDATE `".$tabla."` SET `".$campo."` = '".$valorCampo."' WHERE(`id` = '".$valor."')");
             $consulta->execute();
             return "ok";
             $consulta = null;
        } catch (PDOException $error_listado) {
            echo "ko";
        }
    }
    
    public function registroID($tabla, $valor){
         try {
             $base = $this->accesoBD();       
             $consulta = $base->prepare("SELECT *FROM `".$tabla."` WHERE(`id` = '".$valor."')");
             $consulta->execute();
             $listado = $consulta->fetchAll();
             return $listado[0];
             $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function selectMYSQL($select,$tabla,$where){
         try {
             $base = $this->accesoBD();       
             $consulta = $base->prepare("SELECT ".$select." FROM `".$tabla."` WHERE ".$where);
             $consulta->execute();
             $listado = $consulta->fetchAll();
             return $listado;
             $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function borrarID($tabla, $valor){
         try {
             $base = $this->accesoBD();       
             $consulta = $base->prepare("DELETE FROM `".$tabla."` WHERE (`".$tabla."`.`id` = ".$valor.")");
             $consulta->execute();
             return "ok";
             $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function nuevoRegistro($tabla, $keys,$valores){
        
         try {
             //$Array asociativo
             $datos = $valores;
             $numCampos = count($datos);
             $sql = "INSERT INTO ".$tabla." (";
             for ($i = 0;$i<$numCampos;$i++){
                 $sql.=$keys[$i];
                 if ($i == $numCampos-1){
                     
                 }else{
                    $sql.=", "; 
                 }
             }
             $sql.=") VALUES (";
             for ($i = 0;$i<$numCampos;$i++){
                 $sql.="'".$datos[$i]."'";
                 if ($i == $numCampos-1){
                    $sql.=")";  
                 }else{
                    $sql.=", "; 
                 }
             }
             
             $base = $this->accesoBD();
             $consulta = $base->prepare($sql);
             $consulta->execute();
             //return "ok";
             return $base->lastInsertId();
             $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function query($string){
         try {
             $base = $this->accesoBD();       
             $consulta = $base->prepare($string);
             $consulta->execute();
             $listado = $consulta->fetchAll();
             return $listado;
             $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
}