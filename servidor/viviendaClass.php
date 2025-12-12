<?php

/**
 * Accesos a Login
 *
 * @author Benito Barrios Voluta Estudio
 */

include_once "BD.php";

class vivienda extends BD {
    
    
    //NUEVA VIVIENDA
    public function nuevaVivienda($direccion,$superficieVivienda,$bagnosVivienda,$propietarioVivienda,$habitacionesVivienda,$suministrosVivienda,$usuarioCreador,$colorVivienda,$ref,$obs,$catastroVivienda,$certificadoVivienda){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("INSERT INTO `vivienda` (`ref`,`direccion`,`propietario_id`, `superficie`, `certificado`, `catastro`,"
                    . "`bagno`, `dormitorio`,`localidad`, `suministro`, `color`,`obs`, `creador_id`, `cts`) VALUES "
                    . "(:ref,:direccion,:propietario, :superficie,:certificado,:catastro,:bagnos,:dormitorios,'',:suministros,:color,:color,:creador,NULL);"); // Preparamos la consulta
            $consulta->bindParam(':direccion', $direccion);
            $consulta->bindParam(':propietario', $propietarioVivienda);
            $consulta->bindParam(':superficie', $superficieVivienda);
            $consulta->bindParam(':bagnos', $bagnosVivienda);
            $consulta->bindParam(':dormitorios',$habitacionesVivienda);
            $consulta->bindParam(':suministros', $suministrosVivienda);            
            $consulta->bindParam(':color', $colorVivienda);
            $consulta->bindParam(':certificado', $certificadoVivienda);
            $consulta->bindParam(':catastro', $catastroVivienda);
            $consulta->bindParam(':creador', $usuarioCreador);
            $consulta->bindParam(':ref', $ref);
            $consulta->bindParam(':obs', $obs);
            //$consulta->bindParam(':compañia', $compañiaVivienda);
            //$consulta->bindParam(':ncontrato', $nContratoVivienda);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
            $consulta = $base->prepare("SELECT Max(`id`) AS 'id_vivienda' FROM `vivienda`");
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0]['id_vivienda'];
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function listadoVivienda(){
        try {
            $base = $this->accesoBD();
            $sql = "SELECT vivienda.id, vivienda.ref, vivienda.direccion,vivienda.propietario_id, concat(nombre,' ',apellido1,' ',apellido2) AS 'propietario',estado, MAX(ffin) as 'ffin',MAX(contratoUsuario.vigente) as 'vigente' FROM vivienda LEFT JOIN tercero ON vivienda.propietario_id = tercero.id LEFT JOIN contratoUsuario ON contratoUsuario.vivienda_id = vivienda.id GROUP BY vivienda.id";
            $consulta = $base->prepare($sql); // Preparamos la consulta
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
    public function datosVivienda($id){
        try {
            $base = $this->accesoBD();
            $sql = "SELECT * FROM `vivienda` WHERE `id` = :id";
            $consulta = $base->prepare($sql); // Preparamos la consulta
            $consulta->bindParam(':id', $id);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
     
     //MODIFICA VIVIENDA
    public function modificaVivienda($id,$direccion,$superficieVivienda,$bagnosVivienda,$propietarioVivienda,$habitacionesVivienda,$suministrosVivienda,$colorVivienda,$usuarioCreador,$ref,$obs,$catastroVivienda,$certificadoVivienda){
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE `vivienda` SET `direccion` = :direccion,"
                    . "`propietario_id` = :propietario,`certificado` = :certificado,`catastro` = :catastro, `superficie` = :superficie, "
                    . "`bagno` = :bagnos, `dormitorio` = :dormitorios, `suministro` = :suministros, `color` = :color, `ref` = :ref,`obs` = :obs WHERE "
                    . " `vivienda`.`id` = :id"); // Preparamos la consulta
            $consulta->bindParam(':direccion', $direccion);
            $consulta->bindParam(':propietario', $propietarioVivienda);
            $consulta->bindParam(':superficie', $superficieVivienda);
            $consulta->bindParam(':bagnos', $bagnosVivienda);
            $consulta->bindParam(':dormitorios',$habitacionesVivienda);
            $consulta->bindParam(':suministros', $suministrosVivienda);
            $consulta->bindParam(':certificado', $certificadoVivienda);
            $consulta->bindParam(':catastro', $catastroVivienda);   
            $consulta->bindParam(':color', $colorVivienda);
            $consulta->bindParam(':id', $id);
            $consulta->bindParam(':ref', $ref);
            $consulta->bindParam(':obs', $obs);
            $consulta->setFetchMode(PDO::FETCH_ASSOC);
            $consulta->execute();
            $consulta = null;
            return $id;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }
    
}
