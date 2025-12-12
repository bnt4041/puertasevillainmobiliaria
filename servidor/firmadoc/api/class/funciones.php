<?php
//echo $dolibarr_main_document_root."/ar/class/library/vendor/autoload.php";
if (file_exists(__DIR__ . "/library/vendor/autoload.php")) {
    include_once __DIR__ . "/library/vendor/autoload.php";
}
if (file_exists(__DIR__ . "/library/fpdf/fpdf.php")) {
    include_once __DIR__ . "/library/fpdf/fpdf.php";
}
if (file_exists(__DIR__ . '/../info.php')) {
    include_once __DIR__ . '/../info.php';
}
//include_once 'BD.php';



date_default_timezone_set("Europe/Madrid");

// $urlAPI = 'https://gestion.carrerovera.es/api/index.php/';
// $base = $baseAR;
// $base->accesoBD();
// $usuario = isset($_REQUEST['login'])?$_REQUEST['login']:$_REQUEST['usuario'];
// $user = $base->query("SELECT * from vol_user WHERE login='admin'");
// $keyAPI = 'pe7biKN5DlED5SjQ3m32KAx33f4pZ1wV';
// $hoy = date("Y-m-d");
// echo $keyAPI;

// FUNCIONES

// SESION
//     ini_set('session.cache_expire', 200000);    
//     ini_set('session.cache_limiter', 'none');
//     ini_set('session.cookie_lifetime', 2000000);
//     ini_set('session.gc_maxlifetime', 200000); //el mas importante


// session_start();
// //var_dump(DOL_DOCUMENT_ROOT);


function callAPI($method, $apikey, $url, $data = false)
{
    $curl = curl_init();
    $httpheader = ['DOLAPIKEY: ' . $apikey];

    switch ($method) {
        case "POST":
            curl_setopt($curl, CURLOPT_POST, 1);
            $httpheader[] = "Content-Type: application/json";

            if ($data)
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

            break;
        case "PUT":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'PUT');
            $httpheader[] = "Content-Type: application/json";

            if ($data)
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

            break;
        default:
            if ($data)
                $url = sprintf("%s?%s", $url, http_build_query($data));
    }

    // Optional Authentication:
    // curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    // curl_setopt($curl, CURLOPT_USERPWD, "username:password");

    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $httpheader);

    $result = curl_exec($curl);

    if ($result === false) {
        // Error occurred, capture and return cURL error information
        $error_message = curl_error($curl);
        $error_code = curl_errno($curl);
        curl_close($curl);
        return [
            'error' => true,
            'error_code' => $error_code,
            'error_message' => $error_message,
        ];
    }

    curl_close($curl);

    return $result;
}

function validarArchivoPDF($files)
{
    // Verificar si se ha enviado algún archivo
    if (empty($files['name'])) {
        //echo "Error: No se ha enviado ningún archivo";
        return false; // No se ha enviado ningún archivo
    }
    
    // Obtener la extensión del archivo
    $extension = pathinfo($files['name'], PATHINFO_EXTENSION);
    
    // Verificar si el archivo es un PDF
    if (strtolower($extension) !== 'pdf') {
        //echo "Error: El archivo no es un PDF. Extensión detectada: " . $extension;
        return false; // El archivo no es un PDF
    }
    
    //echo "Archivo PDF válido";
    return true; // Todo está bien, hay un único archivo PDF
}

function enviarPOST($url, $datos)
{
    // Configura las opciones de contexto, incluyendo el método POST y los datos a enviar
    $opciones = array(
        'http' => array(
            'method'  => 'POST',
            'header'  => 'Content-type: application/x-www-form-urlencoded',
            'content' => http_build_query($datos),
        ),
    );

    // Crea el contexto
    $contexto = stream_context_create($opciones);

    // Realiza la solicitud POST
    $resultado = file_get_contents($url, false, $contexto);

    // Verifica si la solicitud fue exitosa
    if ($resultado === FALSE) {
        // Manejo de errores
        return 'Error al enviar la solicitud POST';
    } else {
        // Devuelve la respuesta
        return $resultado;
    }
}

