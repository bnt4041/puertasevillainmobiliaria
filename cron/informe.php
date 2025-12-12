<?php

require 'BD.php';
$base = new BD();
$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
$mesEscrito = $meses[date('n')-1];


?>