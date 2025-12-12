<?php
require 'BD.php';

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


function enviarMail($to,$subject,$body){
    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.puertasevillainmobiliaria.online';  //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'info@puertasevillainmobiliaria.online';                     //SMTP username
        $mail->Password   = '1aSaeta9';                               //SMTP password
        $mail->CharSet = 'UTF-8';
        $mail->SMTPSecure =  PHPMailer::ENCRYPTION_STARTTLS;    //Enable implicit TLS encryption
        $mail->Port       = 587;                                 //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
    
        //Recipients
        // $mail->setFrom('info@inmobiliariapuertasevilla.com', 'Mailer');
        // $mail->addAddress('info@inmobiliariapuertasevilla.com', 'Cobros Alquileres');     //Add a recipient
        $mail->addAddress($to, 'INMOBILIARIA PUERTA SEVILLA');
        $mail->setFrom('info@puertasevillainmobiliaria.online', 'Cobros Alquileres');     //Add a recipient
        // $mail->addAddress('ellen@example.com');               //Name is optional
        //$mail->addReplyTo('info@example.com', 'Information');
        //$mail->addCC('cc@example.com');
        //$mail->addBCC('bcc@example.com');
    
        //Attachments
        //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
        //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
    
        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body    = $body;
        //$mail->AltBody = $cuerpo;
    
        $enviar = $mail->send();
        echo 'Message enviado!';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

if(isset($_GET['mailto'])){
    enviarMail($_GET['mailto'],"Prueba Email","<h1>Hola Mundo</h1>");
};

$base = new BD();
$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
$mesEscrito = $meses[date('n')-1];

if(isset($_POST['informeViv'])){
    //convertir Datos en un array
    $listado = json_decode($_POST['datos'],true);
    $cuerpo = "<h5>INFORME DE GESTIÓN DE COBROS DEL CLIENTE ".$_POST['nombre']."</h5>";
    $cuerpo .="<p>A continuación, se detalla las viviendas que estan pendiente de cobro: </p><ul>";
    foreach($listado as $fila){
        $viviendaId = $fila[0];
        $pagado = $fila[1];
        $direccion = $fila[2];
        $contaId = $fila[3];
        //GESTION DEL COBRO
        if($pagado == '1'){
            //cantidadPagada = a importe
            $cantSQL = $base->query("SELECT importe FROM contabilidad WHERE id = '".$contaId."'");
            $importe = $cantSQL[0][0];
            $base->modificaID("contabilidad",$contaId,"cantidadPagada",$importe);
        }else{
            //Registramos para email
            $cuerpo.="<li>".$direccion."</li>";
        }
    }
    $cuerpo .= "</ul><br><p>Además, el propietario indica: <p>";
    $cuerpo .="<p style='font-style: italic;'>".$_POST['obs']."</p>";
    $cuerpo.= "<br><p>Un saludo, </p>";

    //ENVIO DE EMAIL
    $cabeceras = 'MIME-Version: 1.0' . "\r\n";
    $cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
    //$cabeceras .= 'From:beni4041@gmail.com';
    $cabeceras .= 'From: info@puertasevillainmobiliaria.online';
    $para = "info@puertasevillainmobiliaria.com";
    //$para = "asesoria@puertasevillainmobiliaria.com";
    $titulo = "INFORME DE COBROS PENDIENTES DE ".$_POST['nombre']." DEL MES DE ".strtoupper($mesEscrito);
    //$enviado = @mail($para, $titulo, $cuerpo, $cabeceras);
    $mail = new PHPMailer(true);
    try {
          //Server settings
          $mail->isSMTP();                                            //Send using SMTP
          $mail->Host       = 'smtp.puertasevillainmobiliaria.online';  //Set the SMTP server to send through
          $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
          $mail->Username   = 'info@puertasevillainmobiliaria.online';                     //SMTP username
          $mail->Password   = '1aSaeta9';                               //SMTP password
          $mail->CharSet = 'UTF-8';
          $mail->SMTPSecure =  PHPMailer::ENCRYPTION_STARTTLS;    //Enable implicit TLS encryption
          $mail->Port       = 587;                                 //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
      
         $mail->addAddress('info@puertasevillainmobiliaria.com', 'INMOBILIARIA PUERTA SEVILLA');
          $mail->setFrom('info@puertasevillainmobiliaria.online', 'Cobros Alquileres');     //Add a recipient

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = $titulo;
        $mail->Body    = $cuerpo;
        $mail->AltBody = $cuerpo;
    
        $enviar = $mail->send();
        echo 'Message enviado!';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
   
};

