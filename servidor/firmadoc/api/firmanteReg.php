<?php
//modFirmante o crearlo
$keys = ['firmaId','LOPD','nombre','apellidos','nif','representa','cif','telefono','email','firmaEmail','agente','geo','firmaB64','fechaSMS','fechaFirma'];
$values = [
    $datos['firmaId'],
    1,
    $datos['nombre'],
    $datos['apellidos'],
    $datos['dni'],
    $datos['representa'],
    $datos['cif'],
    $datos['telefono'],
    $datos['email'],
    $datos['firmaEmail'],
    $datos['agente'],
    $datos['geo'],
    $datos['firmaInput'],
    $datos['fechaSMS'],
    $fechaHora
];
if(!empty($datos['firmanteDoc'])){
    //mod
    $firmanteId = $baseAR->modificaRegistro("firmantes","id",$datos['firmanteDoc'],$keys,$values);
}else{
    //añade
    $firmanteId = $baseAR->nuevoRegistro("firmantes",$keys,$values);
}