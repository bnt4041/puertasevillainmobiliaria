<?php
require 'BD.php';

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$base = new BD();
$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
$mesEscrito = strtoupper($meses[date('n')-1]);
$propietarios = $base->query("SELECT concat(tercero.nombre,' ',tercero.apellido1,' ',tercero.apellido2) AS 'nombreProp',tercero.id, tercero.email FROM tercero WHERE rol_id=2");
//var_dump($propietarios);
//PREPARAMOS ENVIO
foreach ($propietarios as $prop){
    $para = $prop['email'];
    //$para = "beni4041@gmail.com";
    $titulo = "SOLICITUD DEL ESTADO ACTUAL DE SUS PROPIEDADES, SRA/SR ".$prop['nombreProp']." DEL MES DE ".$mesEscrito;
    $cuerpo = file_get_contents("cuerpohtml.html");
    $cuerpo = str_replace("{{nombreProp}}", $prop['nombreProp'],$cuerpo);
    $cuerpo = str_replace("{{mes}}", $mesEscrito,$cuerpo);
    $cuerpo = str_replace("{{link}}", "https://puertasevillainmobiliaria.online/cron/FormProp.php?propietario=".$prop['id'],$cuerpo);
    $cabeceras = 'MIME-Version: 1.0' . "\r\n";
    $cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
    $cabeceras .= 'From: info@inmobiliariapuertasevilla.com';
    $titulo = "INFORME DE COBROS PENDIENTES DE ".$prop['nombreProp']." DEL MES DE ".$mesEscrito;
    //$enviado = mail($para, $titulo, $cuerpo, $cabeceras);
    $mail = new PHPMailer(true);
    try {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
        //$mail->isSMTP();                                            //Send using SMTP
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.puertasevillainmobiliaria.online';  //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'info@puertasevillainmobiliaria.online';                     //SMTP username
        $mail->Password   = '1aSaeta9';                               //SMTP password
        $mail->SMTPSecure =  PHPMailer::ENCRYPTION_STARTTLS;    //Enable implicit TLS encryption
        $mail->Port       = 587;                                 //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
    
    
        //Recipients
        // $mail->setFrom('info@inmobiliariapuertasevilla.com', 'Mailer');
        // $mail->addAddress('info@inmobiliariapuertasevilla.com', 'Cobros Alquileres');     //Add a recipient
        $mail->setFrom('info@puertasevillainmobiliaria.online', 'PUERTA SEVILLA INMOBILIARIA');
        $mail->addAddress($para);     //Add a recipient
        // $mail->addAddress('ellen@example.com');               //Name is optional
        //$mail->addReplyTo('info@example.com', 'Information');
        //$mail->addCC('cc@example.com');
        //$mail->addBCC('bcc@example.com');
    
        //Attachments
        //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
        //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
    
        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = $titulo;
        $mail->Body    = $cuerpo;
        $mail->AltBody = $cuerpo;
    
        $datos = $mail->send();
        echo "Correcto! para el propietario nº ".$prop['nombreProp'].", ".$prop['nombreProp']." al correo ".$prop['email']."<br>";
    } catch (Exception $e) {
        echo "Error! para el propietario nº ".$prop['nombreProp'].", ".$prop['nombreProp']." al email: ".$prop['email']."<br>";
    }
   

}