function encrypt($data, $key)
{
    // AES-256 key should be 32 bytes
    $key = substr(hash('sha256', $key, true), 0, 32);

    // Generate a random IV
    $iv = openssl_random_pseudo_bytes(16);

    // Encrypt the data
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);

    // Combine IV and encrypted data
    $result = $iv . $encrypted;

    // Encode the result to base64
    $base64 = base64_encode($result);

    // Convert to base64url
    return str_replace(['+', '/', '='], ['-', '_', ''], $base64);
}

function decrypt($encrypted_data, $key)
{
    // AES-256 key should be 32 bytes
    $key = substr(hash('sha256', $key, true), 0, 32);

    //Convert base64url to base64
    $encrypted_data = str_replace(['-', '_'], ['+', '/'], $encrypted_data);
    $mod4 = strlen($encrypted_data) % 4;
    if ($mod4) {
        $encrypted_data .= substr('====', $mod4);
    }

    // Decode the base64 string
    $decoded_data = base64_decode($encrypted_data);

    // Extract IV and encrypted data
    $iv = substr($decoded_data, 0, 16);
    $encrypted = substr($decoded_data, 16);

    // Decrypt the data
    $decrypted = openssl_decrypt($encrypted, 'aes-256-cbc', $key, 0, $iv);

    return $decrypted;
}

use setasign\Fpdi\Fpdi;
use Intervention\Image\ImageManagerStatic as Image;

function agregarImagenEnPDF($pdfPath, $imagePath, $x, $y)
{
    // Obtener el nombre del archivo sin extensión y la extensión
    $info = pathinfo($pdfPath);
    $filename = $info['filename'];
    $extension = $info['extension'];

    // Crear un nuevo nombre para el archivo PDF firmado
    $pdfSignedPath = $info['dirname'] . '/' . $filename . '_signed.' . $extension;

    // Inicializar FPDI
    $pdf = new Fpdi();

    // Iterar sobre cada página del PDF original
    for ($pageNumber = 1; $pageNumber <= $pdf->setSourceFile($pdfPath); $pageNumber++) {
        // Importar la página del PDF original
        $tplIdx = $pdf->importPage($pageNumber);
        $pdf->addPage();
        $pdf->useTemplate($tplIdx, 0, 0);

        // Cargar la imagen y rotarla 90 grados
        $image = Image::make($imagePath)->rotate(90);

        // Obtener dimensiones de la imagen
        $imgHeight = $image->width() / 10;
        $imgWidth = $image->height() / 10;

        // Convertir la imagen a formato PNG
        $image->encode('png');

        // Obtener los datos de la imagen en formato de cadena
        $imageData = $image->encoded;

        // Crear un nombre temporal para la imagen
        $tmpImage = tempnam(sys_get_temp_dir(), 'rotated_image_') . '.png';

        // Guardar la imagen en el archivo temporal
        file_put_contents($tmpImage, $imageData);

        // Agregar la imagen en las coordenadas indicadas
        $pdf->Image($tmpImage, $x, $y, $imgHeight, $imgWidth);
    }

    // Salvar el nuevo PDF con sufijo "_signed"
    $pdf->Output($pdfSignedPath, 'F');

    return $pdfSignedPath;
}

function crearPDF($plantilla, $datos, $destino, $nombreFichero, $cabecera, $pie)
{

    //Pasamos esa vista a PDF

    //Le indicamos el tipo de hoja y la codificación de caracteres
    $html = $plantilla;
    //datos en html
    $salida = $html;
    foreach ($datos as $fila => $contenido) {
        $salida = str_replace('${' . $fila . '}', $contenido, $salida);
        //echo $fila." ".$contenido;
    }
    $config['format'] = 'A4';
    $config['margin_top'] = 10;
    $config['margin_header'] = 8;
    $config['margin_bottom'] = 10;
    $config['margin_footer'] = 2;
    $mipdf = new \Mpdf\Mpdf($config);
    if (!empty($pie)) {
        $mipdf->SetHTMLFooter($pie);
    }
    if (!empty($cabecera)) {
        $mipdf->SetHTMLHeader($cabecera);
    }
    //echo $cabecera.$salida.$pie;
    $mipdf->WriteHTML($salida);

    $mipdf->allow_charset_conversion = true;
    //    Generamos el PDF
    if ($mipdf->Output($destino . "/" . $nombreFichero . ".pdf", \Mpdf\Output\Destination::FILE) === false) {
        // Si hubo un error al generar el PDF, muestra un mensaje de error
        echo 'Error al generar el PDF: ' . $mpdf->getError();
    };

    return $destino . "/" . $nombreFichero . ".pdf";
};


