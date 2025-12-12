<?php

/**
 * Acceso a BD
 *
 * @author Benito Barrios Voluta Estudio
 */
class BD
{

    //put your code here
    //Defincion para la base de datos

    // private $servidor = '185.42.104.166';
    // private $bd = 'puertasevilla';
    // private $usuario = 'mypuertase86';
    // private $pass = 'Hw1ZXwlZ';
    // private $base = null;


    // ACCESO
    public function accesoBD()
    {

        $host_name = '185.42.104.166';
        $database = 'puertasevilla';
        $user_name = 'mypuertase86';
        $password = 'Hw1ZXwlZ';
        $dbh = null;
        try {
            $dbh = new PDO("mysql:host=$host_name; dbname=$database;", $user_name, $password);
            //echo "ok!";
            return $dbh;
          } catch (PDOException $e) {
            //echo "Error!:" . $e->getMessage() . "<br/>";
            return $e;
            die();
            
          }
    }

    public function consultaID($tabla, $valor, $campo)
    {
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT `" . $campo . "` FROM `" . $tabla . "` WHERE(`id` = '" . $valor . "')");
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0][0];
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }

    public function modificaID($tabla, $valor, $campo, $valorCampo)
    {
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("UPDATE `" . $tabla . "` SET `" . $campo . "` = '" . $valorCampo . "' WHERE(`id` = '" . $valor . "')");
            $consulta->execute();
            return "ok";
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado;
        }
    }

    public function registroID($tabla, $valor)
    {
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT *FROM `" . $tabla . "` WHERE `id` = '" . $valor . "'");
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado[0];
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }

    public function selectMYSQL($select, $tabla, $where)
    {
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("SELECT " . $select . " FROM `" . $tabla . "` WHERE " . $where);
            $consulta->execute();
            $listado = $consulta->fetchAll();
            return $listado;
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }

    public function borrarID($tabla, $valor)
    {
        try {
            $base = $this->accesoBD();
            $consulta = $base->prepare("DELETE FROM `" . $tabla . "` WHERE (`" . $tabla . "`.`id` = " . $valor . ")");
            $consulta->execute();
            return "ok";
            $consulta = null;
        } catch (PDOException $error_listado) {
            echo $error_listado->getMessage();
        }
    }

    public function nuevoRegistro($tabla, $keys, $valores)
    {

        try {
            //$Array asociativo
            $datos = $valores;
            $numCampos = count($datos);
            $sql = "INSERT INTO " . $tabla . " (";
            for ($i = 0; $i < $numCampos; $i++) {
                $sql .= $keys[$i];
                if ($i == $numCampos - 1) {
                } else {
                    $sql .= ", ";
                }
            }
            $sql .= ") VALUES (";
            for ($i = 0; $i < $numCampos; $i++) {
                $sql .= "'" . $datos[$i] . "'";
                if ($i == $numCampos - 1) {
                    $sql .= ")";
                } else {
                    $sql .= ", ";
                }
            }
            //echo $sql;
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

    public function query($string)
    {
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

    public function modificaRegistro($tabla, $campo, $valorCampo, $keys, $valores)
    {

        try {
            //$Array asociativo
            $datos = $valores;
            $numCampos = count($datos);
            $sql = "UPDATE " . $tabla . " SET ";
            for ($i = 0; $i < $numCampos; $i++) {
                $sql .= $keys[$i];
                $sql .= " =  ";

                if ($valores[$i] == "") {
                    $sql .= 'null';
                } else if (is_numeric($valores[$i])) {
                    $sql .= $valores[$i];
                } else {
                    $sql .= "'" . $valores[$i] . "'";
                }

                if ($i == $numCampos - 1) {
                } else {
                    $sql .= ", ";
                }
            }
            $sql .= " WHERE " . $campo . " = '" . $valorCampo . "'";

            $base = $this->accesoBD();
            $consulta = $base->prepare($sql);
            $consulta->execute();
            return "ok";
            //return $base->lastInsertId();
            $consulta = null;
        } catch (PDOException $error_listado) {
            return $error_listado->getMessage();
            echo $error_listado->getMessage();
            //return "";
        }
    }
};

if (isset($_GET['acceso'])) {
    echo "HOlaaaa";
     $base = new BD();
     $acceso = $base->accesoBD();
    $nfo = $base->query("select * from vivienda");
    var_dump($nfo);
    
}
