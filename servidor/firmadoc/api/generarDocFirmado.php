<?php
include_once 'functions.php';

use MailerSend\Endpoints\Webhook;

//PROCESO PARA GENERACION PDF 
// IMPORTANTE: SOLO HACER EN DEVELOPED
$datos = [];
$datos['firmaId'] = $_REQUEST['firmaId'];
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
    // Calcular la longitud del número de teléfono
    $longitud = strlen($firma['telefono']);
    // Generar los asteriscos según la longitud del número, menos los últimos 3 dígitos
    $firma['telefono'] = str_repeat('*', $longitud - 3) . substr($firma['telefono'], -3);
    if (!empty($firma['fechaFirma'])) {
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


$salida['mensaje'] = $mensaje;

echo json_encode($salida);