function guardarArchivo($archivo, $id, $directorio)
{
    // Verificar si se ha enviado un archivo
    if (isset($archivo['name']) && isset($id) && isset($directorio)) {

        // Verificar si el directorio existe
        if (!is_dir($directorio . '/' . $id)) {
            // Si no existe, intentar crear el directorio
            if (!mkdir($directorio . '/' . $id, 0777, true)) {
                return 'Error al crear el directorio.';
            }
        }

        // Obtener la información del archivo
        $archivo_nombre = $archivo['name'];
        $archivo_tipo = $archivo['type'];
        $archivo_tamano = $archivo['size'];
        $archivo_tmp = $archivo['tmp_name'];

        // Verificar si el archivo es un PDF
        if (strtolower(pathinfo($archivo_nombre, PATHINFO_EXTENSION)) == 'pdf') {

            // Mover el archivo al directorio con el nombre del ID
            $archivo_destino = $directorio . '/' . $id . '/' . $id . '.pdf';

            if (move_uploaded_file($archivo_tmp, $archivo_destino)) {
                return 'El archivo se ha subido correctamente.';
            } else {
                return 'Error al subir el archivo.';
            }
        } else {
            return 'Por favor, sube un archivo PDF.';
        }
    } else {
        return 'Por favor, asegúrate de enviar un archivo, un ID y un directorio.';
    }
}


require_once __DIR__ . '/library/PHPMailer/src/Exception.php';
require_once __DIR__ . '/library/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/library/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function enviarMail($configMail, $email, $subject, $body, $datosAdjuntos = array())
{
    $mail =  new PHPMailer(true);
    echo "aqui?";
    var_dump($configMail);
    try {
        // Configuración del servidor SMTP
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Enable verbose debug output
        $mail->SMTPDebug = 0;
        $mail->isSMTP(); // Send using SMTP
        $mail->Host = $configMail['host']; // Set the SMTP server to send through
        $mail->SMTPAuth = true; // Enable SMTP authentication
        $mail->Username = $configMail['user']; // SMTP username
        $mail->Password = $configMail['pass']; // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Enable implicit TLS encryption
        $mail->Port = 465; // TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        // Configuración del mensaje
        $mail->setFrom($configMail['user']);
        $mail->addAddress($email);

        // Configuración de codificación UTF-8
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        foreach ($datosAdjuntos as $archivo) {
            $mail->addAttachment($archivo); // Añadir adjuntos
        }

        // Contenido del mensaje
        $mail->isHTML(true); // Establecer el formato del correo electrónico a HTML
        $mail->Subject = $subject;
        $mail->Body = $body;

        // Enviar el correo electrónico
        $mail->send();

        // echo 'Correo enviado con éxito.';
        return 'ok';
    } catch (Exception $e) {
        // echo "Error al enviar el correo. Detalles del error: {$mail->ErrorInfo}";
        return 'ko';
    }
}

function filesDir($directorio)
{
    // Verificar si el directorio existe
    if (!is_dir($directorio)) {
        die("El directorio especificado no existe.");
    }

    // Obtener la lista de archivos en el directorio
    $archivos = scandir($directorio);

    // Inicializar el array para almacenar los resultados
    $resultado = array();

    // Iterar sobre la lista de archivos
    foreach ($archivos as $archivo) {
        // Excluir los directorios "." y ".."
        if ($archivo != "." && $archivo != "..") {
            // Construir la ruta completa del archivo
            $rutaCompleta = $directorio . '/' . $archivo;

            // Agregar el nombre del archivo y la ruta al array de resultados
            $resultado[] = array(
                'nombre' => $archivo,
                'ruta' => $rutaCompleta
            );
        }
    }

    return $resultado;
}


