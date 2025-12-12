<?php

/**
 * Acceso a BD
 *
 * @author Benito Barrios Voluta Estudio
 */
include_once __DIR__.'/../../conf/conf.php';
if (!class_exists('BD')) {
class BD {

    private $usuario;
    private $pass;
    private $servidor;
    private $bd;

    public function __construct($usuario, $pass, $servidor, $bd) {
        $this->usuario = $usuario;
        $this->pass = $pass;
        $this->servidor = $servidor;
        $this->bd = $bd;
    }

    // ACCESO
    public function accesoBD() {
        try {
            $base = new PDO("mysql:host=$this->servidor;dbname=$this->bd", $this->usuario, $this->pass);
            $base->exec("set names utf8");
            $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            //echo "hola";
            return $base;
        } catch (PDOException $e) {
           echo $e->getMessage();
           return false;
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
            //echo $error_listado->getMessage();
        }
    }

    public function consultaRowid($tabla, $valor,$campo){
        try {
            $base = $this->accesoBD();       
            $consulta = $base->prepare("SELECT `".$campo."` FROM `".$tabla."` WHERE(`rowid` = '".$valor."')");
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0][0];
            $consulta = null;
       } catch (PDOException $error_listado) {
           //echo $error_listado->getMessage();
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
            //echo "ko";
            //echo $error_listado->getMessage();
        }
    }
    
    public function registroID($tabla, $valor){
         try {
             $base = $this->accesoBD();       
             $consulta = $base->prepare("SELECT * FROM `".$tabla."` WHERE(`id` = '".$valor."')");
             $consulta->execute();
             $listado = $consulta->fetchAll();
             return $listado[0];
             $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function registroRowid($tabla, $valor){
        try {
            $base = $this->accesoBD();       
            $consulta = $base->prepare("SELECT *FROM `".$tabla."` WHERE(`rowid` = '".$valor."')");
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0];
            $consulta = null;
       } catch (PDOException $error_listado) {
           //echo $error_listado->getMessage();
           //echo $error_listado->getMessage();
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
            //echo $error_listado->getMessage();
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
            //echo $error_listado->getMessage();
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
             echo $sql;
             $base = $this->accesoBD();
             var_dump($base);
             $consulta = $base->prepare($sql);
             $consulta->execute();
             return "ok";
             return $base->lastInsertId();
             $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
            //echo $error_listado->getMessage();
        }
    }

    public function nuevoRegistroSQL($tabla, $keys,$valores){
   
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
            return $sql;
   }

    public function addRegistro($tabla, array $datos){
   
    // Construir la consulta SQL
    $campos = implode(', ', array_keys($datos));
    $valores = ':' . implode(', :', array_keys($datos));
    $updates = implode(', ', array_map(function ($campo) {
        return "$campo = VALUES($campo)";
    }, array_keys($datos)));

    $sql = "INSERT INTO $tabla ($campos) VALUES ($valores) ON DUPLICATE KEY UPDATE $updates";

    try {
        $pdo = $this->accesoBD();
        // Preparar la consulta
        $base = $pdo->prepare($sql);

        // Bind de los valores
        foreach ($datos as $campo => $valor) {
            $base->bindValue(":$campo", $valor);
        }

        // Ejecutar la consulta
        $base->execute();
        echo "Nuevo registro insertado correctamente.";
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        die("Error al insertar el registro: " . $e->getMessage());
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
            //return "";
            //echo $error_listado->getMessage();
        }
    }

    public function queryMod($string){
        try {
            $base = $this->accesoBD();       
            $consulta = $base->prepare($string);
            $consulta->execute();
            //$listado = $consulta->fetchAll();
            return "ok";
            $consulta = null;
       } catch (PDOException $error_listado) {
           echo $error_listado->getMessage();
           //return "";
           //echo $error_listado->getMessage();
       }
   }

    public function modificaRowid($tabla, $valor,$campo,$valorCampo){
        try {
            $base = $this->accesoBD();       
            $consulta = $base->prepare("UPDATE ".$tabla." SET ".$campo." = '".$valorCampo."' WHERE(rowid = '".$valor."')");
            $consulta->execute();
            return "ok";
            $consulta = null;
       } catch (PDOException $error_listado) {
           //echo "ko";
           //echo $error_listado->getMessage();
       }
   }
   
   public function modificaRegistro($tabla,$campo,$valorCampo,$keys,$valores){
        
    try {
        //$Array asociativo
        $datos = $valores;
        $numCampos = count($datos);
        $sql = "UPDATE ".$tabla." SET ";
        for ($i = 0;$i<$numCampos;$i++){
            $sql.=$keys[$i];
            $sql.=" =  ";
            
                if($valores[$i] == ""){
                    $sql.='null';
                }else if(is_numeric($valores[$i])){
                    $sql.=$valores[$i];
                }else{
                    $sql.="'".$valores[$i]."'";
                }
                
            if ($i == $numCampos-1){
                
            }else{
               $sql.=", "; 
            }
        }
        $sql.=" WHERE ".$campo." = '".$valorCampo."'";
       
        $base = $this->accesoBD();
        $consulta = $base->prepare($sql);
        $consulta->execute();
        return "ok";
        //return $base->lastInsertId();
        $consulta = null;
   } catch (PDOException $error_listado) {
       return $error_listado->getMessage();
       //echo $error_listado->getMessage();
       //return "";
   }
}
}

}