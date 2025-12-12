<?php

/**
 * Accesos a Login
 *
 * @author Benito Barrios Voluta Estudio
 */

include_once "BD.php";

class login extends BD {
    
    //LOGIN
    public function acceder($email,$pass){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT `id`,`email`,`pass`,tercero_id FROM `usuario` WHERE (`email`=:login)"); // Preparamos la consulta
            $consulta->bindParam(':login', $email);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            $login_ok = password_verify($pass,$listado[0]['pass']); //devuelve false si no hay o si existe
            if ($login_ok){
                $base = new BD();
                $activo = $base->consultaID("tercero",$listado[0]['tercero_id'],"activo");
                if($activo == '1'){
                    return 1; 
                }else{
                    return 0;
                }
            }else{
                return 0;
            }
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    //USUARIO
    public function usuario($email){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT * FROM `usuario` WHERE (`email`=:login)"); // Preparamos la consulta
            $consulta->bindParam(':login', $email);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0];
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    //ROL
    public function rol($id){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT * FROM `rol` WHERE (`id`=:id)"); // Preparamos la consulta
            $consulta->bindParam(':id', $id);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0]['nombre'];
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    //funcion existe campo en Tercero
    public function existeenTercero($dato, $campo){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT `".$campo."` FROM `tercero` WHERE (`".$campo."` = :dato)"); // Preparamos la consulta
            $consulta->bindParam(':dato', $dato);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            $coincidencias = count($listado);
            return $coincidencias;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
     //USUARIO
    public function tercero($email){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT * FROM `tercero` WHERE (`email`=:login)"); // Preparamos la consulta
            $consulta->bindParam(':login', $email);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0];
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    
    
}
