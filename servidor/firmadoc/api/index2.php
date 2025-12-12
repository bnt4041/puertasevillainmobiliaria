<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

echo "Hola";

if (isset($_POST["agregar-firmante"])) {
    // Establecer la configuración del servidor SMTP
    $configMail = array(
        'host' => 'puertasevillainmobiliaria.online/servidor/firmadoc/api',
        'user' => 'cartero@puertasevillainmobiliaria.online/servidor/firmadoc/api',
        'pass' => 'Boliche-0064'
    );

    // Obtener los datos del formulario y crear un array asociativo
    $params = array(
        'configMail' => $configMail,
        'emailDestino' => $_POST["emailCliente"],
        'asunto' => 'Nuevo firmante agregado',
        'cuerpo' => "Hola,<br><br>Se ha agregado un nuevo firmante con los siguientes detalles:<br><br>" .
            "Nombre: {$_POST['nombre-firmante']}<br>" .
            "Apellidos: {$_POST['apellido-firmante']}<br><br>" , // Agregamos <br> para un espacio adicional
        'archivoAdjunto' => $_FILES['archivo']['tmp_name']
    );

    // Llamar a la función enviarMail con el array asociativo como parámetro
    $resultado = enviarMail($params);

    // Manejar el resultado según sea necesario
    if ($resultado == 'ok') {
        echo "Correo electrónico enviado correctamente a " . $_POST["emailCliente"];
    } else {
        echo "Error al enviar el correo electrónico.";
    }
}

function enviarMail($params)
{
    // Extraer los parámetros del array asociativo
    $configMail = $params['configMail'];
    $emailDestino = $params['emailDestino'];
    $asunto = $params['asunto'];
    $cuerpo = $params['cuerpo'];
    $archivoAdjunto = $params['archivoAdjunto'];
    

    $mail = new PHPMailer(true);
    try {
        // Configuración del servidor SMTP
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->isSMTP();
        $mail->Host = $configMail['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $configMail['user'];
        $mail->Password = $configMail['pass'];
        $mail->SMTPSecure = "ssl";
        $mail->Port = 465;

        // Destinatarios
        $mail->setFrom('cartero@puertasevillainmobiliaria.online', 'FirmAR');
        $mail->addAddress($emailDestino);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->msgHTML($cuerpo);
        
        if ($archivoAdjunto['error'] === UPLOAD_ERR_OK) {
            $mail->addAttachment($archivoAdjunto['tmp_name'], $archivoAdjunto['name']);
        }

        // Enviar el correo electrónico
        $mail->send();

        return 'ok';
    } catch (Exception $e) {
        // Registrar el error con detalles
        error_log("Error al enviar correo: " . $e->getMessage());
        return 'ko - Error: ' . $e->getMessage();
    }
}
?>
