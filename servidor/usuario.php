<?php

/**
 * Accesos a Login
 *
 * @author Benito Barrios Voluta Estudio
 */

include_once "BD.php";

class usuario extends BD {
    
    
    //NUEVO TERCERO
    public function NuevoTercero($nombre,$apellido1,$apellido2,$iban,$iban2,$direccion,$formaPago,$email,$telefono,$nif,$rol,$Creador,$localidad,$entidad,$nacionalidad){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("INSERT INTO `tercero` (`id`, `nombre`, `apellido1`, `localidad`, `entidad`, `nacionalidad`, "
                    . "`apellido2`, `direccion`, `email`, `iban`, `iban2`,`formaPago`, `nif`, `telefono`, "
                    . "`creador_id`, `rol_id`,`activo`,`cts`) VALUES (NULL, :nombre, "
                    . ":apellido1, :localidad,:entidad,:nacionalidad,:apellido2, :direccion, :email, :iban, :iban2, :formapago, :nif, :telefono,"
                    . " :creador, :rol,1, NULL)"); // Preparamos la consulta
            $consulta->bindParam(':nombre', $nombre);
            $consulta->bindParam(':apellido1', $apellido1);
            $consulta->bindParam(':localidad', $localidad);
            $consulta->bindParam(':nacionalidad', $nacionalidad);
            $consulta->bindParam(':entidad', $entidad);
            $consulta->bindParam(':apellido2', $apellido2);
            $consulta->bindParam(':iban', $iban);
            $consulta->bindParam(':iban2', $iban2);
            $consulta->bindParam(':formapago', $formaPago);
            $consulta->bindParam(':direccion', $direccion);
            $consulta->bindParam(':email', $email);
            $consulta->bindParam(':nif', $nif);
            $consulta->bindParam(':telefono', $telefono);
            $consulta->bindParam(':creador', $Creador);
            $consulta->bindParam(':rol', $rol);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
            $consulta = $base->prepare("SELECT Max(`id`) AS 'id_tercero' FROM `tercero`");
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0]['id_tercero'];
            $consulta = null;
        } catch (PDOException $error_listado) {
            return $error_listado->getMessage();
        }
    }
    
    
    //MODIFICA TERCERO
     public function modificaTercero($tercero,$nombre,$apellido1,$apellido2,$iban,$iban2,$direccion,$formaPago,$email,$telefono,$nif,$rol,$Creador,$localidad,$entidad,$nacionalidad){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE `tercero` SET `nombre` = :nombre, "
                    . "`apellido1` = :apellido1, `localidad` = :localidad, `nacionalidad` = :nacionalidad, `entidad` = :entidad ,`apellido2` = :apellido2, `direccion` = :direccion, `email` = :email, "
                    . "`iban` = :iban, `iban2` = :iban2 ,`formaPago` = :formapago, `nif` = :nif, `telefono` = :telefono WHERE `id` =:tercero ");
            // Preparamos la consulta
            $consulta->bindParam(':tercero', $tercero);
            $consulta->bindParam(':nombre', $nombre);
            $consulta->bindParam(':apellido1', $apellido1);
            $consulta->bindParam(':nacionalidad', $nacionalidad);
            $consulta->bindParam(':localidad', $localidad);
            $consulta->bindParam(':entidad', $entidad);
            $consulta->bindParam(':apellido2', $apellido2);
            $consulta->bindParam(':iban', $iban);
            $consulta->bindParam(':iban2', $iban2);
            $consulta->bindParam(':formapago', $formaPago);
            $consulta->bindParam(':direccion', $direccion);
            $consulta->bindParam(':email', $email);
            $consulta->bindParam(':nif', $nif);
            $consulta->bindParam(':telefono', $telefono);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
            return "ok";
            $consulta = null;
        } catch (PDOException $error_listado) {
            return $error_listado->getMessage();
        }
    }
    
    
    //NUEVO USUARIO WEB
    public function NuevoUsuario($email,$id,$tipo,$usuarioCreador){
       try{     
           $base = $this->accesoBD();
            $consulta = $base->prepare("INSERT INTO `usuario` (`id`, `email`, `pass`,`tercero_id`, `creador_id`,`rol_id`,`cts`) "
                    . "VALUES (NULL, :email, 'PROV',:tercero,:creador,:rol, NULL)"); // Preparamos la consulta
            $consulta->bindParam(':email', $email);
            $consulta->bindParam(':tercero', $id);
            $consulta->bindParam(':creador', $usuarioCreador);
            $consulta->bindParam(':rol', $tipo);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
            } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
            
    }
    
    //MODIFICAR USUARIO WEB
    public function modificaUsuario($id,$email){
        
       try{     
           $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE `usuario` SET `email` = :email  WHERE `tercero_id`=:tercero");
            $consulta->bindParam(':email', $email);
            $consulta->bindParam(':tercero', $id);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
            return "ok";
            } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
            
    }
    
    
    //ENVIO DE CONTRASEÑA
    public function envioPass($email,$cuerpo,$titulo){     
        $emailHash = password_hash($email, PASSWORD_DEFAULT,['cost'=>15]);
        $cuerpoEnvio = file_get_contents($cuerpo);
        $cuerpoMensaje = str_replace("emailHash",$emailHash,$cuerpoEnvio);
        $headers = "MIME-Version: 1.0\r\n"; 
        $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
        //mail($email,$titulo,$cuerpoMensaje,$headers);
    }
    
    
    public function cambiaPass($email,$pass){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE `usuario` SET `pass`=:pass WHERE(`email` = :email)"); // Preparamos la consulta
            $consulta->bindParam(':email', $email);
            $consulta->bindParam(':pass', password_hash($pass, PASSWORD_DEFAULT,['cost'=>15]) );
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return "ok";
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function listadoPropietario(){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT `id`,(CONCAT(`nombre`,' ',`apellido1`,' ',apellido2)) AS 'nombre' FROM `tercero` WHERE (`rol_id` = '2')"); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }

    public function listadoInquilino(){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT `id`,(CONCAT(`nombre`,' ',`apellido1`,' ',apellido2)) AS 'nombre' ,`telefono`  FROM `tercero` WHERE (`rol_id` = '3')"); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function datosUsuario($id){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT * FROM `tercero` WHERE (`id` = ".$id.")"); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0];
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function inquilinosLibres(){
        try {
            $base = $this->accesoBD();
            // $consulta = $base->prepare("SELECT tercero.id, CONCAT(tercero.nombre,' ',tercero.apellido1,' ',apellido2) AS 'nombre',(SELECT MAX(vigente) FROM contratoUsuario WHERE contratoUsuario.inquilino_id = tercero.id) AS 'vigencia' FROM tercero LEFT JOIN contratoUsuario ON tercero.id = contratoUsuario.inquilino_id WHERE tercero.rol_id = '3' AND (contratoUsuario.vigente != 1 OR contratoUsuario.vivienda_id IS NULL) GROUP BY id HAVING vigencia = 0 OR vigencia IS null");
            $consulta = $base->prepare("SELECT tercero.id, CONCAT(tercero.nombre,' ',tercero.apellido1,' ',apellido2) AS 'nombre',(SELECT MAX(vigente) FROM contratoUsuario WHERE contratoUsuario.inquilino_id = tercero.id) AS 'vigencia' FROM tercero LEFT JOIN contratoUsuario ON tercero.id = contratoUsuario.inquilino_id WHERE tercero.rol_id = '3'  GROUP BY id"); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
   

    public function FiltroPropietarios(){

        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT contratopropietario.vivienda_id,contratopropietario.id,vivienda.nombre,vivienda.direccion");
            
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }

    }
}