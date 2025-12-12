<?php
// include_once __DIR__.'/functions.php';
//CREACION DE FIRMA
// echo "llega firma";
$mensaje = "";
$datos = $_POST;

$datos['fecha'] = isset($datos['fecha'])?$datos['fecha']:$hoy;
$datos['coordX'] = isset($datos['coordX'])?$datos['coordX']:200;
$datos['coordY'] = isset($datos['coordY'])?$datos['coordY']:200;

//REVISIÓN DE DATOS 
$mensaje .= !isset($datos['doc'])?"No hay nombre de documento":"";
$datos['firmantesNum'] = isset($datos['firmantesNum'])?$datos['firmantesNum']:0;

//DATOS ADICIONALES
//TOKEN
$token = $datos['token'];
$cliente = $baseAR->selectMYSQL('*', "cliente", "token = '$token'")[0];
$clienteId = $cliente['id'];

if (empty($cliente)) {
    $mensaje .= "No se ha encontrado al cliente. ";
} else {
    //CUOTA
    $cuota = $cliente['cuota'];
    if ($cuota <= 0) {
        $mensaje .= "Cuotas agotadas. ";
    }
}

//CADUCIDAD
$datos['fechaCad'] = isset($datos['fechaCad']) ? $datos['fechaCad'] : date("Y-m-d", strtotime($datos['fecha']) + 60 * 60 * 24 * 7);
if (strtotime($datos['fechaCad']) < strtotime($hoy)) {
    $mensaje .= "La fecha de caducidad introducida es anterior a la fecha actual. ";
}

//DOCs
if(!validarArchivoPDF($_FILES['files']) && empty($datos['base64'])){
    $mensaje .="No hay documento enviado, o no es pdf. ";
}

//FIRMANTES
if(!empty($datos['firmantes'])){
    $firmantes = json_decode($datos['firmantes'],true);
    $firmantesNum = count($firmantes);
    if ($datos['firmantesNum'] < $firmantesNum) {
        $datos['firmantesNum'] = $firmantesNum;
    }
    if ($firmantesNum > 4) {
        $mensaje .= "Se han definido más de 4 firmantes. ";
    }
    foreach ($firmantes as $dato){
        if(!isset($dato['telefono'])){
            $mensaje .="Falta teléfono de algún firmante. ";
        }
        if(!isset($dato['email'])){
            $mensaje .="Falta email de algún firmante. ";
        }
    }
}

// //VERIFICAR SI TODO ESTA OK
if(empty($mensaje)){
    //creamos registro 
    $firmas = $datos;
    unset($firmas['token']);
    unset($firmas['firmantes']);
    unset($firmas['action']);
    unset($firmas['cif']);
    unset($firmas['base64']);
    $firmas['estado'] = "Enviado";
    $firmas['clienteId'] = $clienteId;
    // //cif o clienteId
    // if(!empty($datos['cif'])){
    //     $firmas['clienteId'] = ($baseAR->query('select * from cliente where cif="'.$datos['cif'].'"'))[0][0];
    // }
    $keys = array_keys($firmas);
    $values = array_values($firmas);
    $firmaId = $baseAR->nuevoRegistro("firma",$keys,$values);
    $salida['firma'] = $firmaId;
    $salida['link'] = $url."/index.php?doc=".encrypt(json_encode([$firmaId,$datos['doc']]),$key);

    //Creamos firmantes
    if(!empty($firmantes)){
        foreach($firmantes as $firmante){
            //Registrar cada firmante
            $firmante['firmaId'] = $firmaId;
            $keys = ['firmaId','nombre','apellidos','nif','cargo','representa','cif','telefono','email',];
            $values = [
                $firmante['firmaId'],
                $firmante['nombre'],
                $firmante['apellidos'],
                $firmante['nif'],
                $firmante['cargo'],
                $firmante['representa'],
                $firmante['cif'],
                $firmante['telefono'],
                $firmante['email']
            ];
            // $values = [];

            // foreach ($keys as $key) {
            //     if (array_key_exists($key, $firmante)) {
            //         $values[] = $firmante[$key];
            //     } else {
            //         $values[] = ""; // Si la clave no existe, añadir un string vacío
            //     }
            // }
            //Registro
            $firmanteId = $baseAR->nuevoRegistro("firmantes", $keys, $values);
            $link = "&firmante=".encrypt(json_encode([$firmanteId]),$key);
            $salida['firmante'][] = $salida['link'].$link;
            //Informamos al firmante
            $emailFirmante = file_get_contents(__DIR__."/src/email/emailFirmante.html");
            $emailFirmante = str_replace("_{nombreFirmante}_", $firmante['nombre'], $emailFirmante);
            $emailFirmante = str_replace("_{enlaceFirmante}_", $salida['link'].$link, $emailFirmante);
            $asunto = "FirmAR - Solicitud de firma";
            echo "antes de enviar mail";
            enviarMail($configMail, $firmante['email'], $asunto, $emailFirmante);
        }
    }
    //movemos fichero
    if(validarArchivoPDF($_FILES['files'])){
        $mensaje = guardarArchivo($_FILES['files'], $firmaId, __DIR__."/docs");
    }else{
        $base64 = json_decode($datos['base64']);
        $nombre = $base64['name'];
        $file = base64_decode($$base64['base']);
        file_put_contents(__DIR__."/docs/".$file, $$file);
        $mensaje = "El archivo se ha subido correctamente.";
    }

    // Crear Log - Firma realizada
    $keys = ['firmaId','descripcion','fecha'];
    $values = [$firmaId,'nueva firma',$fechaHora];
    $logId = $baseAR->nuevoRegistro("log",$keys,$values);

    //Crear consumo de cuota
    $coste = 1;
    $cuota -= $coste;
    $baseAR->modificaID("cliente", $clienteId, "cuota", $cuota);
    //$keys = ['clienteId', 'firmaId', 'coste'];
    //$values = [$clienteId, $firmaId, $coste];
    //$consumoId = $baseAR->nuevoRegistro("consumo", $keys, $values);

    //Informamos al cliente
    $emailCliente = file_get_contents(__DIR__."/src/email/emailCliente.html");
    $emailCliente = str_replace("_{enlace}_", $salida['link'], $emailCliente);
    $emailCliente = str_replace("_{cuotasRestantes}_", $cuota, $emailCliente);
    $asunto = "FirmAR - Documento generado";
    enviarMail($configMail, $cliente['email'], $asunto, $emailCliente);
} else {
    // Crear log - Firma no creada
    $keys = ['firmaId', 'descripcion', 'fecha'];
    $values = [$firmaId, 'error al crear nueva firma: ' . $mensaje, $fechaHora];
    $logId = $baseAR->nuevoRegistro("log",$keys,$values);
}

$salida['mensaje'] = $mensaje;

echo json_encode($salida);

?>