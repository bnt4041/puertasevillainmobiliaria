<?php

use MailerSend\Endpoints\Webhook;

$datos = $_POST;
$mensaje = "";
$firmanteBD = $baseAR->registroID("firmantes", $datos['firmanteDoc']);
$firmaBD =  $baseAR->registroID("firma", $datos['firmaId']);
$countFirmantes = $baseAR->query("SELECT COUNT(*) as total FROM firmantes WHERE firmaId = " . $datos['firmaId'] . " AND fechaFirma IS NOT NULL")[0]['total'];

// COMPROBACIONES
if (!empty($datos['firmanteDoc'])) {
    if (empty($firmanteBD['id'])) {
        $mensaje .= "No existe el firmante. ";
    }
    if ($firmaBD['id'] != $firmanteBD['firmaId']) {
        $mensaje .= "El firmante no tiene correlación con la firma. ";
    }
} else {
    $mensaje .= "No se envió id del firmante. ";
}

if ($datos['codigo'] != $firmanteBD['firmaEmail']) {
    $mensaje .= "Código incorrecto. ";
}

if (!empty($firmanteBD['fechaFirma'])) {
    $mensaje .= "El firmante ya ha firmado. ";
}

if ($countFirmantes >= 4 && ($firmaBD['firmantesNum'] > 0 && $firmaBD['estado'] == "Firmado" || $firmaBD['firmantesNum'] == 0)) {
    $mensaje .= "El documento ya no permite más firmas. ";
}

if (strtotime($fechaHora) - strtotime($firmanteBD['fechaEmail']) >= 5 * 60) {
    $mensaje .= "Han pasado más de 5 minutos desde la solicitud de verificación. ";
}

//GENERAR DOCUMENTO FIRMADO
if (empty($mensaje)) {
    // Agregar fecha de firma 
    $baseAR->modificaID("firmantes", $datos['firmanteDoc'], "fechaFirma", $fechaHora);
    // Vemos todos los firmantes
    $firmantes = $baseAR->queryAssoc("select * from firmantes where firmaId=" . $datos['firmaId']);
    $coordX = 5;
    $coordY = 220;
    $firmantesNum = 0;
    foreach ($firmantes as $firma) {
        if (!empty($firma['fechaFirma'])) {
            //creamos sello (aunque exista)
            $linkSello = crearSello(substr($firma['firmaB64'], 22), $firma['agente'], $firma['fechaFirma'], $firma['geo'], __DIR__ . "/sellos", $datos['firmanteDoc']);
            //añadimos sello en PDF
            if ($firmantesNum != 0) {
                rename(__DIR__ . '/docs/' . $datos['firmaId'] . '/' . $datos['firmaId'] . '_s_signed.pdf', __DIR__ . '/docs/' . $datos['firmaId'] . '/' . $datos['firmaId'] . '_s.pdf');
            } else {
                $pdf = copy(__DIR__ . '/docs/' . $datos['firmaId'] . '/' . $datos['firmaId'] . '.pdf', __DIR__ . '/docs/' . $datos['firmaId'] . '/' . $datos['firmaId'] . '_s.pdf');
            }
            $pdf = __DIR__ . '/docs/' . $datos['firmaId'] . '/' . $datos['firmaId'] . '_s.pdf';
            $linkPDF = agregarImagenEnPDF($pdf, $linkSello, $coordX, $coordY);
            //Movemos cursor del sello
            $coordY = $coordY - 75;
            //add Firmantes
            $firmantesNum++;
        }
    }
    //CERTIFICADO (otro foreach de firmantes)
    $combPdf[] = $linkPDF;

    $plantilla = file_get_contents(__DIR__ . "/class/plantilla/certificado.html");
    foreach ($firmantes as $firma) {
        if (!empty($firma['fechaFirma'])) {
            //ocultar telefono
            $longitud = strlen($firma['telefono']);
            $firma['telefono'] = str_repeat('*', $longitud - 3) . substr($firma['telefono'], -3);
            //ocultar nif
            $longitud = strlen($firma['nif']);
            $firma['nif'] = str_repeat('*', $longitud - 3) . substr($firma['nif'], -3);

            //crea certificado
            $pdfCerti = crearPDF($plantilla, $firma,  __DIR__ . '/docs/' . $datos['firmaId'], 'Cert_' . $firma['id'] . '.pdf', "", "");
            //add el fichero
            $combPdf[] = $pdfCerti;
        }
    }
    //Combinar
    $linkPDF = combinarPDFs($combPdf, $linkPDF);

    // Comprobar firmantes
    $firma = $baseAR->query("SELECT * FROM firma where id=" . $datos['firmaId'])[0];
    if ($firma['firmantesNum'] > $firmantesNum) {
        $baseAR->modificaID("firma", $datos['firmaId'], "estado", "Parcial");
        $salida['estado'] = 'firmado parcialmente';
    } else {
        $baseAR->modificaID("firma", $datos['firmaId'], "estado", "Firmado");
        $salida['estado'] = 'firmado';
    }

    // Actualiza los datos de firma
    $firma = $baseAR->queryAssoc("SELECT * FROM firma where id=" . $datos['firmaId'])[0];

    $salida['firma'] = $firma;
    $salida['firmantes'] = $firmantes;

    //LOG
    $keys = ['firmaId', 'descripcion', 'fecha'];
    $values = [$datos['firmaId'], 'firma doc. el firmante nº: ' . $datos['firmanteDoc'], $fechaHora];
    $logId = $baseAR->nuevoRegistro("log", $keys, $values);
    $salida['log'] =  $baseAR->queryAssoc("SELECT * FROM log where firmaId=" . $datos['firmaId']);

    //WEBHOOK
    if (!empty($firma['webhook'])) {
        if ($firma['estado'] == "Parcial") {
            envioWebhook($salida, $linkPDF, $firma['webhook_parcial']);
        }
        if ($firma['estado'] == "Firmado") {
            envioWebhook($salida, $linkPDF, $firma['webhook']);
        }
    }


    //EMAILS
    $emailCliente = $baseAR->consultaID("cliente", $firmaBD['clienteId'], "email");
    $emailPlantilla = ($firma['estado'] == "Firmado") ? "emailFirmado.html" : "emailParcial.html";
    $asunto = ($firma['estado'] == "Firmado") ? "FirmAR - Documento firmado" : "FirmAR - Documento parcialmente firmado";
    $contenidoEmail = file_get_contents(__DIR__ . "/src/email/$emailPlantilla");
    $adjunto[] = $linkPDF;
    // Enviar correo al firmante
    foreach ($firmantes as $firmante) {
        enviarMail($configMail, $firmante['email'], $asunto, $contenidoEmail, $adjunto);
    }
    // Enviar correo al cliente
    enviarMail($configMail, $emailCliente, $asunto, $contenidoEmail, $adjunto);

    $link = $url . "/" . fileProv($linkPDF);
    $salida['link'] = $link;
    $mensaje = "Firma realizada correctamente.";
} else {
    // Log de error en las comprobaciones
    $keys = ['firmaId', 'descripcion', 'fecha'];
    $values = [$firmaBD['id'], 'error de verificacion del firmante nº: ' . $datos['firmanteDoc'], $fechaHora];
    $logId = $baseAR->nuevoRegistro("log", $keys, $values);
}

$salida['mensaje'] = $mensaje;

echo json_encode($salida);