function scanCarpetas($directorio)
{
    $contenido = scandir($directorio);
    $resultado = [];

    foreach ($contenido as $elemento) {
        // Excluye los directorios "." y ".."
        if ($elemento !== "." && $elemento !== "..") {
            $rutaCompleta = $directorio . '/' . $elemento;

            if (is_dir($rutaCompleta)) {
                // Es un directorio, procesa de forma recursiva
                $resultado[] = scanCarpetas($rutaCompleta);
            } else {
                // Es un archivo, agrega nombre y ruta
                $resultado[] = [
                    'nombre' => $elemento,
                    'ruta' => $rutaCompleta
                ];
            }
        }
    }

    return [
        'directorio' => $directorio,
        'contenido' => $resultado
    ];
}

function generarArbol($ruta)
{
    $arbol = [];

    $archivos = scandir($ruta);

    foreach ($archivos as $archivo) {
        if ($archivo != "." && $archivo != "..") {
            $rutaCompleta = $ruta . '/' . $archivo;

            $nodo = [
                'id' => $rutaCompleta,
                'text' => $archivo,
                'a_attr' => ['ruta' => $rutaCompleta],
                'icon' => 'jstree-file'
            ];

            if (is_dir($rutaCompleta)) {
                $nodo['icon'] = '';
                $nodo['a_attr'] = '';
                // Si es un directorio, generar el árbol para el directorio
                $nodo['children'] = generarArbol($rutaCompleta);
            }

            $arbol[] = $nodo;
        }
    }

    return $arbol;
}

function subirFiles($carpetaDestino, $archivos)
{
    $archivosCopiados = array();

    // Verifica si la carpeta de destino existe, si no, intenta crearla
    if (!file_exists($carpetaDestino)) {
        mkdir($carpetaDestino, 0777, true);
    }

    // Itera sobre los archivos recibidos
    foreach ($archivos['tmp_name'] as $index => $tmp_name) {
        $archivoNombre = basename($archivos['name'][$index]);
        $archivoDestino = $carpetaDestino . '/' . $archivoNombre;

        // Intenta mover el archivo al destino
        if (move_uploaded_file($tmp_name, $archivoDestino)) {
            $archivosCopiados[] = $archivoDestino;
            //echo "Archivo '$archivoNombre' subido correctamente.<br>";
        } else {
            //echo "Error al subir el archivo '$archivoNombre'.<br>";
        }
    }

    return $archivosCopiados;
}


function arrayNominales($array)
{
    $nuevoArray = array();

    foreach ($array as $clave => $valor) {
        if (!is_numeric($clave)) {
            $nuevoArray[$clave] = $valor;
        }
    }

    return $nuevoArray;
}


function crearSello($imagenBase64, $texto1,$fecha, $texto2, $carpetaGuardar, $nombre)
{
    // Crear una imagen con un fondo blanco
    $imagen = imagecreatetruecolor(700, 200);

    // Definir colores
    $blanco = imagecolorallocate($imagen, 255, 255, 255);
    $negro = imagecolorallocate($imagen, 0, 0, 0);

    // Rellenar el fondo de la imagen con blanco
    imagefilledrectangle($imagen, 0, 0, 700, 200, $blanco);

    // Convertir la imagen en base64 a un recurso de imagen
    $imagen_decodificada = imagecreatefromstring(base64_decode($imagenBase64));

    // Obtener dimensiones originales de la imagen
    $anchoOriginal = imagesx($imagen_decodificada);
    $altoOriginal = imagesy($imagen_decodificada);

    // Calcular nuevas dimensiones para ajustarse al cuadrado de 250x200
    $nuevoAncho = 250;
    $nuevoAlto = intval($altoOriginal * ($nuevoAncho / $anchoOriginal));

    // Redimensionar y copiar la imagen en la mitad izquierda
    imagecopyresampled($imagen, $imagen_decodificada, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $anchoOriginal, $altoOriginal);

    // Añadir un borde sólido alrededor de la imagen
    imagerectangle($imagen, 2, 2, 698, 198, $negro);

    // Obtener la hora actual
    $hora_actual = $fecha;

    // Añadir la hora en la mitad derecha
    imagettftext($imagen, 35, 0, 260, 50, $negro, __DIR__ . '/texto.ttf', $hora_actual);

    // Añadir líneas de texto
    // Dividir el texto en líneas de máximo 40 caracteres
    $texto1_lineas = wordwrap($texto1, 120, "\n", true);
    $texto2_lineas = wordwrap($texto2, 120, "\n", true);

    // Añadir líneas de texto
    imagettftext($imagen, 14, 0, 260, 70, $negro,  __DIR__ . '/texto.ttf', $texto1_lineas);
    imagettftext($imagen, 14, 0, 260, 110, $negro,  __DIR__ . '/texto.ttf', $texto2_lineas);


    // Generar el nombre del archivo
    $nombreArchivo = $carpetaGuardar . '/' . $nombre . '.png';

    // Guardar la imagen en la carpeta especificada
    imagepng($imagen, $nombreArchivo);

    // Liberar la memoria ocupada por la imagen
    imagedestroy($imagen);

    // Retornar la ruta del archivo guardado
    return $nombreArchivo;
}



