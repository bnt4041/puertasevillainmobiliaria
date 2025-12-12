<?php
    /*
        ROL ADMINISTRADOR -> CREAR INCIDENCIA
    */
    session_start();
    include("../conexion.inc.php");
    
    include_once("../../../../BD.php");
    $base = new BD();
    
    if (!empty($_REQUEST['descripcion']) && !empty($_REQUEST['viviendas'])) {
        
        $keys= ["fecha","ref","tipo","forma","concepto","descripcion","idVivienda","creador_id"];
        $ano = date("Y");  
        $ref= $base->query("SELECT CAST(SUBSTRING_INDEX(ref, ' /', 1) AS SIGNED) AS num FROM mantenimiento WHERE CAST(SUBSTRING_INDEX(ref, ' /', -1) AS SIGNED)=$ano ORDER BY num DESC limit 1");


        $concepto = $_REQUEST['concepto']; 
        $descripcion = $_REQUEST['descripcion']; 
        $idVivienda = $_REQUEST['viviendas'];
        $tipo = $_REQUEST['tipo'];
        $forma = $_REQUEST['forma'];
        $creador=$_SESSION['usuario']['id'];


        $valores=[date("Y-m-d H:i:s"),($ref[0][0]+1)." /".$ano,$tipo,$forma,$concepto,$descripcion,$idVivienda,$creador];

        $idMantenimiento=$base->nuevoRegistro("mantenimiento",$keys,$valores);
        echo $idMantenimiento;

        if($idMantenimiento=0){
            echo "algo va mal";
        }
    } else {
        echo  "Hay datos incorrectos";
    }
?>