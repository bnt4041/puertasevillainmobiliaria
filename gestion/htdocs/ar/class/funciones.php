<?php
//echo $dolibarr_main_document_root."/ar/class/library/vendor/autoload.php";
include __DIR__."/library/vendor/autoload.php";

//include_once 'BD.php';
//include $dolibarr_main_document_root."/ar/info.php";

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
    $httpheader = ['DOLAPIKEY: '.$apikey];

    switch ($method)
    {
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


// function enviarPOST($url, $datos) {
//     // Configura las opciones de contexto, incluyendo el método POST y los datos a enviar
//     $opciones = array(
//         'http' => array(
//             'method'  => 'POST',
//             'header'  => 'Content-type: application/x-www-form-urlencoded',
//             'content' => json_encode($datos),
//         ),
//     );

//     // Crea el contexto
//     $contexto = stream_context_create($opciones);

//     // Realiza la solicitud POST
//     $resultado = file_get_contents($url, false, $contexto);

//     // Verifica si la solicitud fue exitosa
//     if ($resultado === FALSE) {
//         // Manejo de errores
//         return 'Error al enviar la solicitud POST';
//     } else {
//         // Devuelve la respuesta
//         return $resultado;
//     }
// }

function enviarPOST($url, $datos) {
    $curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => $url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array('envio' =>$datos),
));

$response = curl_exec($curl);

curl_close($curl);
return $response;
}

function agregarCronSQL($cadena, $archivo) {
    // Verificar si el archivo existe
    if (!file_exists($archivo)) {
        // Si no existe, intentar crearlo
        if (!touch($archivo)) {
            // Si no se pudo crear, retornar false
            return false;
        }
    }

    // Abrir el archivo en modo de escritura (añadir al final)
    $archivoAbierto = fopen($archivo, 'a');

    // Verificar si se pudo abrir el archivo
    if ($archivoAbierto) {
        // Añadir la cadena al final del archivo seguido de un salto de línea
        fwrite($archivoAbierto, $cadena . PHP_EOL);

        // Cerrar el archivo
        fclose($archivoAbierto);

        // Retornar true para indicar que la operación fue exitosa
        return true;
    } else {
        // Retornar false si no se pudo abrir el archivo
        return false;
    }
}



function crearPDF($plantilla, $datos, $destino,$nombreFichero, $cabecera, $pie){
    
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
    $config['margin_top'] = 40;
    $config['margin_header'] = 8;
    $config['margin_bottom'] = 25;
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
    if($mipdf->Output($destino . "/" . $nombreFichero . ".pdf", \Mpdf\Output\Destination::FILE)=== false) {
        // Si hubo un error al generar el PDF, muestra un mensaje de error
        echo 'Error al generar el PDF: ' . $mpdf->getError();
    };

    //return $destino . "/" . $nombreFichero . ".pdf";
};



use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function enviarParte($email, $subject, $body, $datosAdjuntos = array()) {
    include __DIR__.'/../info.php';
    //var_dump($configMail);
    //echo "a enviar!";
    
    $mail =  new PHPMailer(true);
    //echo "aqui?";
    //var_dump($mail);
    try {   
        // Configuración del servidor SMTP
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Enable verbose debug output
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

        return 'ok';
    } catch (Exception $e) {
        return  "Error al enviar el correo. Detalles del error: {$mail->ErrorInfo}";
    }
}

function filesDir($directorio) {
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


function scanCarpetas($directorio) {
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

function generarArbol($ruta) {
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
                $nodo['icon'] ='';
                $nodo['a_attr'] ='';
                // Si es un directorio, generar el árbol para el directorio
                $nodo['children'] = generarArbol($rutaCompleta);
            }

            $arbol[] = $nodo;
        }
    }

    return $arbol;
}

function subirFiles($carpetaDestino, $archivos) {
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


function arrayNominales($array) {
    $nuevoArray = array();

    foreach ($array as $clave => $valor) {
        if (!is_numeric($clave)) {
            $nuevoArray[$clave] = $valor;
        }
    }

    return $nuevoArray;
}

if(isset($_REQUEST['mailto'])){
    //echo "hola!";
    //print_r($configMail);
    $envio =  enviarParte($_REQUEST['mailto'],"info@carrerovera.es","PRUEBA","<h1>AL RESCATE</h1>","");
    echo $envio;
}