function PDF_s($pdfPath, $ruta, $nombre)
{
    // Carpeta para almacenar las imágenes temporales
    $tempFolder = __DIR__ . '/temp_images/';
    if (!file_exists($tempFolder)) {
        mkdir($tempFolder, 0777, true);
    }

    // Comando para convertir PDF a imágenes usando pdftoppm
    $command = "pdftoppm -png $pdfPath $tempFolder/pagina";
    exec($command, $output, $returnValue);

    if ($returnValue !== 0) {
        die("Error al convertir PDF a imágenes");
    }

    // Crear un nuevo PDF con las imágenes
    $nuevoPDFPath = $ruta . '/' . $nombre . '_s.pdf';
    $nuevoPDF = new Fpdi();
    foreach (glob($tempFolder . '*.png') as $imagen) {
        $nuevoPDF->AddPage();
        $nuevoPDF->Image($imagen, 0, 0, 210, 297);
    }
    $nuevoPDF->Output('F', $nuevoPDFPath);

    // Eliminar imágenes temporales
    //array_map('unlink', glob($tempFolder . '*.png'));
    //rmdir($tempFolder);

    return $nuevoPDFPath;
}

use MailerSend\MailerSend;
use MailerSend\Helpers\Builder\Attachment;
use MailerSend\Helpers\Builder\Recipient;
use MailerSend\Helpers\Builder\EmailParams;

function enviarCorreo($emailDestino, $credenciales, $asunto, $cuerpo, $archivosAdjuntos = [])
{

    $apiKey = $credenciales['apiKey'];
    $nombreRemitente = $credenciales['nombreRemitente'];
    $emailRemitente = $credenciales['emailRemitente'];
    $attachments = [];
    try {
        $mailersend = new MailerSend(['api_key' => $apiKey]);

        $recipients = [
            new Recipient($emailDestino, $emailDestino),
        ];

        // Adjunta archivos si se proporcionan

        foreach ($archivosAdjuntos as $archivo) {
            $attachments[] = [
                new Attachment(file_get_contents($archivo), basename($archivo))
            ];
        };

        $emailParams = (new EmailParams()) // Reemplaza 'template_id' con el ID de tu plantilla
            ->setFrom($emailRemitente)
            ->setFromName($nombreRemitente)
            ->setRecipients($recipients)
            ->setSubject($asunto)
            ->setHtml($cuerpo)
            ->setAttachments($attachments);


        $mailersend->email->send($emailParams);

        // El envío fue exitoso
        return ['exito' => true, 'mensaje' => 'Correo enviado correctamente'];
    } catch (\Throwable $e) {
        // Ocurrió un error, devuelve detalles del error
        return ['exito' => false, 'mensaje' => $e->getMessage()];
    }
}



function combinarPDFs($rutasArchivos, $nombreDestino) {
    $pdf = new Fpdi();

    foreach ($rutasArchivos as $rutaArchivo) {
        $pageCount = $pdf->setSourceFile($rutaArchivo);
        for ($pageNumber = 1; $pageNumber <= $pageCount; $pageNumber++) {
            $templateId = $pdf->importPage($pageNumber);
            $pdf->addPage();
            $pdf->useTemplate($templateId);
        }
    }

    $pdf->Output($nombreDestino, 'F');

    return $nombreDestino;
}

// function envioWebhook($jsonData, $archivoRuta, $destinoURL) {
//     // Crear una instancia de cURL
//     $ch = curl_init($destinoURL);
//     //$jsonData['hola'] = 'que tal';
//     // Configurar la solicitud cURL
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_POST, true);

//     // Agregar el JSON como datos POST
//     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($jsonData));
//     //curl_setopt($ch, CURLOPT_POSTFIELDS, "[{'hola':'que tal'}]");

//     // Agregar el archivo como un archivo adjunto
//     curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: multipart/form-data'));
//     curl_setopt($ch, CURLOPT_POSTFIELDS, array(

//         'archivo' => new CURLFile($archivoRuta)
//     ));

//     // Ejecutar la solicitud
//     $response = curl_exec($ch);

//     // Verificar errores
//     if (curl_errno($ch)) {
//         return 'Error al enviar la solicitud: ' . curl_error($ch);
//     } else {
//         return 'Solicitud enviada correctamente. Respuesta del servidor: ' . $response;
//     }

//     // Cerrar la sesión cURL
//     curl_close($ch);
// }

function envioWebhook($jsonData, $archivoRuta, $destinoURL) {
    // Crear una instancia de cURL
    $ch = curl_init($destinoURL);

    // Codificar los datos JSON
    $jsonDataEncoded = json_encode($jsonData);

    // Preparar el cuerpo de la solicitud
    $postData = array(
        'jsonData' => $jsonDataEncoded,
        'archivo' => new CURLFile($archivoRuta)
    );

    // Configurar la solicitud cURL
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

    // Agregar cabecera HTTP para multipart/form-data
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: multipart/form-data'));

    // Ejecutar la solicitud
    $response = curl_exec($ch);

    // Verificar errores
    if (curl_errno($ch)) {
        return 'Error al enviar la solicitud: ' . curl_error($ch);
    } else {
        return 'Solicitud enviada correctamente. Respuesta del servidor: ' . $response;
    }

    // Cerrar la sesión cURL
    curl_close($ch);
}



function fileProv($datos) {

    $directorioDestino = 'temp/';

    // Verificar si la carpeta temp existe, si no, crearla
    if (!file_exists($directorioDestino)) {
        mkdir($directorioDestino, 0777, true);
    }

    // Obtener información sobre el archivo original
    $infoArchivo = pathinfo($datos);
    
    // Encriptar el nombre del archivo
    $nombreEncriptado = md5($infoArchivo['filename']);

    // Crear la ruta de destino con el nuevo nombre encriptado y la misma extensión
    $rutaArchivoDestino = $directorioDestino . $nombreEncriptado . '.' . $infoArchivo['extension'];

    // Copiar el archivo
    if (copy($datos, $rutaArchivoDestino)) {
        return $rutaArchivoDestino;
    } 
}


function delTemp($directorioTemp) {
    // Obtener la lista de archivos en el directorio
    $archivos = scandir($directorioTemp);

    // Iterar sobre la lista y eliminar los archivos
    foreach ($archivos as $archivo) {
        // Excluir "." y ".." que representan el directorio actual y el directorio padre
        if ($archivo !== '.' && $archivo !== '..') {
            // Construir la ruta completa del archivo
            $rutaArchivo = $directorioTemp . $archivo;

            // Eliminar el archivo
            if (is_file($rutaArchivo)) {
                unlink($rutaArchivo);
                echo 'Archivo eliminado: ' . $rutaArchivo . '<br>';
            }
        }
    }

    // Opcional: Eliminar también el directorio si está vacío
    if (count(scandir($directorioTemp)) == 2) {
        rmdir($directorioTemp);
        echo 'Directorio vacío eliminado: ' . $directorioTemp;
    }
}

function generarToken($dato1, $dato2, $key) {
    $token = encrypt($dato1 . $dato2, $key);
    return $token;
}
 
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if (isset($_REQUEST['envioMail'])) {
    echo "hola!";
    enviarMail($configMail,$_REQUEST['envioMail'], "PRUEBA CORREO", "<h1>CORREO</h1>");
    // $para      = $_REQUEST['envioMail'];
    // $titulo    = 'El título';
    // $mensaje   = 'Hola';
    // $cabeceras = 'From: info@puertasevillainmobiliaria.online/servidor/firmadoc/api' . "\r\n" .
    //     'X-Mailer: PHP/' . phpversion();

    // mail($para, $titulo, $mensaje, $cabeceras);
}

