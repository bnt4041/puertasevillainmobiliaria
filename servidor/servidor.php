<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


//COMPOSER

use Sabberworm\CSS\Value\Value;

require 'vendor/autoload.php';

//require_once 'convertapi/lib/ConvertApi/autoload.php';


// SESSION Y CLASES

session_start();
include_once "BD.php";
include_once "login.php";
include_once "usuario.php";
include_once "viviendaClass.php";
include_once "contratoClass.php";
include_once "docClass.php";
include_once "contInquilinoClass.php";
include_once "BDMensajeria.php";
include_once "whatsapp.php";
include_once "mergePDF/mergePDF.php";
include_once 'firmafy/firmafy.php';
include_once 'numeroaletras.php';

//OBJETOS
$docObjeto = new documento();
$base = new BD();

$hoy= date('Y-m-d');;
//Funcion llamar a la key
function callAPI($method, $apikey, $url, $data = false)
{
    $curl = curl_init();
    // $httpheader = ['DOLAPIKEY: ' . $apikey];

    switch ($method) {
        case "POST":
            curl_setopt($curl, CURLOPT_POST, 1);
            //$httpheader[] = "Content-Type:application/json";
            $httpheader[] = 'Cookie: PHPSESSID=g87mcacna90d02p801cl8dg85q';


            if ($data)
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

            break;

        case "PUT":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'PUT');
            $httpheader[] = "Content-Type:application/json";

            if ($data)
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

            break;
        case "DELETE":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");
            break;
        default:
            if ($data)
                $url = sprintf("%s?%s", $url, http_build_query($data));
    }

    // Optional Authentication:
    //    curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    //    curl_setopt($curl, CURLOPT_USERPWD, "username:password");

    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $httpheader);

    $result = curl_exec($curl);

    curl_close($curl);

    return $result;
}

// FUNCIONES GLOBALES
// function envioFirma($firmantes, $pdf)
// {
//     //$firmantes = Array con ['nombre','nif','cargo','email','telefono'] por firmantes
//     //link de pdf

//     //SOLICITUD TOKEN
//     $datos['action'] = "login";
//     $datos['usuario'] = 'infomorrinarealestate@gmail.com';
//     $datos['password'] = 'Morrina-2023';
//     $idShow = "a6fe84ae7f9012454476ad79bcae14cd";
//     $datosjson = json_encode($datos);

//     // Este es el orden que tienes que seguir para llamar a la api --> $method, $apikey, $url, $data 
//     //$respuesta =  callAPI('POST',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datos);
//     $curl = curl_init();

//     curl_setopt_array(
//         $curl,
//         array(
//             CURLOPT_URL => 'https://app.firmafy.com/ApplicationProgrammingInterface.php',
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_ENCODING => '',
//             CURLOPT_MAXREDIRS => 10,
//             CURLOPT_TIMEOUT => 0,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//             CURLOPT_CUSTOMREQUEST => 'POST',
//             CURLOPT_POSTFIELDS => array('action' => 'login', 'usuario' => 'infomorrinarealestate@gmail.com', 'password' => 'Morrina-2023'),
//             CURLOPT_HTTPHEADER => array(
//                 'Cookie: PHPSESSID=g87mcacna90d02p801cl8dg85q'
//             ),
//         )
//     );

//     $response = curl_exec($curl);

//     curl_close($curl);

//     $respArray = json_decode($response, true);
//     //var_dump($respuesta);
//     $token = $respArray['data'];
//     //echo $token;
//     unset($datos);
//     //SOLICITUD FIRMA
//     $datos['action'] = "request";
//     $datos['token'] = $token;
//     $datos['id_show'] = $idShow;

//     $firmCont = 0;
//     foreach ($firmantes as $firm) {

//         $firm = get_object_vars($firm);
//         $datos['signer'][$firmCont]['nombre'] = $firm['nombre'];
//         $datos['signer'][$firmCont]['nif'] = $firm['nif'];
//         // $datos['signer'][$firmCont]['nif'] = "77937349D";
//         $datos['signer'][$firmCont]['cargo'] = $firm['cargo'];
//         $datos['signer'][$firmCont]['email'] = $firm['email'];
//         $datos['signer'][$firmCont]['telefono'] = $firm['telefono'];
//         $datos['signer'][$firmCont]['type_notifications'] = 'email,sms';
//         $firmCont++;
//     }
//     //echo json_encode($datos['signer']);

//     //$pdf = file_get_contents('https://puertasevillainmobiliaria.online/files/' . $pdf . '.pdf');
//     //$data = base64_encode($pdf);
//     //echo $data;
//     $datos['pdf_base64'] = $data;
//     //$datosjson = json_encode($datos);
//     //echo $data;
//     //echo callAPI('POST', "https://app.firmafy.com/ApplicationProgrammingInterface.php", $datosjson);
//     echo 'https://puertasevillainmobiliaria.online/files/' . $pdf . '.pdf';
//     $curl = curl_init();

//     curl_setopt_array(
//         $curl,
//         array(
//             CURLOPT_URL => 'https://app.firmafy.com/ApplicationProgrammingInterface.php',
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_ENCODING => '',
//             CURLOPT_MAXREDIRS => 10,
//             CURLOPT_TIMEOUT => 0,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//             CURLOPT_CUSTOMREQUEST => 'POST',
//             CURLOPT_POSTFIELDS => array('action' => 'request', 'token' => $token, 'id_show' => $idShow, 'signer' => json_encode($datos['signer']), 'pdf_url' => 'https://puertasevillainmobiliaria.online/files/' . $pdf . '.pdf', 'pdf_name' => $pdf . ".pdf"),
//             CURLOPT_HTTPHEADER => array(
//                 'Cookie: PHPSESSID=g87mcacna90d02p801cl8dg85q'
//             ),
//         )
//     );

//     $response = curl_exec($curl);

//     curl_close($curl);

//     echo $response;
// }

function envioFirma($firmantes, $pdf, $idFirma)
{
    $firmCont = 0;
    foreach ($firmantes as $firm) {
        $firm = get_object_vars($firm);
        $datos['signer'][$firmCont]['nombre'] = $firm['nombre'];
        $datos['signer'][$firmCont]['apellidos'] = $firm['apellidos'];
        $datos['signer'][$firmCont]['nif'] = $firm['nif'];
        $datos['signer'][$firmCont]['cargo'] = $firm['cargo'];
        $datos['signer'][$firmCont]['email'] = $firm['email'];
        $datos['signer'][$firmCont]['telefono'] = $firm['telefono'];
        $firmCont++;
    }

    $curl = curl_init();

    $rutaPDF = '../files/'.$pdf.'.pdf';
    $webhook = 'https://puertasevillainmobiliaria.online/servidor/firmafy/webhook.php?file='.base64_encode($rutaPDF);
    $webhookParcial = 'https://puertasevillainmobiliaria.online/servidor/firmafy/webhookParcial.php?file='.base64_encode($rutaPDF);

    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => 'https://puertasevillainmobiliaria.online/servidor/firmadoc/api/index.php',
            //CURLOPT_URL => 'https://firmardoc.digital/api/index.php',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'action' => 'firmar',
                'files' => new CURLFILE($rutaPDF),
                'doc' => basename($rutaPDF),
                'token' => 'XTEyUP0Is4rOO74CkGjXmFFYQXZxK1BHeWZVY2l1VEN1SGVuWEE9PQ',
                'firmantes' => json_encode($datos['signer']),
                'webhook' => $webhook,
                'webhook_parcial' => $webhookParcial
            ),
        )
    );

    $response = curl_exec($curl);
    var_dump($response);
    
    if (curl_errno($curl)) {
        echo 'Error cURL: ' . curl_error($curl);
        curl_close($curl);
        return;
    }
    
    $response = get_object_vars(json_decode($response));
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo "Error en la decodificación de JSON: " . json_last_error_msg();
        curl_close($curl);
        return;
    }

    if (isset($response['error'])) {
        echo "Error en la respuesta: " . $response['error'];
        curl_close($curl);
        return;
    }

    $base = new BD();
    $base->modificaID('firma', $idFirma, 'firmaId', $response['firma']);

    curl_close($curl);
}

function email($emailDestino, $asunto, $rutaDocumento, $cuerpo)
{
    //Recipiente
    $to = $emailDestino;

    //remitente del correo
    $from = 'info@morrinarealestate.com';
    $fromName = 'Morriña Real Estate';

    //Asunto del email
    $subject = $asunto;

    //Ruta del archivo adjunto
    $file = $rutaDocumento;

    //Contenido del Email
    $htmlContent = $cuerpo;

    //Encabezado para información del remitente
    $headers = "De: $fromName" . " <" . $from . ">";

    //Limite Email
    $semi_rand = md5(time());
    $mime_boundary = "==Multipart_Boundary_x{$semi_rand}x";

    //Encabezados para archivo adjunto 
    $headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\"";

    //límite multiparte
    $message = "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"UTF-8\"\n" .
        "Content-Transfer-Encoding: 7bit\n\n" . $htmlContent . "\n\n";

    //preparación de archivo
    if (!empty($file) > 0) {
        if (is_file($file)) {
            $message .= "--{$mime_boundary}\n";
            $fp = @fopen($file, "rb");
            $data = @fread($fp, filesize($file));

            @fclose($fp);
            $data = chunk_split(base64_encode($data));
            $message .= "Content-Type: application/octet-stream; name=\"" . basename($file) . "\"\n" .
                "Content-Description: " . basename($files[$i]) . "\n" .
                "Content-Disposition: attachment;\n" . " filename=\"" . basename($file) . "\"; size=" . filesize($file) . ";\n" .
                "Content-Transfer-Encoding: base64\n\n" . $data . "\n\n";
        }
    }
    $message .= "--{$mime_boundary}--";
    $returnpath = "-f" . $from;

    //Enviar EMail
    $mail = @mail($to, $subject, $message, $headers, $returnpath);
}

function generaDatosInforme($idInforme)
{
    $base = new BD();
    // INGRESAR DATOS
    $informe = $base->registroID('informe', $idInforme);
    $datos['id'] = $informe['id'];
    $datos['finicio'] = date("d-m-Y", strtotime($informe['finicio']));
    $datos['ffin'] = date("d-m-Y", strtotime($informe['ffin']));
    $datos['referencia'] = $informe['id'];
    $datos['vivienda'] = $base->consultaID("vivienda", $informe['vivienda_id'], "direccion");
    $datos['propietario_id'] = $informe['propietario_id'];
    $datos['observaciones'] = $informe['observaciones'];
    $datos['fecha'] = date("d-m-Y");
    // vemos las distintas opciones
    // INFORMES DE VIVIENDAS E INFORMES DE PROPIETARIOS
    if (is_null($datos['vivienda'])) {
        //TITULO
        $datos['titulo'] = $base->consultaID("tercero", $informe['propietario_id'], "nombre") . " " . $base->consultaID("tercero", $informe['propietario_id'], "apellido1") . " " . $base->consultaID("tercero", $informe['propietario_id'], "apellido2");
        // MANTENIMIENTO PROPIETARIO
        if ($informe['mantenimiento'] == 1) {
            $datos['mantenimiento'] = file_get_contents("plantilla/informe/mantenimientoPropietario.html");
            $datosMantenimiento = $base->query("SELECT fecha,vivienda.direccion,concepto,descripcion,observaciones,mantenimiento.estado FROM mantenimiento LEFT JOIN vivienda ON mantenimiento.idVivienda = vivienda.id WHERE vivienda.propietario_id =" . $informe['propietario_id'] . " and fecha >= '" . $informe['finicio'] . "' and fecha <= '" . $informe['ffin'] . "'");
            foreach ($datosMantenimiento as $fila) {
                $mantenimientoLineas .= "<tr>";
                $cont = 0;
                foreach ($fila as $columna) {
                    if ($cont % 2 == 0) {
                        //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                        switch ($cont) {
                            case 0:
                                $fecha = strtotime($columna);
                                $mantenimientoLineas .= "<td style='vertical-align:top; font-size: 10px'>" . date("d-m-Y", $fecha) . "</td>";
                                break;
                            case 10:
                                if ($columna == '1') {
                                    $mantenimientoLineas .= "<td style='color:green; text-align:center; vertical-align:top; font-size: 10px'>Terminado</td>";
                                } else {
                                    $mantenimientoLineas .= "<td style='color:red; text-align:center; vertical-align:top; font-size: 10px'>Tramitándose</td>";
                                }
                                break;
                            default:
                                $mantenimientoLineas .= "<td style='vertical-align:top; font-size: 10px'>" . $columna . "</td>";
                                break;
                        }
                    }
                    $cont++;
                }
                $mantenimientoLineas .= "</tr>";
            }

            $datos['mantenimiento'] = str_replace('${{mantenimientoLineas}}', $mantenimientoLineas, $datos['mantenimiento']);
        } else {
            $datos['mantenimiento'] = "";
        }
        $datos['mantenimiento'] = "";

        // FACTURAS MORRIÑA

        if ($informe['factura'] == 1) {
            $datos['factura'] = file_get_contents("plantilla/informe/facturaPropietario.html");
            $datosFactura = $base->query("SELECT fecha,vivienda.direccion,referencia,descripcion,importe,iva FROM facturaProp LEFT JOIN vivienda ON facturaProp.vivienda_id = vivienda.id WHERE facturaProp.propietario_id ='" . $informe['propietario_id'] . "' AND facturaProp.fecha >= '" . $informe['finicio'] . "' and facturaProp.fecha <= '" . $informe['ffin'] . "'");
            $totalFacturas = 0;
            foreach ($datosFactura as $fila) {
                $facturaLineas .= "<tr>";
                $cont = 0;
                $totalLinea = 0;
                foreach ($fila as $columna) {
                    if ($cont % 2 == 0) {
                        //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                        switch ($cont) {
                            case 0:
                                $fecha = strtotime($columna);
                                $facturaLineas .= "<td style='vertical-align:top; font-size: 10px'>" . date("d-m-Y", $fecha) . "</td>";
                                break;
                            case 8: // IMPORTE
                                $totalLinea = $columna;
                                break;
                            case 10: // IVA
                                if ($columna != 0) {
                                    $totalLinea = floatval($totalLinea * (100 + $columna) / 100);
                                }
                                break;
                            default:
                                $facturaLineas .= "<td style='vertical-align:top; font-size: 10px'>" . $columna . "</td>";
                                break;
                        }
                    }

                    $cont++;
                }
                $totalFacturas = $totalFacturas + $totalLinea;
                $facturaLineas .= "<td style='text-align: right; vertical-align:top; font-size: 10px'>" . $totalLinea . " €</td>";
                $facturaLineas .= "</tr>";
            }
            // TOTAL  
            $facturaLineas .= "<tr style='border-style:solid;text-align:center; border-color:darkgrey;color:white; background:darkgrey'>"
                . "<td></td><td></td><td></td><td></td><td style='text-align: right;'><b>" . $totalFacturas . " €</b></td>"
                . "</tr>";

            $datos['factura'] = str_replace('${{facturaLineas}}', $facturaLineas, $datos['factura']);
        } else {
            $datos['factura'] = "";
        }


        // CONTABILIDAD CON CAJA PROPIETARIO

        if ($informe['caja'] == 1) {
            $informe['contabilidad'] = 0;
            $datos['caja'] = file_get_contents("plantilla/informe/cajaPropietario.html");
            $datosCaja = $base->query("SELECT categoria, fecha,vivienda.direccion,nombre,descripcion,tipo,importe,cantidadPagada,contabilidad.estado FROM contabilidad LEFT JOIN vivienda ON contabilidad.idVivienda = vivienda.id WHERE contabilidad.idPropietario ='" . $informe['propietario_id'] . "' AND fecha >= '" . $informe['finicio'] . "' and fecha <= '" . $informe['ffin'] . "'");
            foreach ($datosCaja as $fila) {
                $cajaLineas .= "<tr>";
                $cont = 0;
                $tipo = 0;
                $importe = 0;
                foreach ($fila as $columna) {
                    if ($cont % 2 == 0) {
                        //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                        switch ($cont) {

                            case 2:
                                $fecha = strtotime($columna);
                                $cajaLineas .= "<td style='vertical-align:top; font-size: 12px'>" . date("d-m-Y", $fecha) . "</td>";
                                break;
                            case 10: // IMPORTE
                                $tipo = intval($columna);
                                break;
                            case 12: // GASTOS/INGRESOS
                                if ($tipo == 1) {
                                    $cajaLineas .= "<td></td>" . "<td style='text-align: right; vertical-align:top; font-size: 12px'>" . floatval($columna) . " €</td>";
                                    $totalIngreso = floatval($columna) + $totalIngreso;
                                } else {
                                    $cajaLineas .= "<td style='text-align: right; vertical-align:top; font-size: 12px'>" . floatval($columna) . " €</td>" . "<td></td>";
                                    $totalGastos = floatval($columna) + $totalGastos;
                                }
                                $importe = floatval($columna);
                                break;
                            case 14:
                                $cajaLineas .= "<td style='text-align: right; vertical-align:top; font-size: 12px'>" . floatval($columna) . " €</td>";
                                $ingreso = floatval($columna);
                                break;
                            case 16:
                                if ($importe == $ingreso) {
                                    $cajaLineas .= "<td style='vertical-align:top; font-size: 12px; text-align: center'>Pagado</td>";
                                } else if ($importe > $ingreso) {
                                    $cajaLineas .= "<td style='color:red;vertical-align:top; font-size: 12px; text-align: center'>Pendiente</td>";
                                } else {
                                    $cajaLineas .= "<td style='color:red;vertical-align:top; font-size: 12px; text-align: center'></td>";
                                }
                                break;

                            default:
                                $cajaLineas .= "<td style='vertical-align:top; font-size: 12px'>" . $columna . "</td>";
                                break;
                        }
                    }

                    $cont++;
                }

                $cajaLineas .= "</tr>";
            }
            // TOTAL CONTA CON CAJA/PROPIETARIO 
            $cajaLineas .= "<tr style='border:solid 1px;text-align:center; border-color:#A9DFBF;color:white; background:#A9DFBF'>"
                . "<td></td><td></td><td></td><td></td><td></td><td style='text-align: right;'><b>" . $totalGastos . " €</b></td><td style='text-align: right;'><b>" . $totalIngreso . " €</b></td>"
                . "<td></td><td></td></tr>";

            $datos['caja'] = str_replace('${{cajaLineas}}', $cajaLineas, $datos['caja']);
            $datos['caja'] = str_replace('${{rentabilidad}}', $totalIngreso - $totalGastos . " €", $datos['caja']);
        } else {
            $datos['caja'] = "";
        }

        // CONTABILIDAD SIN CAJA / PROPIETARIO

        if ($informe['contabilidad'] == 1) {
            $datos['contabilidad'] = file_get_contents("plantilla/informe/contabilidadPropietario.html");
            $datosCaja = $base->query("SELECT categoria, fecha,vivienda.direccion,nombre,descripcion,tipo,importe FROM contabilidad LEFT JOIN vivienda ON contabilidad.idVivienda = vivienda.id WHERE contabilidad.idPropietario ='" . $informe['propietario_id'] . "' AND fecha >= '" . $informe['finicio'] . "' and fecha <= '" . $informe['ffin'] . "'");
            foreach ($datosCaja as $fila) {
                $cajaLineas .= "<tr>";
                $cont = 0;
                $tipo = 0;
                $importe = 0;
                foreach ($fila as $columna) {

                    if ($cont % 2 == 0) {
                        //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                        switch ($cont) {
                            case 2:
                                $fecha = strtotime($columna);
                                $cajaLineas .= "<td style='vertical-align:top; font-size: 12px'>" . date("d-m-Y", $fecha) . "</td>";
                                break;
                            case 10: // IMPORTE
                                $tipo = intval($columna);
                                break;
                            case 12: // GASTOS/INGRESOS
                                if ($tipo == 1) {
                                    $cajaLineas .= "<td></td>" . "<td style='text-align: right; vertical-align:top; font-size: 12px'>" . floatval($columna) . " €</td>";
                                    $totalIngreso = floatval($columna) + $totalIngreso;
                                } else {
                                    $cajaLineas .= "<td style='text-align: right; vertical-align:top; font-size: 12px'>" . floatval($columna) . " €</td>" . "<td></td>";
                                    $totalGastos = floatval($columna) + $totalGastos;
                                }
                                break;

                            default:
                                $cajaLineas .= "<td style='vertical-align:top; font-size: 12px'>" . $columna . "</td>";
                                break;
                        }
                    }

                    $cont++;
                }

                $cajaLineas .= "</tr>";
            }
            // TOTAL  CONTA PROPIETARIO
            $cajaLineas .= "<tr style='border:solid 1px;text-align:center; border-color:#A9DFBF;color:white; background:#A9DFBF'>"
                . "<td></td><td></td><td></td><td></td><td></td><td style='text-align: right;'><b>" . $totalGastos . " €</b></td><td style='text-align: right;'><b>" . $totalIngreso . " €</b></td>"
                . "</tr>";

            $datos['contabilidad'] = str_replace('${{contabilidadLineas}}', $cajaLineas, $datos['contabilidad']);
            $datos['contabilidad'] = str_replace('${{rentabilidad}}', $totalIngreso - $totalGastos . " €", $datos['contabilidad']);
        } else {
            $datos['contabilidad'] = "";
        }
    } else {
        // INFORME DE VIVIENDAS
        //TITULO
        $datos['titulo'] = $datos['vivienda'];
        // MANTENIMIENTO
        if ($informe['mantenimiento'] == 1) {
            $datos['mantenimiento'] = file_get_contents("plantilla/informe/mantenimiento.html");
            $datosMantenimiento = $base->selectMYSQL("fecha,concepto,descripcion,observaciones,estado", "mantenimiento", "idVivienda = '" . $informe['vivienda_id'] . "' AND fecha >= '" . $informe['finicio'] . "' and fecha <= '" . $informe['ffin'] . "'");
            foreach ($datosMantenimiento as $fila) {
                $mantenimientoLineas .= "<tr>";
                $cont = 0;
                foreach ($fila as $columna) {
                    if ($cont % 2 == 0) {
                        //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                        switch ($cont) {
                            case 0:
                                $fecha = strtotime($columna);
                                $mantenimientoLineas .= "<td>" . date("d-m-Y", $fecha) . "</td>";
                                break;
                            case 8:
                                if ($columna == '1') {
                                    $mantenimientoLineas .= "<tdstyle='color:green; text-align:center;'>Terminado</td>";
                                } else {
                                    $mantenimientoLineas .= "<td style='color:red; text-align:center;'>Tramitándose</td>";
                                }
                                break;
                            default:
                                $mantenimientoLineas .= "<td>" . $columna . "</td>";
                                break;
                        }
                    }
                    $cont++;
                }
                $mantenimientoLineas .= "</tr>";
            }

            $datos['mantenimiento'] = str_replace('${{mantenimientoLineas}}', $mantenimientoLineas, $datos['mantenimiento']);
        } else {
            $datos['mantenimiento'] = "";
        }

        // FACTURAS MORRIÑA

        if ($informe['factura'] == 1) {
            $datos['factura'] = "";
            $datosFactura = $base->selectMYSQL("fecha,referencia,descripcion,importe,iva", "facturaProp", "vivienda_id = '" . $informe['vivienda_id'] . "' AND fecha >= '" . $informe['finicio'] . "' and fecha <= '" . $informe['ffin'] . "'");
            $totalFacturas = 0;
            foreach ($datosFactura as $fila) {
                $facturaLineas .= "<tr>";
                $cont = 0;
                $totalLinea = 0;
                foreach ($fila as $columna) {
                    if ($cont % 2 == 0) {
                        //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                        switch ($cont) {
                            case 0:
                                $fecha = strtotime($columna);
                                $facturaLineas .= "<td>" . date("d-m-Y", $fecha) . "</td>";
                                break;
                            case 6: // IMPORTE
                                $totalLinea = $columna;
                                break;
                            case 8: // IVA
                                if ($columna != 0) {
                                    $totalLinea = floatval($totalLinea * (100 + $columna) / 100);
                                }
                                break;
                            default:
                                $facturaLineas .= "<td>" . $columna . "</td>";
                                break;
                        }
                    }

                    $cont++;
                }
                $totalFacturas = $totalFacturas + $totalLinea;
                $facturaLineas .= "<td style='text-align: right;'>" . $totalLinea . " €</td>";
                $facturaLineas .= "</tr>";
            }
            // TOTAL  
            $facturaLineas .= "<tr style='border-style:solid;text-align:center; border-color:darkgrey;color:white; background:darkgrey'>"
                . "<td></td><td></td><td></td><td style='text-align: right;'><b>" . $totalFacturas . " €</b></td>"
                . "</tr>";

            $datos['factura'] = str_replace('${{facturaLineas}}', $facturaLineas, $datos['factura']);
        } else {
            $datos['factura'] = "";
        }


        // CONTABILIDAD CON CAJA

        if ($informe['caja'] == 1) {
            $informe['contabilidad'] = 0;
            $datos['caja'] = file_get_contents("plantilla/informe/caja.html");
            $datosCaja = $base->selectMYSQL("categoria,fecha,nombre,descripcion,tipo,importe,cantidadPagada,estado", "contabilidad", "idVivienda = '" . $informe['vivienda_id'] . "' AND fecha >= '" . $informe['finicio'] . "' and fecha <= '" . $informe['ffin'] . "'");
            foreach ($datosCaja as $fila) {
                $cajaLineas .= "<tr>";
                $cont = 0;
                $tipo = 0;
                $importe = 0;
                foreach ($fila as $columna) {

                    if ($cont % 2 == 0) {
                        //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                        switch ($cont) {
                            case 2:
                                $fecha = strtotime($columna);
                                $cajaLineas .= "<td>" . date("d-m-Y", $fecha) . "</td>";
                                break;
                            case 8: // IMPORTE
                                $tipo = intval($columna);
                                break;
                            case 10: // GASTOS/INGRESOS
                                if ($tipo == 1) {
                                    $cajaLineas .= "<td></td>" . "<td style='text-align: right;'>" . floatval($columna) . " €</td>";
                                    $totalIngreso = floatval($columna) + $totalIngreso;
                                } else {
                                    $cajaLineas .= "<td style='text-align: right;'>" . floatval($columna) . " €</td>" . "<td></td>";
                                    $totalGastos = floatval($columna) + $totalGastos;
                                }
                                break;
                            case 12:
                                $cajaLineas .= "<td style='text-align: right;'>" . floatval($columna) . " €</td>";
                                break;
                            case 14:
                                if ($columna == "1") {
                                    $cajaLineas .= "<td>Pagado</td>";
                                } else {
                                    $cajaLineas .= "<td style='color:red;'>Pendiente</td>";
                                }
                                break;

                            default:
                                $cajaLineas .= "<td>" . $columna . "</td>";
                                break;
                        }
                    }

                    $cont++;
                }

                $cajaLineas .= "</tr>";
            }
            // TOTAL  
            $cajaLineas .= "<tr style='border:solid 1px;text-align:center; border-color:#A9DFBF;color:white; background:#A9DFBF'>"
                . "<td></td><td></td><td></td><td></td><td style='text-align: right;'><b>" . $totalGastos . " €</b></td><td style='text-align: right;'><b>" . $totalIngreso . " €</b></td>"
                . "<td></td><td></td></tr>";

            $datos['caja'] = str_replace('${{cajaLineas}}', $cajaLineas, $datos['caja']);
            $datos['caja'] = str_replace('${{rentabilidad}}', $totalIngreso - $totalGastos . " €", $datos['caja']);
        } else {
            $datos['caja'] = "";
        }

        // CONTABILIDAD SIN CAJA

        if ($informe['contabilidad'] == 1) {
            $datos['contabilidad'] = file_get_contents("plantilla/informe/contabilidad.html");
            $datosCaja = $base->selectMYSQL("categoria,fecha,nombre,descripcion,tipo,importe", "contabilidad", "idVivienda = '" . $informe['vivienda_id'] . "' AND fecha >= '" . $informe['finicio'] . "' and fecha <= '" . $informe['ffin'] . "'");
            foreach ($datosCaja as $fila) {
                $cajaLineas .= "<tr>";
                $cont = 0;
                $tipo = 0;
                $importe = 0;
                foreach ($fila as $columna) {

                    if ($cont % 2 == 0) {
                        //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                        switch ($cont) {
                            case 2:
                                $fecha = strtotime($columna);
                                $cajaLineas .= "<td>" . date("d-m-Y", $fecha) . "</td>";
                                break;
                            case 8: // IMPORTE
                                $tipo = intval($columna);
                                break;
                            case 10: // GASTOS/INGRESOS
                                if ($tipo == 1) {
                                    $cajaLineas .= "<td></td>" . "<td style='text-align: right;'>" . floatval($columna) . " €</td>";
                                    $totalIngreso = floatval($columna) + $totalIngreso;
                                } else {
                                    $cajaLineas .= "<td style='text-align: right;'>" . floatval($columna) . " €</td>" . "<td></td>";
                                    $totalGastos = floatval($columna) + $totalGastos;
                                }
                                break;

                            default:
                                $cajaLineas .= "<td>" . $columna . "</td>";
                                break;
                        }
                    }

                    $cont++;
                }

                $cajaLineas .= "</tr>";
            }
            // TOTAL  
            $cajaLineas .= "<tr style='border:solid 1px;text-align:center; border-color:#A9DFBF;color:white; background:#A9DFBF'>"
                . "<td></td><td></td><td></td><td></td><td style='text-align: right;'><b>" . $totalGastos . " €</b></td><td style='text-align: right;'><b>" . $totalIngreso . " €</b></td>"
                . "</tr>";

            $datos['contabilidad'] = str_replace('${{contabilidadLineas}}', $cajaLineas, $datos['contabilidad']);
            $datos['contabilidad'] = str_replace('${{rentabilidad}}', $totalIngreso - $totalGastos . " €", $datos['contabilidad']);
        } else {
            $datos['contabilidad'] = "";
        }
    };
    return $datos;
};


function crearPDF($plantilla, $datos, $destino)
{
    //echo "Crear PDF Datos ----->";
    //var_dump($datos);
    //    ob_start();
    //    require_once $plantilla;
    //    $html=ob_get_clean();
    //    
    //Pasamos esa vista a PDF
    //echo $html = $plantilla;
    //Le indicamos el tipo de hoja y la codificación de caracteres
    $html = file_get_contents($plantilla);
    //echo "HTML: ". $html;
    //datos en html
    $salida = $html;
    foreach ($datos as $fila => $contenido) {
        $salida = str_replace('${' . $fila . '}', $contenido, $salida);
    }
    $mipdf = new \Mpdf\Mpdf();
    //    $estilo = file_get_contents('plantilla/css.css');
    //    //Escribimos el contenido en el PDF
    $mipdf->WriteHTML($salida);
    $mipdf->allow_charset_conversion = true;
    //    $mipdf->WriteHTML($html,\Mpdf\HTMLParserMode::HTML_BODY);
    //    Generamos el PDF
    $mipdf->Output($destino . "/" . $datos['referencia'] . ".pdf", \Mpdf\Output\Destination::FILE);
};

function enviaPDF($plantilla, $datos, $destino, $emailDestino, $asunto, $cuerpo)
{
    //    ob_start();
    //    require_once $plantilla;
    //    $html=ob_get_clean();
    //    
    //Pasamos esa vista a PDF

    //Le indicamos el tipo de hoja y la codificación de caracteres
    $html = file_get_contents($plantilla);

    //datos en html
    $salida = $html;
    foreach ($datos as $fila => $contenido) {
        $salida = str_replace('${' . $fila . '}', $contenido, $salida);
    }
    $mipdf = new \Mpdf\Mpdf();
    //    $estilo = file_get_contents('plantilla/css.css');
    //    //Escribimos el contenido en el PDF
    $mipdf->WriteHTML($salida);
    $mipdf->allow_charset_conversion = true;
    //    $mipdf->WriteHTML($html,\Mpdf\HTMLParserMode::HTML_BODY);
    //    Generamos el PDF
    $mipdf->Output($destino . "/" . $datos['referencia'] . ".pdf", \Mpdf\Output\Destination::FILE);
    $fila = $destino . "/" . $datos['referencia'] . ".pdf";
    email($emailDestino, $asunto, $fila, $cuerpo);
};



function fechaEUR($fecha)
{
    $fechaArray = explode("-", $fecha);
    return $fechaArray[2] . "/" . $fechaArray[1] . "/" . $fechaArray[0];
};



// Consulta Campo por id en cualquier Tabla

if (isset($_POST['registroID'])) {
    $base = new BD();
    $respuesta = $base->registroID($_POST['tabla'], $_POST['id']);
    echo json_encode($respuesta);
}

// Consulta registtro por id en cualquier Tabla

if (isset($_POST['consultaID'])) {
    $base = new BD();
    $respuesta = $base->consultaID($_POST['tabla'], $_POST['id'], $_POST['campo']);
    echo $respuesta;
}

if (isset($_POST['registro'])) {
    $base = new BD();
    $strDatos = str_replace('\"', '', $_POST['datos']);
    $stringDatos = explode(',', $strDatos);
    $strKeys = str_replace('\"', '', $_POST['keys']);
    $stringKeys = explode(",", $strKeys);
    $numDatos = count($stringDatos);
    $respuesta = $base->nuevoRegistro($_POST['tabla'], $stringKeys, $stringDatos);
    echo $respuesta;
}

// Modifica registtro por id en cualquier Tabla

if (isset($_POST['modificaID'])) {
    $base = new BD();
    $respuesta = $base->modificaID($_POST['tabla'], $_POST['id'], $_POST['campo'], $_POST['valor']);
    echo $respuesta;
}

// Consulta MySQl Generica (NO ABUSAR - LENTA RESPUESTAS)

if (isset($_POST['selectMYSQL'])) {
    $base = new BD();
    $respuesta = $base->selectMYSQL($_POST['select'], $_POST['tabla'], $_POST['where']);
    if ($_POST['esArray']) {
        echo json_encode($respuesta);
    } else {
        echo $respuesta[0][0];
    }
}

// Consulta MySQl Generica (NO ABUSAR - LENTA RESPUESTAS)

if (isset($_POST['queryString'])) {
    $base = new BD();
    $respuesta = $base->query($_POST['queryString']);
    if ($_POST['esArray']) {
        echo json_encode($respuesta);
    } else {
        echo $respuesta[0][0];
    }
}


// Borrar registro de cualquier tabla por ID 

if (isset($_POST['borrarID'])) {
    $base = new BD();
    $respuesta = $base->borrarID($_POST['tabla'], $_POST['id']);
    echo $respuesta;
}

if (isset($_POST['borrarDocumento'])) {
    //localizamos el nombre del documento
    //buscamos el id y su extension
    $base = new BD();
    $documento = $base->registroID("documento", $_POST['id']);
    $fichero = $documento['id'] . "." . $documento['extension'];
    var_dump($fichero);
    unlink("../files/" . $fichero);
    echo "ok";
}


//METODOS POST

//Acceso Login
if (isset($_REQUEST['accesoLogin'])) {

    $Logueado = new login();

    $usuFront = $_REQUEST['usuarioEmail'];
    $passFront = $_REQUEST['password'];
    $hash = $Logueado->acceder($usuFront, $passFront);
    //echo "hola2";
    $base = new BD();
    $tercero = $base->consultaID("usuario", $Logueado->usuario($usuFront)['id'], "tercero_id");
    $activo = $base->consultaID("tercero", $tercero, "activo");
    //echo $tercero;
    if ($hash == true && $activo == true) {
        $_SESSION['usuario'] = $Logueado->usuario($usuFront); //id usuario
        echo "ok";
    } else {
        echo "ko";
    }
}


//Deslogue

if (isset($_POST['deslogue'])) {
    session_destroy();
    echo "ok";
}

//Ver Credencial

if (isset($_POST['verRol'])) {
    $Logueado = new login();
    $rol = $Logueado->rol($_SESSION['usuario']['rol_id']);
    echo $rol;
}

if (isset($_POST['verIdUsuario'])) {
    $Logueado = $_SESSION['usuario']['tercero_id'];
    echo $Logueado;
}

// Ver Nombre

if (isset($_POST['verNombre'])) {
    $Logueado = new login();
    $nombre = $Logueado->tercero($_SESSION['usuario']['email']);
    echo $nombre['nombre'];
}

if (isset($_POST['refVivienda'])) {
    $base = new BD();
    $ref = $base->query("select max(ref) from vivienda");
    echo intval($ref[0][0]) + 1;
}

//Existe Email

if (isset($_POST['existeEmail'])) {
    $Logueado = new login();
    $email = $_POST['email'];
    $existeEmail = $Logueado->existeenTercero($email, "email");
    if ($existeEmail == 0) {
        echo "ok";
    } else {
        echo "ko";
    }
}

// Existe NIF

if (isset($_POST['existeNif'])) {
    $Logueado = new login();
    $nif = $_POST['nif'];
    $existenif = $Logueado->existeenTercero($nif, "nif");
    if ($existenif == 0) {
        echo "ok";
    } else {
        echo "ko";
    }
}

//Existe Telefono

if (isset($_POST['existeTelefono'])) {
    $Logueado = new login();
    $telefono = $_POST['telefono'];
    $existetelefono = $Logueado->existeenTercero($telefono, "telefono");
    if ($existetelefono == 0) {
        echo "ok";
    } else {
        echo "ko";
    }
}

//Ingresa Usuario

if (isset($_POST['ingresaUsuario'])) {
    //datos
    $nombre = $_POST['nombre'];
    $apellido1 = $_POST['apellido1'];
    $apellido2 = $_POST['apellido2'];
    $iban = $_POST['iban'];
    $iban2 = $_POST['iban2'];
    $direccion = $_POST['direccion'];
    $formaPago = $_POST['formaPago'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $nif = $_POST['nif'];
    $NombreRolTercero = $_POST['tipo'];
    $usuarioCreador = $_SESSION['usuario']['id'];
    $localidad = $_POST['localidad'];
    $entidad = $_POST['entidad'];
    $nacionalidad = $_POST['nacionalidad'];
    //Inyección

    if ($NombreRolTercero == "administrador") {
        $tipo = "1";
    } elseif ($NombreRolTercero == "propietario") {
        $tipo = "2";
    } else {
        $tipo = "3";
    }
    $ObjetoUsuario = new usuario();

    // CREACION DE TERCERO
    $id = $ObjetoUsuario->NuevoTercero(
        $nombre,
        $apellido1,
        $apellido2,
        $iban,
        $iban2,
        $direccion,
        $formaPago,
        $email,
        $telefono,
        $nif,
        $tipo,
        $usuarioCreador,
        $localidad,
        $entidad,
        $nacionalidad
    );

    // CREACION DE USUARIO
    $ObjetoUsuario->NuevoUsuario($email, $id, $tipo, $usuarioCreador);

    // ENVIO DE CONTRASEÑA
    $ObjetoUsuario->envioPass($email, "../inc/usuario/plantillaemail.html", "Bienvenidos a Morriña");
    echo $id;
}

//Solicitar cambio de contraseña

if (isset($_POST['solicitaPass'])) {
    $email = $_POST['email'];
    $objetoUsuario = new usuario();
    $objetoUsuario->envioPass($email, "../inc/usuario/emailpass.html", "Morriña Real Estate: Cambio de Contraseña");
    echo "ok";
}

//Modifica Usuario

if (isset($_POST['modificaUsuario'])) {
    //datos
    $nombre = $_POST['nombre'];
    $apellido1 = $_POST['apellido1'];
    $apellido2 = $_POST['apellido2'];
    $iban = $_POST['iban'];
    $iban2 = $_POST['iban2'];
    $direccion = $_POST['direccion'];
    $formaPago = $_POST['formaPago'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $nif = $_POST['nif'];
    $tercero = $_POST['tercero'];
    $usuarioCreador = $_SESSION['usuario']['id'];
    $localidad = $_POST['localidad'];
    $entidad = $_POST['entidad'];
    $nacionalidad = $_POST['nacionalidad'];
    //Inyección
    if ($NombreRolTercero == "administrador") {
        $tipo = "1";
    } elseif ($NombreRolTercero == "propietario") {
        $tipo = "2";
    } else {
        $tipo = "3";
    }
    $ObjetoUsuario = new usuario();

    // CREACION DE TERCERO
    $salida = $ObjetoUsuario->modificaTercero(
        $tercero,
        $nombre,
        $apellido1,
        $apellido2,
        $iban,
        $iban2,
        $direccion,
        $formaPago,
        $email,
        $telefono,
        $nif,
        $tipo,
        $usuarioCreador,
        $localidad,
        $entidad,
        $nacionalidad
    );

    // CREACION DE USUARIO
    $ObjetoUsuario->modificaUsuario($tercero, $email);

    // ENVIO DE CONTRASEÑA
    echo $salida;
}


// Genera Contraseña

if (isset($_POST['cambiapass'])) {
    //Verifica post-email
    $verificaHash = password_verify($_POST['email'], $_POST['hash']);
    if ($verificaHash) {
        $ObjetoUsuario = new usuario();
        $cambiaPass = $ObjetoUsuario->cambiaPass($_POST['email'], $_POST['pass']);
        echo "ok";
    } else {
        echo "No se puede verificar el email.";
    }
}

//listado propietario

if (isset($_POST['verPropietarios'])) {
    $ObjetoUsuario = new usuario();
    $listadoPropietario = $ObjetoUsuario->listadoPropietario();
    echo json_encode($listadoPropietario);
}


//Ingresar Vivienda

if (isset($_POST['ingresaVivienda'])) {
    $direccion = $_POST['direccionVivienda'];
    $superficieVivienda = $_POST['superficieVivienda'];
    $bagnosVivienda = $_POST['bagnosVivienda'];
    $propietarioVivienda = $_POST['propietarioVivienda'];
    $habitacionesVivienda = $_POST['habitacionesVivienda'];
    $suministrosVivienda = $_POST['suministrosVivienda'];
    $colorVivienda = $_POST['colorVivienda'];
    $catastroVivienda = $_POST['catastroVivienda'];
    $certificadoVivienda = $_POST['certificadoVivienda'];
    //$compañiaVivienda = $_POST['compañiaVivienda'];
    //$nContratoVivienda = $_POST['nContratoVivienda'];
    //$nombreCompañia = $_POST['nombreCompañia'];
    $ref = $_POST['ref'];
    $obs = $_POST['obs'];
    $usuarioCreador = $_SESSION['usuario']['id'];
    // Inyección SQL
    $objetoVivienda = new vivienda();
    $id = $objetoVivienda->nuevaVivienda($direccion, $superficieVivienda, $bagnosVivienda, $propietarioVivienda, $habitacionesVivienda, $suministrosVivienda, $usuarioCreador, $colorVivienda, $ref, $obs, $catastroVivienda, $certificadoVivienda);
    echo $id;
};

//Modificar Vivienda

if (isset($_POST['modificaVivienda'])) {
    $id = $_POST['viviendaId'];
    $direccion = $_POST['direccionVivienda'];
    $superficieVivienda = $_POST['superficieVivienda'];
    $bagnosVivienda = $_POST['bagnosVivienda'];
    $propietarioVivienda = $_POST['propietarioVivienda'];
    $habitacionesVivienda = $_POST['habitacionesVivienda'];
    $suministrosVivienda = $_POST['suministrosVivienda'];
    $colorVivienda = $_POST['colorVivienda'];
    $catastroVivienda = $_POST['catastroVivienda'];
    $certificadoVivienda = $_POST['certificadoVivienda'];
    $ref = $_POST['ref'];
    $obs = $_POST['obs'];
    $usuarioCreador = $_SESSION['usuario']['id'];
    // Inyección SQL
    $objetoVivienda = new vivienda();
    $id = $objetoVivienda->modificaVivienda($id, $direccion, $superficieVivienda, $bagnosVivienda, $propietarioVivienda, $habitacionesVivienda, $suministrosVivienda, $colorVivienda, $usuarioCreador, $ref, $obs, $catastroVivienda, $certificadoVivienda);
    echo $id;
};

//listado Viviendas

if (isset($_POST['listadoVivienda'])) {
    $ObjetoVivienda = new vivienda();
    $listadoVivienda = $ObjetoVivienda->listadoVivienda();
    echo json_encode($listadoVivienda);
}

//listado Inquilino
if (isset($_POST['listadoInquilino'])) {
    $ObjetoInquilino = new usuario();
    $listadoInquilino = $ObjetoInquilino->listadoInquilino();
    echo json_encode($listadoInquilino);
}


// Datos vivienda
if (isset($_POST['verVivienda'])) {
    $ObjetoVivienda = new vivienda();
    $listadoVivienda = $ObjetoVivienda->datosVivienda($_POST['vivienda_id']);
    echo json_encode($listadoVivienda);
};

//Actualizar Config

if (isset($_POST['config-contrato'])) {
    //Var_dump($_FILES);
    if (move_uploaded_file($_FILES["contrato"]["tmp_name"], "../files/plantillacontrato.docx")) {
        echo "Cambiado Correctamente";
    } else {
        echo "Ha ocurrido un error";
    }
};

if (isset($_POST['config-factura'])) {
    //Var_dump($_FILES);
    if (move_uploaded_file($_FILES["factura"]["tmp_name"], "../files/plantillafactura.docx")) {
        echo "Cambiado Correctamente";
    } else {
        echo "Ha ocurrido un error";
    }
};

if (isset($_POST['config-contrato-inquilino'])) {
    //Var_dump($_FILES);
    if (move_uploaded_file($_FILES["contratoInquilino"]["tmp_name"], "../files/plantillaContratoInquilino.docx")) {
        echo "Cambiado Correctamente";
    } else {
        echo "Ha ocurrido un error";
    }
};

if (isset($_POST['config-factura-inquilino'])) {
    //Var_dump($_FILES);
    if (move_uploaded_file($_FILES["facturaInquilino"]["tmp_name"], "../files/plantillaFacturaInquilino.docx")) {
        echo "Cambiado Correctamente";
    } else {
        echo "Ha ocurrido un error";
    }
};

// CONTRATOS
//Nuevo contrato
if (isset($_POST['nuevo-Contrato'])) {
    $datosContrato = $_POST;
    $datosContrato['usuario'] = $_SESSION['usuario']['id'];
    $objetoContrato = new contrato();
    //Add Nuevo Contrato
    $id = $objetoContrato->nuevoContrato($datosContrato);
    // Crear Contrato Word
    $phpWord = new \PhpOffice\PhpWord\PhpWord();
    $plantillaWord = new \PhpOffice\PhpWord\TemplateProcessor('../files/plantillacontrato.docx');
    // Cargo Datos
    $vivienda = new vivienda();
    $datosVivienda = $vivienda->datosVivienda($_POST['vivienda_id']);
    $propietario = new usuario();
    $datosPropietario = $propietario->datosUsuario($datosVivienda[0]['propietario_id']);
    $plantillaWord->setValue('nombrePropietario', $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2']);
    $plantillaWord->setValue('domicilioPropietario', $datosPropietario['direccion']);
    $plantillaWord->setValue('cif', $datosPropietario['nif']);
    $plantillaWord->setValue('clausulaIncl', strval($_POST['clausulaInc']));
    $plantillaWord->setValue('clausulaExc', strval($_POST['ClausulaExc']));
    $plantillaWord->setValue('finicio', fechaEUR($_POST['finicio']));
    $plantillaWord->setValue('ffinal', fechaEUR($_POST['ffinal']));
    $plantillaWord->setValue('periodo', $_POST['periodo']);
    $plantillaWord->setValue('importe', $_POST['Importe']);
    $plantillaWord->setValue('ffinal', fechaEUR($_POST['ffinal']));
    // Grabar
    $plantillaWord->saveAs('../files/contratosPropietarios/contrato-' . $id . '.docx');
    // Registrar Documento (FALTA)
    // Generar Factura (FALTA)
    // Revisar vigencia
    if ($datosContrato['vigente'] == 1) {
        $objetoContrato->vigencia($id, $datosContrato['vivienda_id']);
    }

    echo $id;
}


//Lista Contrato
if (isset($_POST['listadoContrato'])) {
    // Cribar si hay viviendas o no para filtrar
    if (empty($_POST['vivienda_id'])) {
        $vivienda = "vacio";
    } else {
        $vivienda = $_POST['vivienda_id'];
    }

    // Cribar si hay propietarios o no para filtrar
    if (empty($_POST['propietario_id'])) {
        $propietario = "vacio";
    } else {
        $propietario = $_POST['propietario_id'];
    }
    // Realizar Read
    $objetoContrato = new contrato();
    $listadoContrato = $objetoContrato->listar($vivienda, $propietario);
    echo json_encode($listadoContrato);
};

//modificar contrato
if (isset($_POST['modificarContrato'])) {
    $datosContrato = $_POST;
    $datosContrato['usuario'] = $_SESSION['usuario']['id'];;
    $objetoContrato = new contrato();
    //Modificar Contrato
    $id = $objetoContrato->modificarContrato($datosContrato);
    // Crear Contrato Word
    $phpWord = new \PhpOffice\PhpWord\PhpWord();
    //Carga PLantilla
    $plantillaWord = new PhpOffice\PhpWord\TemplateProcessor('../files/plantillacontrato.docx');
    // Cargo Datos
    $vivienda = new vivienda();
    $datosVivienda = $vivienda->datosVivienda($_POST['vivienda_id']);
    $propietario = new usuario();
    $datosPropietario = $propietario->datosUsuario($datosVivienda[0]['propietario_id']);
    $plantillaWord->setValue('nombrePropietario', $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2']);
    $plantillaWord->setValue('domicilioPropietario', $datosPropietario['direccion']);
    $plantillaWord->setValue('cif', $datosPropietario['nif']);
    $plantillaWord->setValue('clausulaIncl', strval($_POST['clausulaInc']));
    $plantillaWord->setValue('clausulaExc', strval($_POST['ClausulaExc']));
    $plantillaWord->setValue('finicio', $_POST['finicio']);
    $plantillaWord->setValue('ffinal', $_POST['ffinal']);
    $plantillaWord->setValue('periodo', $_POST['periodo']);
    $plantillaWord->setValue('importe', $_POST['Importe']);
    $plantillaWord->setValue('ffinal', $_POST['ffinal']);
    // Grabar
    $plantillaWord->saveAs('../files/contratosPropietarios/contrato-' . $id . '.docx');
    echo $id;
}

//Nuevo factura
if (isset($_POST['nueva-Factura'])) {
    $datosFactura = $_POST;
    $datosFactura['usuario'] = $_SESSION['usuario']['id'];
    $objetoFactura = new contrato();
    //Añadimos Factura o Recibo
    $id = $objetoFactura->nuevaFactura($datosFactura);

    // Añadir Conta

    echo $id;
}


//Listado Factura Propietario
if (isset($_POST['listadoFactura'])) {
    // Cribar si hay viviendas o no para filtrar
    if (empty($_POST['vivienda_id'])) {
        $vivienda = "vacio";
    } else {
        $vivienda = $_POST['vivienda_id'];
    }

    // Cribar si hay propietarios o no para filtrar
    if (empty($_POST['propietario_id'])) {
        $propietario = "vacio";
    } else {
        $propietario = $_POST['vivienda_id'];
    }
    // Realizar Read
    $objetoContrato = new contrato();
    $listadoContrato = $objetoContrato->listarFactura($vivienda, $propietario);
    echo json_encode($listadoContrato);
};


//modificar factura
if (isset($_POST['modificarFactura'])) {
    $datosFactura = $_POST;
    $objetoFactura = new contrato();
    //Modificar Factura
    $id = $objetoFactura->modificarFactura($datosFactura);
    echo $id;
};

//eliminar factura
if (isset($_POST['elimFactura'])) {
    $idFactura = $_POST['factura_id'];
    $objetoFactura = new contrato();
    //elimina Factura
    $objetoFactura->eliminaFactura($idFactura);

    echo "ok";
};


//Generar PDF Factura
if (isset($_POST['pdfFactura'])) {
    $Cliente = new BD();
    $datos = $Cliente->registroID('facturaProp', $_POST['factura_id']);
    $datosCliente = $Cliente->registroID('tercero', $datos['propietario_id']);
    //Preparación de datos
    $fechaSalida = date_create_from_format('Y-m-d', $datos['fecha']);
    $datos['fechaDocumento'] = date_format($fechaSalida, 'd-m-Y');
    $datos['nombrePropietario'] = $datosCliente['nombre'] . " " . $datosCliente['apellido1'] . " " . $datosCliente['apellido2'];
    $datos['nifPropietario'] = $datosCliente['nif'];
    $datos['direccionPropietario'] = $datosCliente['direccion'];
    $datos['emailPropietario'] = $datosCliente['email'];
    $datos['factura'] = $datos['referencia'];
    $datos['bi'] = $datos['importe'] . " €";
    $datos['importeIVA'] = round($datos['importe'] * $datos['iva'] / 100, 2) . " €";
    $datos['total'] = round($datos['importe'] * (100 + $datos['iva']) / 100, 2) . " €";
    $datos['ivaSalida'] = $datos['iva'] . " %";
    if ($datos['iva'] == 0) {
        $datos['tipo'] = "RECIBO";
    } else {
        if ($datos['bi'] > 0) {
            $datos['tipo'] = "FACTURA";
        } else {
            $datos['tipo'] = "ABONO";
        }
    }

    crearPDF('plantilla/factura/plantillaFactura.html', $datos, "../files/facturaPropietario");
    echo $datos['referencia'] . ".pdf";
};

//subir Documentos
if (isset($_POST['documentoSubir'])) {
    // Añadimos
    $datos = $_POST;
    $datos['usuario'] = $_SESSION['usuario']['id'];
    $docObjeto = new documento();
    // Recorremos Archivos: Registramos y subimos.
    $salida = "";
    foreach ($_FILES['archivos']['name'] as $file => $valor) {
        //Imputar en Mysql
        $fichero = explode(".", $_FILES["archivos"]["name"][$file]); //dividimos nombre y extension
        $numExtension = count($fichero) - 1; // por si el archivo tienes varios puntos.
        $datos['nombre'] = $datos['nombre'];

        if ($_FILES["archivos"]["size"][$file] > 15485760) {
            $salida .= "el archivo " . $_FILES['archivos']['name'][$file] . " supera 15 Mbs.";
            $id = "error";
        } else {
            $id = $docObjeto->nuevoDoc($datos, $fichero[$numExtension]);
        }


        if ($id == "error") {
            $salida .= " Se ha producido un error al registrar el archivo " . $_FILES['archivos']['name'][$file] . " ";
            echo $errores;
        } else {
            //subimos el fichero
            if (move_uploaded_file($_FILES["archivos"]["tmp_name"][$file], "../files/$id." . $fichero[1])) {
                $salida .= $_FILES['archivos']['name'][$file] . " Subido Correctamente <br>";
            } else {
                $salida .= "Ha ocurrido un error en la subida de " . $_FILES['archivos']['name'][$file] . " ";
                $docObjeto->borrar($id);
            }
        }
    }
    if (empty($salida)) {
        echo "Subido correctamente. <br>";
    } else {
        echo $salida;
    }
};

//listado Documentos
if (isset($_REQUEST['listadoDocumentos'])) {
    $datos = $_REQUEST;
    $docObjeto = new documento();
    $listado = $docObjeto->listar($datos);
    sleep(3);
    echo json_encode($listado);
};


//Listado de Inquilinos sin viviendas
if (isset($_POST['inquilinosLibres'])) {
    $ObjetoUsuario = new usuario();
    $Inquilinolibres = $ObjetoUsuario->inquilinosLibres();
    echo json_encode($Inquilinolibres);
}

/* //Listado de ibanes de los propietarios
if (isset($_POST['verificarIban'])) {
    $ObjetoUsuario = new usuario();
    $ibanLibre = $ObjetoUsuario->ibanLibre($idTercero);
    echo json_encode($ibanLibre);
} */

// CONTRATOS INQUILINOS
//Nuevo contrato Inquilino
if (isset($_POST['nuevo-Contrato-Inquilino'])) {
    $datosContrato = $_POST;
    $datosContrato['usuario'] = $_SESSION['usuario']['id'];
    if ($datosContrato['contratoPropietario'] == 'on') {
        $datosContrato['contratoPropietario'] = '1';
    } else {
        $datosContrato['contratoPropietario'] = '0';
    }
    $objetoContrato = new contratoInquilino();
    //Add Nuevo Contrato
    $id = $objetoContrato->nuevoContrato($datosContrato);
    // Crear contrato Propietario
    /*if ($datosContrato['contratoPropietario'] == '1') {
        //Creamos contrato al Propietario
        $keys = ['vigente', 'vivienda_id', 'propietario_id', 'finicio', 'ffin', 'periodo', 'importe', 'IVA', 'clausulaInc', 'ClausulaExc', 'autofactura', 'firma', 'creador_id'];
        $base = new BD();
        $propietario_id = $base->consultaID("vivienda", $datosContrato['vivienda_id'], "propietario_id");
        $direccion = $base->consultaID("vivienda", $datosContrato['vivienda_id'], "direccion");
        $valores = ['1', $datosContrato['vivienda_id'], $propietario_id, $datosContrato['finicio'], $datosContrato['ffinal'], 'mensual', $datosContrato['Importe'], '21', '', '', '1', '1', $datosContrato['usuario']];
        $contId = $base->nuevoRegistro("contratoPropietario", $keys, $valores);

        //si hay algún contrato Propietario-Vivienda anterior, lo desvinculamos
        $vigencia = $base->query('UPDATE contratoPropietario SET vigente = 0 WHERE id !=' . $contId);

        // Creamos word


        // Creamos la factura al cliente
        $facturaClass = new contrato();
        $valoresFactura = [
            'vivienda_id' => $datosContrato['vivienda_id'],
            'propietario_id' => $propietario_id,
            'fecha' => $datosContrato['finicio'],
            'descripcion' => 'Servicios realizados de gestión patrimonial en vivienda sita en ' . $direccion,
            'importe' => $datosContrato['Importe'],
            'iva' => '21',
            'observaciones' => '',
            'usuario' => $datosContrato['usuario']
        ];
        $facturaId = $facturaClass->nuevaFactura($valoresFactura);
        $keys = ['fecha', 'nombre', 'descripcion', 'categoria', 'tipo', 'importe', 'idInquilino', 'idPropietario', 'idVivienda'];
        $datos = [
            $datosContrato['finicio'],
            'Servicios Morriña',
            "Documento nº " . $facturaId,
            "Otros",
            "0",
            $datosContrato['Importe'] * 1.21,
            "0",
            $propietario_id,
            $datosContrato['vivienda_id']
        ];
        $apunte = $base->nuevoRegistro("contabilidad", $keys, $datos);
        // Creamos Contrato Propietario en word
        // Crear Contrato Word
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $plantillaWord = new \PhpOffice\PhpWord\TemplateProcessor('../files/plantillacontrato.docx');
        // Cargo Datos
        $vivienda = new vivienda();
        $datosVivienda = $vivienda->datosVivienda($datosContrato['vivienda_id']);
        $propietario = new usuario();
        $datosPropietario = $propietario->datosUsuario($datosVivienda[0]['propietario_id']);
        $plantillaWord->setValue('nombrePropietario', $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2']);
        $plantillaWord->setValue('domicilioPropietario', $datosPropietario['direccion']);
        $DatosPdf['domicilioPropietario'] = $datosPropietario['direccion'];
        $plantillaWord->setValue('cif', $datosPropietario['nif']);
        $plantillaWord->setValue('clausulaIncl', "");
        $plantillaWord->setValue('clausulaExc', "");
        $plantillaWord->setValue('finicio', fechaEUR($datosContrato['finicio']));
        $plantillaWord->setValue('ffinal', fechaEUR($datosContrato['ffinal']));
        $plantillaWord->setValue('periodo', 'anual');
        $plantillaWord->setValue('importe', $datosContrato['Importe']);
        $plantillaWord->setValue('ffinal', fechaEUR($datosContrato['ffinal']));
        // Grabar
        $plantillaWord->saveAs('../files/contratosPropietarios/contrato-' . $contId . '.docx');
    }*/

    //$phpWord = new \PhpOffice\PhpWord\PhpWord();
    //Carga PLantilla
    $plantillaWord = new PhpOffice\PhpWord\TemplateProcessor('../files/plantillaContratoInquilino.docx');
    // Cargo Datos
    $base = new BD();
    $datosContrato = $base->registroID("contratoUsuario", $id);
    //var_dump($datosContrato);
    $DatosPdf = $datosContrato;
    $datosPropietario = $base->registroID("tercero", $datosContrato['propietario_id']);
    $DatosPdf = array_merge($datosPropietario, $DatosPdf);
    $datosInquilino = $base->registroID("tercero", $datosContrato['inquilino_id']);
    $datosInquilino2 = $base->registroID("tercero", $datosContrato['inquilino2']);
    $DatosPdf = array_merge($datosInquilino, $DatosPdf);
    $datosVivienda = $base->registroID("vivienda", $datosContrato['vivienda_id']);
    //$DatosPdf = array_merge($datosVivienda, $DatosPdf);
    //var_dump($DatosPdf);
    //campos a cambiar
    // CONTRATO
    
    $DatosPdf['aval'] = "";
    if ($datosContrato['avalista'] === "") {
       $plantillaWord->setValue('aval', " ");
       
        $DatosPdf['aval'] = "";
    } else {
        $plantillaWord->setValue('aval', "En dicho contrato se denomina como avalista a D.Dña: " . $datosContrato['avalista'] . " siendo su DNI/CIF " . $datosContrato['cif_avalista'] . ", (en adelante el avalista)");
        $DatosPdf['aval'] = "En dicho contrato se denomina como avalista a D.Dña: " . $datosContrato['avalista'] . " siendo su DNI/CIF " . $datosContrato['cif_avalista'];
    }

    //Segundo inquilino  
    if ($datosContrato['inquilino2'] == "" || $datosContrato['inquilino2'] == "0" || $datosContrato['inquilino2'] == 0) {
        $plantillaWord->setValue('textoInquilino2', "\n(en adelante el inquilino)");
        $DatosPdf['inquilino2'] = "";
        $plantillaWord->setValue('firmaInquinilo2', " ");
    } else {
        $plantillaWord->setValue('textoInquilino2', "Don/Doña " . $datosInquilino2['nombre'] . " " . $datosInquilino2['apellido1'] . " " . $datosInquilino2['apellido2'] . ", mayor de edad, de nacionalidad " . $datosInquilino2['nacionalidad'] . ", con domicilio en " . $datosInquilino2['direccion'] . " y DNI/ PASAPORTE/ NIE número " . $datosInquilino2['nif'] . ". Actúa en su propio nombre y representación,)\n(en adelante los inquilinos)");
        $plantillaWord->setValue('firmaInquinilo2', "El Inquilino [2]\n\n\r\n _________________________\n" . $datosInquilino2['nombre'] . " " . $datosInquilino2['apellido1'] . " " . $datosInquilino2['apellido2']);
        $DatosPdf['aval'] = "En dicho contrato se denomina como avalista a D.Dña: " . $datosContrato['avalista'] . " siendo su DNI/CIF " . $datosContrato['cif_avalista'];
    }

    //representacion
    if ($datosContrato['representante'] == "") {
        $plantillaWord->setValue('nombreRepresentante', " ");
        $DatosPdf['representacion'] = "";
    } else {
        $plantillaWord->setValue('nombreRepresentante', "La propiedad será representada en este contrato por D. " . $datosContrato['representante'] . ", teniendo el poder suficiente, con DNI/CIF " . $datosContrato['cif_representante']);
        $DatosPdf['representacion'] = "La propiedad será representada en este contrato por D. " . $datosContrato['representante'] . ", teniendo el poder suficiente, con DNI/CIF " . $datosContrato['cif_representante'];
    }
    setlocale(LC_TIME, 'es_ES.UTF-8');

    $plantillaWord->setValue('finicio', date("d-m-Y", strtotime($datosContrato['finicio'])));
    $DatosPdf['finicio'] = date("d-m-Y", strtotime($datosContrato['finicio']));
    $plantillaWord->setValue('inventario', $datosContrato['inventario']);
    $DatosPdf['inventario'] = strtotime($datosContrato['inventario']);
    $formatterES = new NumberFormatter("es", NumberFormatter::SPELLOUT);
    if ($datosContrato['periodo'] == "mensual") {
        $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;
        $totalLetras = $formatterES->format($total);
        echo $totalLetras;
        $plantillaWord->setValue('importeLetras', "BENI");
        $plantillaWord->setValue('importe', $total);
        $plantillaWord->setValue('fianza', $total);
        $DatosPdf['importe'] = $total;
        $plantillaWord->setValue('pagoAnual', $total * 12);
        $DatosPdf['importe'] = $total * 12;
    } else {
        

        $plantillaWord->setValue('importeLetras', "BENI");



        $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;
        $plantillaWord->setValue('importe', $total / 12);
        $DatosPdf['importe'] = $total / 12;
        $plantillaWord->setValue('pagoAnual', $total);
        $plantillaWord->setValue('pagoAnual', $total);
        $DatosPdf['pagoAnual'] = $total;
        $plantillaWord->setValue('fianza', $total / 12);
    }

    $fecha = explode("-", $datosContrato['finicio']);
    $mes = $base->query("SELECT nombre FROM meses where mes =" . $fecha[1]);
    $plantillaWord->setValue('mes', $mes[0][0]);
    $DatosPdf['mes'] = $$mes[0][0];
    //INQUILINO
    $plantillaWord->setValue('direccionInquilino', $datosInquilino['direccion']);
    $DatosPdf['direccionInquilino'] = $datosInquilino['direccion'];
    $plantillaWord->setValue('correoInquilino', $datosInquilino['email']);
    $DatosPdf['emailInquilino'] = $datosInquilino['email'];
    $plantillaWord->setValue('nifInquilino', $datosInquilino['nif']);
    $DatosPdf['nifInquilino'] = $datosInquilino['nif'];
    $plantillaWord->setValue('nombreInquilino', $datosInquilino['nombre'] . " " . $datosInquilino['apellido1'] . " " . $datosInquilino['apellido2']);
    $DatosPdf['nombreInquilino'] = $datosInquilino['nombre'] . " " . $datosInquilino['apellido1'] . " " . $datosInquilino['apellido2'];
    $plantillaWord->setValue('telefonoInquilino', $datosInquilino['telefono']);
    $DatosPdf['telefonoInquilino'] = $datosInquilino['telefono'];
    $plantillaWord->setValue('nacionalidadInquilino', $datosInquilino['nacionalidad']);
    //PROPIETARIO
    $plantillaWord->setValue('direccionPropietario', $datosPropietario['direccion']);
    $DatosPdf['direccionPropietario'] = $datosPropietario['direccion'];
    $plantillaWord->setValue('correoPropietario', $datosPropietario['email']);
    $DatosPdf['correoPropietario'] = $datosPropietario['email'];
    $plantillaWord->setValue('nifPropietario', $datosPropietario['nif']);
    $DatosPdf['nifPropietario'] = $datosPropietario['nif'];
    $plantillaWord->setValue('nombrePropietario', $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2']);
    $DatosPdf['nombrePropietario'] = $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2'];
    $plantillaWord->setValue('telefonoPropietario', $datosPropietario['telefono']);
    $DatosPdf['telefonoPropietario'] = $datosPropietario['telefono'];
    $plantillaWord->setValue('nacionalidadPropietario', $datosPropietario['nacionalidad']);
    $plantillaWord->setValue('lugar', $datosPropietario['localidad']);
    //VIVIENDA
    $plantillaWord->setValue('direccion', $datosVivienda['direccion']);
    $DatosPdf['direccion'] = $datosVivienda['direccion'];
    $plantillaWord->setValue('catastro', $datosVivienda['catastro']);
    $plantillaWord->setValue('certificado', $datosVivienda['certificado']);
    $plantillaWord->setValue('vivienda', $datosVivienda['ref']);
    $DatosPdf['m2'] = $datosVivienda['superficie'];
    // Grabar

    var_dump($_POST);
    echo "este es el iban que recibe: ".$_POST['iban'];
    //CCC
    // if (!empty($datosContrato['iban']) || !is_null($datosContrato['iban'])) {
        $plantillaWord->setValue('ccc', $_POST['iban']);
        $plantillaWord->setValue('entidad_ccc', $datosContrato['entidad']);
        $DatosPdf['ccc'] = $_POST['iban'];
    // } else {
    //     $plantillaWord->setValue('ccc', $datosContrato['iban']);
    //     $plantillaWord->setValue('entidad_ccc', $datosPropietario['entidad']);
    //     $DatosPdf['ccc'] = $datosVivienda['ccc'];
    // }

    $plantillaWord->saveAs('../files/contratoInquilino/contratoInquilino-' . $id . '.docx');
    $DatosPdf['referencia'] = $id;
    crearPDF('plantilla/parte/contratoInquilino.html', $DatosPdf, "../files/contratoInquilino");
    echo $id;
}


//Lista Contrato Inquilino
if (isset($_POST['listadoContratoInquilino'])) {
    // Cribar si hay viviendas o no para filtrar
    if (empty($_POST['vivienda_id'])) {
        $vivienda = "vacio";
    } else {
        $vivienda = $_POST['vivienda_id'];
    }

    // Cribar si hay propietarios o no para filtrar
    if (empty($_POST['propietario_id'])) {
        $propietario = "vacio";
    } else {
        $propietario = $_POST['vivienda_id'];
    }
    // Realizar Read
    $objetoContrato = new contratoInquilino();
    $listadoContrato = $objetoContrato->listar($vivienda, $propietario);
    echo json_encode($listadoContrato);
};


//modificar contrato
if (isset($_POST['modificarContratoInquilino'])) {
    $datosContrato = $_POST;
    var_dump($datosContrato);
    $datosContrato['usuario'] = $_SESSION['usuario']['id'];
    if ($datosContrato['contratoPropietario'] == 'on') {
        $datosContrato['contratoPropietario'] = '1';
    } else {
        $datosContrato['contratoPropietario'] = '0';
    }
    $objetoContrato = new contratoInquilino();
    //Modificar Contrato
    $id = $objetoContrato->modificarContrato($datosContrato);

    // Revisar vigencia
    if ($datosContrato['vigente'] == 1) {
        $objetoContrato->vigencia($id, $datosContrato['vivienda_id']);
    }

    // Crear Contrato Word
    //---------------------
    $phpWord = new \PhpOffice\PhpWord\PhpWord();
    //Carga PLantilla
    $plantillaWord = new PhpOffice\PhpWord\TemplateProcessor('../files/plantillaContratoInquilino.docx');
    // Cargo Datos
    $base = new BD();
    $datosContrato = $base->registroID("contratoUsuario", $id);
    $DatosPdf = $datosContrato;
    $datosPropietario = $base->registroID("tercero", $datosContrato['propietario_id']);
    $DatosPdf = array_merge($datosPropietario, $DatosPdf);
    $datosInquilino = $base->registroID("tercero", $datosContrato['inquilino_id']);
    $datosInquilino2 = $base->registroID("tercero", $datosContrato['inquilino2']);
    $DatosPdf = array_merge($datosInquilino, $DatosPdf);
    $datosVivienda = $base->registroID("vivienda", $datosContrato['vivienda_id']);
    $DatosPdf = array_merge($datosVivienda, $DatosPdf);
    
    //campos a cambiar
    //aval
    if ($datosContrato['avalista'] == "") {
        $plantillaWord->setValue('aval', " ");
        $DatosPdf['aval'] = "";
    } else {
        $plantillaWord->setValue('aval', "En dicho contrato se denomina como avalista a D.Dña: " . $datosContrato['avalista'] . " siendo su DNI/CIF " . $datosContrato['cif_avalista'] . ", (en adelante el avalista)");
        $DatosPdf['aval'] = "En dicho contrato se denomina como avalista a D.Dña: " . $datosContrato['avalista'] . " siendo su DNI/CIF " . $datosContrato['cif_avalista'];
    }

    //Segundo inquilino  
    if ($datosContrato['inquilino2'] == "" || $datosContrato['inquilino2'] == "0" || $datosContrato['inquilino2'] == 0) {
        $plantillaWord->setValue('textoInqulino2', "\n(en adelante el inquilino)");
        $DatosPdf['inquilino2'] = "";
        $plantillaWord->setValue('firmaInquilino2', " ");
    } else {
        $plantillaWord->setValue('textoInqulino2', "Don/Doña " . $datosInquilino2['nombre'] . " " . $datosInquilino2['apellido1'] . " " . $datosInquilino2['apellido2'] . ", mayor de edad, de nacionalidad " . $datosInquilino2['nacionalidad'] . ", con domicilio en " . $datosInquilino2['direccion'] . " y DNI/ PASAPORTE/ NIE número " . $datosInquilino2['nif'] . ". Actúa en su propio nombre y representación,)\n(en adelante los inquilinos)");
        $plantillaWord->setValue('firmaInquilino2', "El Inquilino [2]\n\n\r\n_________________________\n" . $datosInquilino2['nombre'] . " " . $datosInquilino2['apellido1'] . " " . $datosInquilino2['apellido2']);
        $DatosPdf['aval'] = "En dicho contrato se denomina como avalista a D.Dña: " . $datosContrato['avalista'] . " siendo su DNI/CIF " . $datosContrato['cif_avalista'];
    }

    //representacion
    if ($datosContrato['representante'] == "") {
        $plantillaWord->setValue('nombreRepresentante', " ");
        $DatosPdf['representacion'] = "";
    } else {
        $plantillaWord->setValue('nombreRepresentante', "La propiedad será representada en este contrato por D. " . $datosContrato['representante'] . ", teniendo el poder suficiente, con DNI/CIF " . $datosContrato['cif_representante']);
        $DatosPdf['representacion'] = "La propiedad será representada en este contrato por D. " . $datosContrato['representante'] . ", teniendo el poder suficiente, con DNI/CIF " . $datosContrato['cif_representante'];
    }
    setlocale(LC_TIME, 'es_ES.UTF-8');

    $plantillaWord->setValue('finicio', date("d-m-Y", strtotime($datosContrato['finicio'])));
    $DatosPdf['finicio'] = date("d-m-Y", strtotime($datosContrato['finicio']));
    $plantillaWord->setValue('inventario', $datosContrato['inventario']);
    $DatosPdf['inventario'] = strtotime($datosContrato['inventario']);

    if ($datosContrato['periodo'] == "mensual") {
        $total = $datosContrato['importe'] * (100 + 0) / 100;
        $plantillaWord->setValue('importe', $total);
        $plantillaWord->setValue('fianza', $total);
        $DatosPdf['importe'] = $total;
        $total12 = $total*12;
        $plantillaWord->setValue('pagoAnual', $total * 12);
        $plantillaWord->setValue('PagoAnualEscrito', convertirNumeroALetras($total12)." euros");
        $plantillaWord->setValue('PagoMensual', $total);
        $plantillaWord->setValue('PagoMensualEscrito', convertirNumeroALetras($total)." euros");
        $DatosPdf['importe'] = $total * 12;
        $fianzaescrita = convertirNumeroALetras($total);
        $plantillaWord->setValue('fianzaEscrita',   $fianzaescrita." euros");
    } else {
        $importe = empty($datosContrato['importe'])?0:floatval($datosContrato['importe']); 
        $IVA = empty($datosContrato['IVA'])?0:floatval($datosContrato['IVA']); 
        $total = $importe * (100 + $IVA) / 100;
        // $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;
        $plantillaWord->setValue('importe', $total / 12);
        $DatosPdf['importe'] = $total / 12;
        $total= $total * 12;
        $pagoanual = round($total,2);
        //TOTAL ANUAL ESCRITA
        $totales = explode(".",$total);
        $totalentero = $totales[0];
        $totaldecimal = convertirParteDecimalALetras($pagoanual, 2);

        if ($total != floor($total)) {
            $totalanualescrito = convertirNumeroALetras($totalentero)." con ".$totaldecimal;
        } else {
            $totalanualescrito = convertirNumeroALetras($totalentero);
        };

        //TOTAL MENSUAL ESCRITA
         $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;
        $pagomensual = round($total,2);
        $totales = explode(".",$total);
        $totalentero = $totales[0];
        $totaldecimal = convertirParteDecimalALetras($pagomensual, 2);
        if ($total != floor($total)) {
            $totalmensualescrito = convertirNumeroALetras($totalentero)." con ".$totaldecimal;
        } else {
            $totalmensualescrito = convertirNumeroALetras($totalentero);
        };

        //FIANZA ESCRITA
        $fianzaescrita = round($total,2);
        $totales = explode(".",$total);
        $totalentero = convertirNumeroALetras($totales[0]);
        $totaldecimal = convertirParteDecimalALetras($fianzaescrita, 2);
        if ($total != floor($total)) {
            $totalfianzaescrita = $totalentero." con ".$totaldecimal;
        } else {
            $totalfianzaescrita = $totalentero;
        };


        $plantillaWord->setValue('pagoAnual', $pagoanual);
        $plantillaWord->setValue('PagoAnualEscrito', $totalanualescrito);
        $plantillaWord->setValue('PagoMensual', $pagomensual);
        $plantillaWord->setValue('PagoMensualEscrito', $totalmensualescrito);
        $DatosPdf['pagoAnual'] = $total;
        $plantillaWord->setValue('fianza', round($total , 2));
        $plantillaWord->setValue('fianzaEscrita',   $totalfianzaescrita);
    }

    $fecha = explode("-", $datosContrato['finicio']);
    $mes = $base->query("SELECT nombre FROM meses where mes =" . $fecha[1]);
    $plantillaWord->setValue('mes', $mes[0][0]);
    $DatosPdf['mes'] = $mes[0][0];
    //INQUILINO
    $plantillaWord->setValue('direccionInquilino', $datosInquilino['direccion']);
    $DatosPdf['direccionInquilino'] = $datosInquilino['direccion'];
    $plantillaWord->setValue('correoInquilino', $datosInquilino['email']);
    $DatosPdf['correoInquilino'] = $datosInquilino['email'];
    $plantillaWord->setValue('nifInquilino', $datosInquilino['nif']);
    $DatosPdf['nifInquilino'] = $datosInquilino['nif']; 
    $plantillaWord->setValue('nombreInquilino', $datosInquilino['nombre'] . " " . $datosInquilino['apellido1'] . " " . $datosInquilino['apellido2']);
    $DatosPdf['nombreInquilino'] = $datosInquilino['nombre'] . " " . $datosInquilino['apellido1'] . " " . $datosInquilino['apellido2'];
    $plantillaWord->setValue('telefonoInquilino', $datosInquilino['telefono']);
    $DatosPdf['telefonoInquilino'] = $datosInquilino['telefono'];
    $plantillaWord->setValue('nacionalidadInquilino', $datosInquilino['nacionalidad']);
    //PROPIETARIO
    $plantillaWord->setValue('direccionPropietario', $datosPropietario['direccion']);
    $DatosPdf['direccionPropietario'] = $datosPropietario['direccion'];
    $plantillaWord->setValue('correoPropietario', $datosPropietario['email']);
    $DatosPdf['correoPropietario'] = $datosPropietario['email'];
    $plantillaWord->setValue('nifPropietario', $datosPropietario['nif']);
    $DatosPdf['nifPropietario'] = $datosPropietario['nif'];
    $plantillaWord->setValue('nombrePropietario', $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2']);
    $DatosPdf['nombrePropietario'] = $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2'];
    $plantillaWord->setValue('telefonoPropietario', $datosPropietario['telefono']);
    $DatosPdf['telefonoPropietario'] = $datosPropietario['telefono'];
    $plantillaWord->setValue('nacionalidadPropietario', $datosPropietario['nacionalidad']);
    $plantillaWord->setValue('lugar', $datosPropietario['localidad']);
    //VIVIENDA
    $plantillaWord->setValue('direccion', $datosVivienda['direccion']);
    $DatosPdf['direccion'] = $datosVivienda['direccion'];
    $plantillaWord->setValue('catastro', $datosVivienda['catastro']);
    $plantillaWord->setValue('certificado', $datosVivienda['certificado']);
    $plantillaWord->setValue('vivienda', $datosVivienda['ref']);


    // CCC
    if (empty($datosContrato['ccc']) || is_null($datosContrato['ccc'])) {
        $plantillaWord->setValue('ccc', $datosPropietario['iban']);
        $plantillaWord->setValue('entidad_ccc', $datosPropietario['entidad']);
        $DatosPdf['ccc'] = $datosVivienda['iban'];
    } else {
        $plantillaWord->setValue('ccc', $datosContrato['ccc']);
        $plantillaWord->setValue('entidad_ccc', $datosPropietario['entidad']);
        $DatosPdf['ccc'] = $datosVivienda['ccc'];
    }
    var_dump($plantillaWord);
    $plantillaWord->saveAs('../files/contratoInquilino/contratoInquilino-' . $id . '.docx');
    $DatosPdf['referencia'] = $id;
    //print_r($DatosPdf);
    crearPDF('contratoInquilino.html', $DatosPdf, "../files/contratoInquilino");
  
    // Fin Contrato PDF
    // ----------------

    echo $id;
}

//modificar contrato
if (isset($_POST['firmaContratoInquilino'])) {
    $datosContrato = $_POST;
    $datosContrato['usuario'] = $_SESSION['usuario']['id'];
    if ($datosContrato['contratoPropietario'] == 'on') {
        $datosContrato['contratoPropietario'] = '1';
    } else {
        $datosContrato['contratoPropietario'] = '0';
    }
    $objetoContrato = new contratoInquilino();
    //Modificar Contrato
    $id = $objetoContrato->modificarContrato($datosContrato);


    // Crear Contrato Word
    $phpWord = new \PhpOffice\PhpWord\PhpWord();
    //Carga PLantilla
    $plantillaWord = new PhpOffice\PhpWord\TemplateProcessor('../files/plantillaContratoInquilino.docx');
    // Cargo Datos
    //$phpWord = new \PhpOffice\PhpWord\PhpWord();
    //Carga PLantilla
    $plantillaWord = new PhpOffice\PhpWord\TemplateProcessor('../files/plantillaContratoInquilino.docx');
    // Cargo Datos
    $base = new BD();
    $datosContrato = $base->registroID("contratoUsuario", $id);
    $datosPropietario = $base->registroID("tercero", $datosContrato['propietario_id']);
    $datosInquilino = $base->registroID("tercero", $datosContrato['inquilino_id']);
    $datosVivienda = $base->registroID("vivienda", $datosContrato['vivienda_id']);
    //campos a cambiar
    // CONTRATO
    //aval
    if ($datosContrato['avalista'] == "") {
        $plantillaWord->setValue('aval', "");
        $DatosPdf['aval'] = "";
    } else {
        $plantillaWord->setValue('aval', "En dicho contrato se denomina como avalista a D.Dña: " . $datosContrato['avalista'] . " siendo su DNI/CIF " . $datosContrato['cif_avalista']);
        $DatosPdf['aval'] = "En dicho contrato se denomina como avalista a D.Dña: " . $datosContrato['avalista'] . " siendo su DNI/CIF " . $datosContrato['cif_avalista'];
    }
    //representacion
    if ($datosContrato['representante'] == "") {
        $plantillaWord->setValue('representacion', "");
        $DatosPdf['representacion'] = "";
    } else {
        $plantillaWord->setValue('representacion', "La propiedad será representada en este contrato por D. " . $datosContrato['representante'] . ", teniendo el poder suficiente, con DNI/CIF " . $datosContrato['cif_representante']);
        $DatosPdf['representacion'] = "La propiedad será representada en este contrato por D. " . $datosContrato['representante'] . ", teniendo el poder suficiente, con DNI/CIF " . $datosContrato['cif_representante'];
    }
    $plantillaWord->setValue('incluye', $datosContrato['clausulaInc']);
    $DatosPdf['incluye'] = $datosContrato['clausulaInc'];
    $plantillaWord->setValue('excluye', $datosContrato['clausulaExc']);
    $DatosPdf['excluye'] = $datosContrato['clausulaExc'];
    $plantillaWord->setValue('finicio', date("d-m-Y", strtotime($datosContrato['finicio'])));
    $DatosPdf['finicio'] = date("d-m-Y", strtotime($datosContrato['finicio']));
    $plantillaWord->setValue('inventario', $datosContrato['inventario']);
    $DatosPdf['inventario'] = $datosContrato['inventario'];
    if ($datosContrato['periodo'] == "mensual") {
        $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;
        $plantillaWord->setValue('importe', $total);
        $DatosPdf['importe'] = $total;
        $plantillaWord->setValue('pagoAnual', $total * 12);
        $DatosPdf['pagoAnual'] = $total * 12;
    } else {
        $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;
        $plantillaWord->setValue('importe', $total / 12);
        $DatosPdf['importe'] = $total / 12;
        $plantillaWord->setValue('pagoAnual', $total);
        $DatosPdf['pagoAnual'] = $total;
    }
    $fecha = explode("-", $datosContrato['finicio']);
    $mes = $base->query("SELECT nombre FROM meses where mes =" . $fecha[1]);
    $plantillaWord->setValue('mes', $mes[0][0]);
    $DatosPdf['mes'] = $mes[0][0];
    //INQUILINO
    $plantillaWord->setValue('direccionInquilino', $datosInquilino['direccion']);
    $DatosPdf['direccionInquilino'] = $datosInquilino['direccion'];
    $plantillaWord->setValue('correoInquilino', $datosInquilino['email']);
    $DatosPdf['emailInquilino'] = $datosInquilino['email'];
    $plantillaWord->setValue('nifInquilino', $datosInquilino['nif']);
    $DatosPdf['nifInquilino'] = $datosInquilino['nif'];
    $plantillaWord->setValue('nombreInquilino', $datosInquilino['nombre'] . " " . $datosInquilino['apellido1'] . " " . $datosInquilino['apellido2']);
    $DatosPdf['nombreInquilino'] = $datosInquilino['nombre'] . " " . $datosInquilino['apellido1'] . " " . $datosInquilino['apellido2'];
    $plantillaWord->setValue('telefonoInquilino', $datosInquilino['telefono']);
    $DatosPdf['telefonoInquilino'] = $datosInquilino['telefono'];

    //PROPIETARIO
    $plantillaWord->setValue('direccionPropietario', $datosPropietario['direccion']);
    $DatosPdf['direccionPropietario'] = $datosPropietario['direccion'];
    $plantillaWord->setValue('correoPropietario', $datosPropietario['email']);
    $DatosPdf['correoPropietario'] = $datosPropietario['direccion'];
    $plantillaWord->setValue('nifPropietario', $datosPropietario['nif']);
    $DatosPdf['nifPropietario'] = $datosPropietario['nif'];
    $plantillaWord->setValue('nombrePropietario', $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2']);
    $DatosPdf['nombrePropietario'] = $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2'];

    $plantillaWord->setValue('telefonoPropietario', $datosPropietario['telefono']);
    $DatosPdf['telefonoPropietario'] = $datosPropietario['telefono'];


    //VIVIENDA
    $plantillaWord->setValue('direccion', $datosVivienda['direccion']);
    $DatosPdf['direccion'] = $datosPropietario['direccion'];
    $plantillaWord->setValue('m2', $datosVivienda['superficie']);
    $DatosPdf['m2'] = $datosVivienda['superficie'];



    //CCC
    if (empty($datosContrato['ccc']) || is_null($datosContrato['ccc'])) {
        $plantillaWord->setValue('ccc', $datosPropietario['iban']);
        $DatosPdf['ccc'] = $datosVivienda['iban'];
    } else {
        $plantillaWord->setValue('ccc', $datosContrato['ccc']);
        $DatosPdf['ccc'] = $datosContrato['ccc'];
    }
    // Grabar
    $plantillaWord->saveAs('../files/contratoInquilino/contratoInquilino-' . $id . '.docx');
    $DatosPdf['referencia'] = $id;
    //echo "beni";
    //print_r($DatosPdf);
    crearPDF('contratoInquilino.html', $DatosPdf, "../files/contratoInquilino");

    //ENVIO A FIRMAFY
    //SOLICITUD TOKEN
    $datos['action'] = "login";
    $datos['usuario'] = 'infomorrinarealestate@gmail.com';
    $datos['password'] = 'Morrina2023.';
    $datosjson = json_encode($datos);

    // Este es el orden que tienes que seguir para llamar a la api --> $method, $apikey, $url, $data 
    $respuesta = callAPI('POST', "https://app.firmafy.com/ApplicationProgrammingInterface.php", $datosjson);
    $respArray = json_decode($respuesta, true);
    var_dump($respArray);
    $token = $respArray['data'];
    unset($datos);
    //SOLICITUD FIRMA
    $datos['action'] = "request";
    $datos['token'] = $token;
    $datos['id_show'] = "a6fe84ae7f9012454476ad79bcae14cd";
    //FIRMA 1
    $datos['signer'][0]['nombre'] = $datosPropietario['nombre'] . " " . $datosPropietario['apellido1'] . " " . $datosPropietario['apellido2'];;
    $datos['signer'][0]['nif'] = $datosPropietario['nif'];
    $datos['signer'][0]['cargo'] = 'Arrendador';
    $datos['signer'][0]['email'] = $datosPropietario['email'];
    $datos['signer'][0]['telefono'] = $datosPropietario['telefono'];
    $datos['signer'][0]['type_notifications'] = 'email,sms';
    //FIRMA 2
    $datos['signer'][1]['nombre'] = $datosInquilino['nombre'] . " " . $datosInquilino['apellido1'] . " " . $datosInquilino['apellido2'];
    $datos['signer'][1]['nif'] = $datosInquilino['nif'];
    $datos['signer'][1]['cargo'] = 'Inquilino';
    $datos['signer'][1]['email'] = $datosInquilino['email'];
    $datos['signer'][1]['telefono'] = $datosInquilino['telefono'];
    $datos['signer'][1]['type_notifications'] = 'email,sms';
    $datos['pdf_name'] = 'contrato';
    //PDF
    $pdf = file_get_contents('../files/contratoInquilino/' . $id . ".pdf");
    $data = base64_encode($pdf);

    $datos['pdf_base64'] = $data;
    $datosjson = json_encode($datos);


    echo callAPI('POST', "https://app.firmafy.com/ApplicationProgrammingInterface.php", $datosjson);


    echo $id;
}



//Nuevo contrato Inquilino
//  if(isset($_POST['nuevo-Contrato-Inquilino'])){
//     $datosContrato = $_POST;
//     $datosContrato['usuario'] = $_SESSION['usuario']['id'];
//     if($datosContrato['contratoPropietario'] == 'on'){
//         $datosContrato['contratoPropietario'] = '1';
//     }else{
//         $datosContrato['contratoPropietario'] = '0';
//     }
//     //$objetoContrato = new contratoInquilino();
//     //Add Nuevo Contrato
//     $id = $objetoContrato->nuevoContrato($datosContrato);


//     //$phpWord = new \PhpOffice\PhpWord\PhpWord();
//         //Carga PLantilla
//     $plantillaWord = new PhpOffice\PhpWord\TemplateProcessor('../files/plantillaContratoInquilino.docx');
//         // Cargo Datos
//     $base  = new BD();    
//     $datosContrato = $base->registroID("contratoUsuario", $id);
//     $DatosPdf = array_merge($datosContrato, $DatosPdf);
//     $datosPropietario = $base->registroID("tercero", $datosContrato['propietario_id']);
//     $DatosPdf = array_merge($datosPropietario, $DatosPdf);
//     $datosInquilino = $base->registroID("tercero", $datosContrato['inquilino_id']);
//     $DatosPdf = array_merge($datosInquilino, $DatosPdf);
//     $datosVivienda = $base->registroID("vivienda", $datosContrato['vivienda_id']);
//     $DatosPdf = array_merge($datosVivienda, $DatosPdf);
//     //campos a cambiar
//     // CONTRATO
//     //aval
//     if ($datosContrato['avalista'] == ""){
//         $plantillaWord->setValue('aval',"");
//         $DatosPdf['aval']= "";
//     }else{
//         $plantillaWord->setValue('aval',"En dicho contrato se denomina como avalista a D.Dña: ".$datosContrato['avalista']." siendo su DNI/CIF ".$datosContrato['cif_avalista']);
//         $DatosPdf['aval']= "En dicho contrato se denomina como avalista a D.Dña: ".$datosContrato['avalista']." siendo su DNI/CIF ".$datosContrato['cif_avalista'];
//     }
//     //representacion
//     if ($datosContrato['representante'] == ""){
//         $plantillaWord->setValue('representacion',"");
//         $DatosPdf['representacion']= "";
//     }else{
//         $plantillaWord->setValue('representacion',"La propiedad será representada en este contrato por D. ".$datosContrato['representante'].", teniendo el poder suficiente, con DNI/CIF ".$datosContrato['cif_representante']);
//         $DatosPdf['representacion']= "La propiedad será representada en este contrato por D. ".$datosContrato['representante'].", teniendo el poder suficiente, con DNI/CIF ".$datosContrato['cif_representante'];

//     }
//     $plantillaWord->setValue('incluye',$datosContrato['clausulaInc']);
//     $DatosPdf['incluye']=$datosContrato['clausulaInc'];
//     $plantillaWord->setValue('excluye',$datosContrato['clausulaExc']);
//     $DatosPdf['excluye']=$datosContrato['clausulaExc'];
//     $plantillaWord->setValue('finicio',date("d-m-Y", strtotime($datosContrato['finicio'])));
//     $DatosPdf['finicio']=date("d-m-Y", strtotime($datosContrato['finicio']));
//     $plantillaWord->setValue('inventario',$datosContrato['inventario']);
//     $DatosPdf['inventario']=strtotime($datosContrato['inventario']);

//     if($datosContrato['periodo'] == "mensual"){
//         $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;  
//         $plantillaWord->setValue('importe',$total);
//         $DatosPdf['importe']=$total;
//         $plantillaWord->setValue('pagoAnual',$total*12);
//         $DatosPdf['importe']=$total*12;
//     }else{
//         $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;  
//         $plantillaWord->setValue('importe',$total/12);
//         $DatosPdf['importe']=$total/12;
//         $plantillaWord->setValue('pagoAnual',$total);
//         $DatosPdf['pagoAnual']=$total;
//     }
//     $fecha = explode("-",$datosContrato['finicio']);
//     $mes = $base ->query("SELECT nombre FROM meses where mes =".$fecha[1]);
//     $plantillaWord->setValue('mes',$mes[0][0]);
//     $DatosPdf['mes']=$$mes[0][0];
//     //INQUILINO
//     $plantillaWord->setValue('direccionInquilino',$datosInquilino['direccion']);
//     $DatosPdf['direccionInquilino']=$datosInquilino['direccion'];
//     $plantillaWord->setValue('emailInquilino',$datosInquilino['email']);
//     $DatosPdf['emailInquilino']=$datosInquilino['email'];
//     $plantillaWord->setValue('nifInquilino',$datosInquilino['nif']);
//     $DatosPdf['nifInquilino']=$datosInquilino['nif'];
//     $plantillaWord->setValue('nombreInquilino',$datosInquilino['nombre']." ".$datosInquilino['apellido1']." ".$datosInquilino['apellido2']);
//     $DatosPdf['nombreInquilino']=$datosInquilino['nombre']." ".$datosInquilino['apellido1']." ".$datosInquilino['apellido2'];
//     $plantillaWord->setValue('telefonoInquilino',$datosInquilino['telefono']);
//     $DatosPdf['telefonoInquilino']=$datosInquilino['telefono'];
//     //PROPIETARIO
//     $plantillaWord->setValue('direccionPropietario',$datosPropietario['direccion']);
//     $DatosPdf['direccionPropietario']=$datosPropietario['direccion'];
//     $plantillaWord->setValue('correoPropietario',$datosPropietario['email']);
//     $DatosPdf['correoPropietario']=$datosPropietario['email'];
//     $plantillaWord->setValue('nifPropietario',$datosPropietario['nif']);
//     $DatosPdf['nifPropietario']=$datosPropietario['nif'];
//     $plantillaWord->setValue('nombrePropietario',$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2']);
//     $DatosPdf['nombrePropietario']=$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2'];
//     $plantillaWord->setValue('telefonoPropietario',$datosPropietario['telefono']);
//     $DatosPdf['telefonoPropietario']=$datosPropietario['telefono'];
//     //VIVIENDA
//     $plantillaWord->setValue('direccion',$datosVivienda['direccion']);
//     $DatosPdf['direccion']=$datosVivienda['direccion'];
//     $plantillaWord->setValue('m2',$datosVivienda['superficie']);
//     $DatosPdf['m2']=$datosVivienda['superficie'];
//        // Grabar


//     //CCC
//     if (empty($datosContrato['ccc']) || is_null($datosContrato['ccc']) ){
//         $plantillaWord->setValue('ccc',$datosPropietario['iban']);
//         $DatosPdf['ccc']=$datosVivienda['iban'];
//     }else{
//         $plantillaWord->setValue('ccc',$datosContrato['ccc']);
//         $DatosPdf['ccc']=$datosVivienda['ccc'];
//     }
//     $plantillaWord->saveAs('../files/contratoInquilino/contratoInquilino-'.$id.'.docx');
//     $DatosPdf['referencia']=$id;
//      crearPDF('plantilla/parte/contratoInquilino.html',$DatosPdf,"../files/contratoInquilino") ;
//        echo $id;
// }


//Listado Factura Propietario
if (isset($_POST['listadoFacturaInq'])) {
    // Cribar si hay viviendas o no para filtrar
    if (empty($_POST['vivienda_id'])) {
        $vivienda = "vacio";
    } else {
        $vivienda = $_POST['vivienda_id'];
    }

    // Cribar si hay propietarios o no para filtrar
    if (empty($_POST['propietario_id'])) {
        $propietario = "vacio";
    } else {
        $propietario = $_POST['vivienda_id'];
    }
    // Realizar Read
    $objetoContrato = new contratoInquilino();
    $listadoContrato = $objetoContrato->listarFactura($vivienda, $propietario);
    echo json_encode($listadoContrato);
};

//Nuevo factura Inquilino
if (isset($_POST['nueva-factura-Inquilino'])) {
    $datosFactura = $_POST;
    $datosFactura['usuario'] = $_SESSION['usuario']['id'];
    $objetoFactura = new contratoInquilino();
    //Añadimos Factura o Recibo
    $id = $objetoFactura->nuevaFactura($datosFactura);

    // Añadir Conta

    echo $id;
}

//Generar PDF Factura Inquilino
if (isset($_POST['pdfFacturaInq'])) {
    $Cliente = new BD();
    
    $datos = $Cliente->registroID('facturas', $_POST['factura_id']);
    $inquilino = $Cliente->selectMYSQL("inquilino_id", "contratoUsuario", "vigente = 1 AND vivienda_id = " . $datos['vivienda_id']);
    $datosInquilino = $Cliente->registroID('tercero', $inquilino[0][0]);
    //Preparación de datos
    $vivienda = $Cliente->selectMYSQL("direccion", "vivienda", " id =  " . $datos['vivienda_id']);
    $datos['viviendaDireccion'] = $vivienda[0][0];
    $fechaSalida = date_create_from_format('Y-m-d', $datos['fecha']);
    $datos['fechaDocumento'] = date_format($fechaSalida, 'd-m-Y');
    $datos['nombreInquilino'] = $datosInquilino['nombre'] . " " . $datosInquilino['apellido1'] . " " . $datosInquilino['apellido2'];
    $datos['direccionInquilino'] = $datosInquilino['direccion'];
    $datos['emailInquilino'] = $datosInquilino['email'];
    $datos['dniInquilino'] = $datosInquilino['nif'];
    $datos['bi'] = $datos['importe'] . " €";
     $datos['total'] = $datos['importe'] . " €";
    $datos['referencia'] = $datos['id'];
    // var_dump($datos);

    

    crearPDF('plantilla/rec-inquilino/plantillaRecibo.html', $datos, "../files/reciboInquilino");
    echo $datos['id'] . ".pdf";
};

//modificar factura Inquilinos
if (isset($_POST['modificarFacturaInquilino'])) {
    $datosFactura = $_POST;
    $objetoFactura = new contratoInquilino();
    //Modificar Factura
    $id = $objetoFactura->modificarFactura($datosFactura);
    echo $id;
};



//eliminar factura Inquilino

if (isset($_POST['elimFacturaInquilino'])) {
    $idFactura = $_POST['factura_id'];
    $objetoFactura = new contratoInquilino();
    //elimina Factura
    $objetoFactura->eliminaFactura($idFactura);
    echo "ok";
};


//INFORMES
//Lista Informes
if (isset($_POST['listadoInformes'])) {
    $base = new BD();
    // Cribar si hay viviendas o no para filtrar
    if (!empty($_POST['vivienda_id'])) {
        $vivienda = $_POST['vivienda_id'];
        $salida = $base->selectMYSQL("*", "informe", "vivienda_id=" . $vivienda);
    } else if (!empty($_POST['propietario_id'])) { //Si no hay Vivienda, cribamos por propietario.
        $propietario = $_POST['propietario_id'];
        $salida = $base->selectMYSQL("*", "informe", "propietario_id=" . $propietario);
    } else {
        $salida = $base->selectMYSQL("*", "informe", "id");
    }
    echo json_encode($salida);
};

// Crear PDF Informe
if (isset($_POST['pdfInforme'])) {
    $base = new BD();
    // INGRESAR DATOS
    $datos = generaDatosInforme($_POST['informe_id']);
    crearPDF('plantilla/informe/plantllaInforme.html', $datos, "../files/informes");
    echo $datos['id'] . ".pdf";
};

// Crear PDF PARTE
if (isset($_POST['pdfParte'])) {
    $base = new BD();

    // INGRESAR DATOS
    $rma = $base->registroID('mantenimiento', $_POST['mantenimiento']);
    $viviendaid = $base->registroID('vivienda', $rma['idVivienda']);
    $inquilinoId = $base->query("SELECT * FROM contratoUsuario WHERE vivienda_id ='" . $rma['idVivienda'] . "' AND vigente = 1");
    if (empty($inquilinoId[0]['inquilino_id']) || is_null($inquilinoId[0]['inquilino_id'])) {
        $datosParte = [
            'nombre' => 'PUERTA SEVILLA',
            'apellido1' => '',
            'apellido2' => '',
            'telefono' => '622782891',
        ];
    } else {
        $datosParte = $base->registroID('tercero', $inquilinoId[0]['inquilino_id']);
    }
    $datos['fecha'] = date("d-m-Y", strtotime($rma['fecha']));
    $datos['nombreInquilino'] = $datosParte['nombre'] . " " . $datosParte['apellido1'] . " " . $datosParte['apellido2'];
    $datos['direccionInquilino'] = $viviendaid['direccion'];
    $datos['emailInquilino'] = "";
    $datos['telefonoInquilino'] = $datosParte['telefono'];
    $datos['ref'] = $rma['ref'];
    $datos['concepto'] = $rma['concepto'];
    $datos['descripcion'] = $rma['descripcion'];
    $datos['referencia'] = $rma['id'];
    crearPDF('plantilla/parte/parte.html', $datos, "../files/partes");
    echo $rma['id'] . ".pdf";
};

//MENSAJERIA


//Recibir Chat
if (isset($_POST['chatID'])) {
    $basechat = new BDMensajeria();
    $base = new BD();
    if (empty($_POST['finicio']) || is_null($_POST['finicio'])) {
        $chat = $basechat->query("SELECT * from log where chat_id='34" . $_POST['telefono'] . "@c.us' order by fecha desc");
    } else {
        $chat = $basechat->query("SELECT * from log where chat_id='34" . $_POST['telefono'] . "@c.us' and fecha > '" . $_POST['finicio'] . "' order by fecha desc");
    }

    echo json_encode($chat);
};

// Recibir imagen perfil

if (isset($_POST['perfil'])) {
    $wsp = new Whatsapp();
    $chat_id = "34" . $_POST['telefono'] . "@c.us";
    $datosChat = $wsp->datosChat($chat_id);
    echo $datosChat['image'];
}

// Enviar mensaje

if (isset($_POST['enviarWSP'])) {
    $wsp = new Whatsapp();
    $datosChat = $wsp->envioMensaje($_POST['telefono'], $_POST['mensaje']);
    echo $datosChat;
}

// Pagar Recibo
if (isset($_POST['subeChat'])) {
    $tipo = $_POST['tipo'];
    $mensaje = $_POST['mensaje'];
    $idContabilidad = $_POST['contabilidad'];
    $vivienda = $_POST['vivienda'];
    $documento = new documento();
    $datos['vivienda'] = "";
    $datos['propietario'] = "";
    $datos['inquilino'] = "";
    $datos['gasto'] = $idContabilidad;
    $datos['rma'] = "";
    $datos['chat'] = "";
    $datos['nivel'] = "2";
    $datos['nombre'] = "Recibo";
    $datos['observaciones'] = "";
    $datos['usuario'] = $_SESSION['usuario']['tercero_id'];
    switch ($tipo) {
        case "image":
            $extension = '.jpg';
            $nuevo = $documento->nuevoDoc($datos, $extension);
            copy($mensaje, "../files/" . $nuevo . $extension);
            break;
        case "video":
            $extension = '.mp4';
            $nuevo = $documento->nuevoDoc($datos, $extension);
            copy($mensaje, "../files/" . $nuevo . $extension);
            break;
        case "ptt":
            $extension = '.ptt';
            $nuevo = $documento->nuevoDoc($datos, $extension);
            copy($mensaje, "../files/" . $nuevo . $extension);
            break;
        case 'document':
            $extension = '.pdf';
            $nuevo = $documento->nuevoDoc($datos, $extension);
            copy($mensaje, "../files/" . $nuevo . $extension);
            break;
        default:

            break;
    }

    $base = new BD();
    $importe = $base->consultaID("contabilidad", $idContabilidad, "importe");
    $base->modificaID("contabilidad", $idContabilidad, 'cantidadPagada', $importe);
    $base->modificaID("contabilidad", $idContabilidad, 'estado', '1');

    echo "ok";
}

if (isset($_REQUEST['pruebaPdf'])) {
    $datos['referencia'] = 'prueba';
    crearPDF('plantilla/parte/contratoInquilino.html', $datos, "../files/partes");
    echo 'plantilla/parte/contratoInquilino.html';
}

// Funcion solicitud de Token
if (isset($_REQUEST['solicitudToken'])) {

    $datos['action'] = "login";
    $datos['usuario'] = 'alozano@alrescate.com';
    $datos['password'] = 'Boliche-0064';
    $datosjson = json_encode($datos);

    // Este es el orden que tienes que seguir para llamar a la api --> $method, $apikey, $url, $data 
    echo callAPI('POST', '', "https://app.firmafy.com/ApplicationProgrammingInterface.php", $datosjson);
}

if (isset($_REQUEST['solicitudFirma'])) {

    $datos['action'] = "request";
    $datos['token'] = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE2NzM0NTYwNTEsImF1ZCI6IjdhNDE5ZWNhOTJlMmUyODRiYjMwYmM5MmQ5ZDUxNzgxNjYyZTk2ZDYiLCJkYXRhIjp7InVzZXIiOnsiaWQiOiIxMmRmY2Y5OGRiMGFhNGNmOTU2OWEzYWQ4YmQzY2MzNiIsInVzdWFyaW8iOiJhbG96YW5vQGFscmVzY2F0ZS5jb20iLCJwYXNzd29yZCI6IiIsIm5vbWJyZSI6IkFuZHJlcyBMb3phbm8gUmFtb3MiLCJ1c3Vhcmlvc0RuaSI6Ijc3OTM3MzQ5RCIsInVzdWFyaW9zTW9iaWxlIjoiKzM0NjM4OTgzMTI4IiwidXN1YXJpb3NFbWFpbCI6ImFsb3phbm9AYWxyZXNjYXRlLmNvbSIsInVzdWFyaW9zQXBwVmVyaWZ5IjoiMTg3MzE0IiwiYXBwX2N1c3RvbWVyc19pZGFwcF9jdXN0b21lcnMiOiIxNzUwNCIsInVzdWFyaW9zSWRTaG93IjoiMTJkZmNmOThkYjBhYTRjZjk1NjlhM2FkOGJkM2NjMzYiLCJ1c3Vhcmlvc1N0YXR1cyI6IjEiLCJ1bHRpbW9Vc29BcGkiOm51bGwsInVzdWFyaW9zQXBwUGVybWlzb3MiOiIxIiwidXN1YXJpb3NBcHBOaXZlbCI6bnVsbCwidXN1YXJpb3NSZWNvdmVyVG9rZW4iOiJleUowZVhBaU9pSktWMVFpTENKaGJHY2lPaUpJVXpJMU5pSjkuZXlKbGVIQWlPakV3TWpBM05EQTVORGc1T0N3aVlYVmtJam9pWW1RM09XSmxaVFk0WVRnMU5UVTBNemhrT0RobVptRmlZelV4TnpBMFpUVmhPREkzTkdVMlpDSXNJbVJoZEdFaU9uc2lhV1JoY0hCZlkzVnpkRzl0WlhKeklqb3hOelV3TkN3aWJtOXRZbkpsSWpvaVFXNWtjbVZ6SUV4dmVtRnVieUJTWVcxdmN5SXNJbVJ1YVY5MWMyVnlJam9pTnpjNU16Y3pORGxFSWl3aWRYTjFZWEpwYnlJNkltRnNiM3BoYm05QVlXeHlaWE5qWVhSbExtTnZiU0lzSW5CbGNtMXBjMjhpT2lJeElpd2lkWE4xWVhKcGIzTlRkR0YwZFhNaU9qRXNJblZ6WlhKZmJHRnVaM1ZoWjJVaU9pSkZVeUlzSW0xaGFXeGZibTkwYVdacFkyRjBhVzl1SWpwMGNuVmxMQ0p3YUc5dVpTSTZJall6T0RrNE16RXlPQ0o5ZlEucTFjTWVhT21kZ09iREt3cGk3akQ4a09oMmNiMjlwUTByTzA2cW1sZ1lISSIsInVzdWFyaW9zQWNjZXNzVG9rZW4iOiIiLCJ1c2VyX2xhbmd1YWdlIjoiRVMiLCJpZHVzZXJfZHB0byI6bnVsbCwiY3VzdG9tZXIiOiI3ZTc4ODQ3ZmQ4ZmQ0ZTYzMGViMDc2NzBiMTAyMzRlZiIsInBlcm1pc3Npb25zIjpbXSwicmVhbF9pZCI6IjE5OTg4Iiwic3RhdHVzIjp0cnVlLCJlcnJvciI6IiIsInBlcm1pc29fYXBpIjpudWxsfX19.3MDZ0YQev5zq-RwJI3CJJRB-GFq1HD4g96MTv7wfhRY";
    $datos['id_show'] = "7e78847fd8fd4e630eb07670b10234ef";
    //Trabajador
    $datos['signer'][0]['nombre'] = "Andrés";
    $datos['signer'][0]['nif'] = '77937349D';
    $datos['signer'][0]['cargo'] = 'trabajador';
    $datos['signer'][0]['email'] = 'alozano@alrescate.com';
    $datos['signer'][0]['telefono'] = 638983128;
    $datos['signer'][0]['type_notifications'] = 'sms';
    //Responsable
    $datos['signer'][1]['nombre'] = "Benito";
    $datos['signer'][1]['nif'] = '77937349D';
    $datos['signer'][1]['cargo'] = 'Responsable';
    $datos['signer'][1]['email'] = 'bbarrios@alrescate.com';
    $datos['signer'][1]['telefono'] = 650926309;
    $datos['signer'][1]['empresa'] = 'alrescate';
    $datos['signer'][1]['cif'] = 'B11111111';
    $datos['signer'][1]['type_notifications'] = 'sms';
    $datos['pdf_name'] = 'contrato';

    $pdf = file_get_contents('../files/contratoInquilino/907.pdf');
    $data = base64_encode($pdf);

    $datos['pdf_base64'] = $data;
    $datosjson = json_encode($datos);


    echo callAPI('POST', '', "https://app.firmafy.com/ApplicationProgrammingInterface.php", $datosjson);
}

if (isset($_REQUEST['SolicitudEstadoFirma'])) {

    $datos['action'] = "webhook";
    $datos['id_show'] = "7e78847fd8fd4e630eb07670b10234ef";
    $datos['token'] = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE2NzM0NTYwNTEsImF1ZCI6IjdhNDE5ZWNhOTJlMmUyODRiYjMwYmM5MmQ5ZDUxNzgxNjYyZTk2ZDYiLCJkYXRhIjp7InVzZXIiOnsiaWQiOiIxMmRmY2Y5OGRiMGFhNGNmOTU2OWEzYWQ4YmQzY2MzNiIsInVzdWFyaW8iOiJhbG96YW5vQGFscmVzY2F0ZS5jb20iLCJwYXNzd29yZCI6IiIsIm5vbWJyZSI6IkFuZHJlcyBMb3phbm8gUmFtb3MiLCJ1c3Vhcmlvc0RuaSI6Ijc3OTM3MzQ5RCIsInVzdWFyaW9zTW9iaWxlIjoiKzM0NjM4OTgzMTI4IiwidXN1YXJpb3NFbWFpbCI6ImFsb3phbm9AYWxyZXNjYXRlLmNvbSIsInVzdWFyaW9zQXBwVmVyaWZ5IjoiMTg3MzE0IiwiYXBwX2N1c3RvbWVyc19pZGFwcF9jdXN0b21lcnMiOiIxNzUwNCIsInVzdWFyaW9zSWRTaG93IjoiMTJkZmNmOThkYjBhYTRjZjk1NjlhM2FkOGJkM2NjMzYiLCJ1c3Vhcmlvc1N0YXR1cyI6IjEiLCJ1bHRpbW9Vc29BcGkiOm51bGwsInVzdWFyaW9zQXBwUGVybWlzb3MiOiIxIiwidXN1YXJpb3NBcHBOaXZlbCI6bnVsbCwidXN1YXJpb3NSZWNvdmVyVG9rZW4iOiJleUowZVhBaU9pSktWMVFpTENKaGJHY2lPaUpJVXpJMU5pSjkuZXlKbGVIQWlPakV3TWpBM05EQTVORGc1T0N3aVlYVmtJam9pWW1RM09XSmxaVFk0WVRnMU5UVTBNemhrT0RobVptRmlZelV4TnpBMFpUVmhPREkzTkdVMlpDSXNJbVJoZEdFaU9uc2lhV1JoY0hCZlkzVnpkRzl0WlhKeklqb3hOelV3TkN3aWJtOXRZbkpsSWpvaVFXNWtjbVZ6SUV4dmVtRnVieUJTWVcxdmN5SXNJbVJ1YVY5MWMyVnlJam9pTnpjNU16Y3pORGxFSWl3aWRYTjFZWEpwYnlJNkltRnNiM3BoYm05QVlXeHlaWE5qWVhSbExtTnZiU0lzSW5CbGNtMXBjMjhpT2lJeElpd2lkWE4xWVhKcGIzTlRkR0YwZFhNaU9qRXNJblZ6WlhKZmJHRnVaM1ZoWjJVaU9pSkZVeUlzSW0xaGFXeGZibTkwYVdacFkyRjBhVzl1SWpwMGNuVmxMQ0p3YUc5dVpTSTZJall6T0RrNE16RXlPQ0o5ZlEucTFjTWVhT21kZ09iREt3cGk3akQ4a09oMmNiMjlwUTByTzA2cW1sZ1lISSIsInVzdWFyaW9zQWNjZXNzVG9rZW4iOiIiLCJ1c2VyX2xhbmd1YWdlIjoiRVMiLCJpZHVzZXJfZHB0byI6bnVsbCwiY3VzdG9tZXIiOiI3ZTc4ODQ3ZmQ4ZmQ0ZTYzMGViMDc2NzBiMTAyMzRlZiIsInBlcm1pc3Npb25zIjpbXSwicmVhbF9pZCI6IjE5OTg4Iiwic3RhdHVzIjp0cnVlLCJlcnJvciI6IiIsInBlcm1pc29fYXBpIjpudWxsfX19.3MDZ0YQev5zq-RwJI3CJJRB-GFq1HD4g96MTv7wfhRY";
    $datos['type'] = 1;
    $datos['method'] = 2;
    $datos['url_webhook'] = '../files/contratoInquilino/';

    $datosjson = json_encode($datos);
    echo callAPI('POST', '', "https://app.firmafy.com/ApplicationProgrammingInterface.php", $datosjson);
}


if (isset($_REQUEST['Webhook'])) {

    $entityBody = file_get_contents('php://input');
    $messages = json_decode(utf8_encode($entityBody));
    var_dump($entityBody);
    if (json_last_error()) {
        $warning = "JSON parsing error: " . json_last_error();
        print $warning;
        error_log($warning);
        return;
    }
    foreach ($messages as &$message) {
        if ($message->{'type'} === 'RECEIVED') {
            printf(
                "Message received from [%s] ID [%s] body [%s]",
                $message->{'from'},
                $message->{'id'},
                $message->{'body'}
            );
        } else if ($message->{'type'} === 'SENT') {
            printf(
                "Message sent to [%s] ID [%s] body [%s]",
                $message->{'to'},
                $message->{'id'},
                $message->{'body'}
            );
        }
    }
}

if (isset($_REQUEST['docuFiltro'])) {

    //función que descodifica una array
    //json_decode($_POST["filtro"]);
    //Objeto donde se guardan la busqueda
    $busqueda[0]['fk_tipo'] = 'fk_propietario';
    $busqueda[0]['fk_id'] = 185;
    $busqueda[1]['fk_tipo'] = 'fk_mantenimiento';
    $busqueda[1]['fk_id'] = 71;
    //var $busqueda = $_POST["filtro"];

    //array donde se recogen las viviendas

    //array que guarda las consultas de la salida 

    $base = new BD();
    //$buss = variable temporalen foreach

    //Buscar todas las viviendas asociadas y crear filtro para la salida
    foreach ($busqueda as $bus) {

        switch ($bus['fk_tipo']) {

                //Si tiene Foreign key de contabilidad entra
            case 'fk_contabilidad':

                //buscar las viviendas
                $array = $base->query("SELECT contabilidad.idVivienda FROM `contabilidad` WHERE contabilidad.id = '" . $bus['fk_id'] . "' ;");
                $vivienda[] = $array[0][0];
                //filtro
                $filtros[] = 'fk_contabilidad';
                break;

                //Si tiene Foreign key de propietario entra en el switch
            case 'fk_propietario':

                //Realizamos la consulta en SQL 
                $array = $base->query("SELECT vivienda.id FROM `vivienda` WHERE vivienda.propietario_id = '" . $bus['fk_id'] . "' ;");
                foreach ($array as $linea) {

                    $vivienda[] = $linea[0][0];
                }
                $filtros[] = 'fk_propietario';

                break;
            case 'fk_mantenimiento':

                $array = $base->query("SELECT mantenimiento.idVivienda FROM `mantenimiento` WHERE mantenimiento.id = '" . $bus['fk_id'] . "' ;");
                $vivienda[] = $array[0][0];
                $filtros[] = 'fk_mantenimiento';
                break;

            case 'fk_inquilino':

                $array = $base->query("SELECT tercero.id FROM `tercero` WHERE tercero.id = '" . $bus['fk_id'] . "' ;");
                $vivienda[] = $array[0][0];
                $filtros[] = 'fk_inquilino';
                break;

            case 'fk_vivienda':

                $array = $base->query("SELECT vivienda.id FROM `vivienda` WHERE vivienda.id = '" . $bus['fk_id'] . "' ;");
                $vivienda[] = $array[0][0];
                $filtros[] = 'fk_vivienda';
                break;
        }
    }

    //vamos a eliminar duplicados 
    $vivienda = array_unique($vivienda);
    //funcion que ordena las array de menos a mayor
    asort($vivienda);
    //echo json_encode($vivienda);
    var_dump($vivienda);

    //recorremos vivienda por filtros
    foreach ($vivienda as $bus) {

        //Salida propietario

        //1.Tenemos en el filtro un fk_propietario?

        if (!array_search('fk_propietario', $filtros)) {
            //vamos a añadir todos los propietarios de las viviendas del Array Viviendas
            //Creamos el sql
            $sql = 'select tercero.id, 
                   concat(tercero.nombre," ",tercero.apellido1," ",tercero.apellido2) as nombre, 
                   tercero.telefono
                   FROM vivienda
                   LEFT JOIN tercero ON tercero.id = vivienda.propietario_id
                   WHERE vivienda.id =' . $vivienda[0];
            for ($i = 1; $i < count($vivienda); $i++) {
                $sql .= " or vivienda.id=" . $vivienda[$i];
            }

            $salida['prop'] = $base->query($sql);
        } else {
            $sql = 'select tercero.id, 
           concat(tercero.nombre," ",tercero.apellido1," ",tercero.apellido2) as nombre, 
           tercero.telefono
           FROM tercero 
           LEFT JOIN vivienda on vivienda.propietario_id = tercero.id
           where tercero.id =' . $vivienda[0];
            $salida['prop'] = $base->query($sql);
        }
        //2. Tenemos un fk_vivienda?
        if (!array_search('fk_vivienda', $filtros)) {

            $sql = 'SELECT vivienda.direccion ,vivienda.id FROM vivienda WHERE vivienda.id =' . $vivienda[0];

            for ($i = 1; $i < count($vivienda); $i++) {

                $sql .= " or vivienda.id=" . $vivienda[$i];
            }

            $salida['viv'] = $base->query($sql);
        } else {

            $sql = 'SELECT vivienda.direccion ,vivienda.id FROM vivienda WHERE vivienda.id =' . $vivienda[0];

            $salida['viv'] = $base->query($sql);
        }

        //3. tenemos fk_inquilino?
        if (!array_search('fk_inquilino', $filtros)) {

            $sql = 'SELECT tercero.id, 
            concat(tercero.nombre," ",tercero.apellido1," ",tercero.apellido2) as nombre,
            tercero.telefono 
            FROM tercero 
            LEFT JOIN contratoUsuario on contratoUsuario.inquilino_id = tercero.id
            WHERE contratoUsuario.vigente = 1 and contratoUsuario.vivienda_id = ' . $vivienda[0];

            for ($i = 1; $i < count($vivienda); $i++) {

                $sql .= " or contratoUsuario.vivienda_id=" . $vivienda[$i];
            }

            $salida['inq'] = $base->query($sql);
        } else {

            $sql = 'SELECT tercero.id, 
            concat(tercero.nombre," ",tercero.apellido1," ",tercero.apellido2) as nombre,
            tercero.telefono 
            FROM tercero 
            LEFT JOIN contratoUsuario on contratoUsuario.inquilino_id = tercero.id
            WHERE contratoUsuario.vigente = 1 and contratoUsuario.vivienda_id = ' . $vivienda[0];

            $salida['inq'] = $base->query($sql);
        }

        //3. tenemos fk_mantenimiento?

        if (!array_search('fk_mantenimiento', $filtros)) {

            $sql = 'SELECT mantenimiento.concepto,mantenimiento.descripcion,vivienda.direccion
            FROM mantenimiento 
            LEFT JOIN vivienda on vivienda.id = mantenimiento.idVivienda
            WHERE idVivienda =' . $vivienda[0];


            for ($i = 1; $i < count($vivienda); $i++) {

                $sql .= " or idVivienda=" . $vivienda[$i];
            }

            $salida['mante'] = $base->query($sql);
        } else {

            $sql = 'SELECT mantenimiento.concepto,mantenimiento.descripcion,mantenimiento.id 
            FROM mantenimiento WHERE idVivienda =' . $vivienda[0];

            $salida['mante'] = $base->query($sql);
        }

        //5. tenemos fk_contabilidad?

        if (!array_search('fk_contabilidad', $filtros)) {

            $sql = 'SELECT contabilidad.id, contabilidad.descripcion,vivienda.direccion
            FROM contabilidad 
            LEFT JOIN vivienda on vivienda.id = contabilidad.idVivienda
            WHERE idVivienda =' . $vivienda[0];


            for ($i = 1; $i < count($vivienda); $i++) {

                $sql .= " or idVivienda=" . $vivienda[$i];
            }

            $salida['contabilidad'] = $base->query($sql);
        } else {

            $sql = 'SELECT contabilidad.id, contabilidad.descripcion,vivienda.direccion
            FROM contabilidad 
            LEFT JOIN vivienda on vivienda.id = contabilidad.idVivienda
            WHERE idVivienda =' . $vivienda[0];

            $salida['mante'] = $base->query($sql);
        }
    }

    echo json_encode($salida);
}

if (isset($_REQUEST['treeDoc'])) {
    $base = new BD();
    //listado Viviendas
    $viviendas = $base->query("select * from vivienda");
    //recorremos viviendas
    $salida = [];
    foreach ($viviendas as $vivienda) {
        $salida['viviendas'][$vivienda['id']] = $vivienda;
        //ver si hay categoria
        // $categoria = $base->query("SELECT doc_categoria.* FROM doc_categoria LEFT JOIN documento ON documento.fk_categoria = doc_categoria.ID where documento.fk_vivienda ='".$vivienda['id']."'");
        // $salida['viviendas']['id']['categorias'] =$categoria; 
        // //Propietario
        $propietario = $base->query("select id,concat(nombre,' ',apellido1,' ',apellido2) as 'nombre' from tercero where id = '" . $vivienda['propietario_id'] . "'");
        // //ver si tiene categoria
        // //ver si hay categoria
        // $categoria = $base->query("SELECT doc_categoria.* FROM doc_categoria LEFT JOIN documento ON documento.fk_categoria = doc_categoria.ID where documento.fk_propietario ='".$vivienda['propietario_id']."'");
        $salida['viviendas'][$vivienda['id']]['propietario'] = $propietario[0];
        // $salida['viviendas']['id']['propietario']['categorias'] =$categoria;
        // //Inquilinos
        // $inquilinos = $base->query("select id,concat(nombre,' ',apellido1,' ',apellido2) as 'nombre' from tercero left join contratoUsuario on contratoUsuario.inquilino_id = tercero.id where vivienda_id ='".$vivienda['id']."'");
        // $salida['viviendas']['id']['inquilinos'] = $inquilinos;
    }

    echo json_encode($salida);
}

if (isset($_REQUEST['crearParteApp'])) {
    //echo "hola";
    $docObjeto = new documento();
    //var_dump($_FILES);
    $datos = $_POST;
    //var_dump($_POST);
    $base = new BD();
    //HORA FIN
    //$datos['hfin'] = date("H:m");

    //DATOS FIRMA
    if (empty($datos['firma'])) {
        $datos['firma'] = "https://puertasevillainmobiliaria.online/img/firma-correo.png";
    }
    //REF MTO
    $ano = date("Y");
    $ultRef = $base->query("SELECT CAST(SUBSTRING_INDEX(ref, ' /', 1) AS SIGNED) AS ref FROM mantenimiento WHERE RIGHT(ref, 4) = '" . $ano . "' ORDER BY CAST(SUBSTRING_INDEX(ref, ' /', 1) AS SIGNED) DESC LIMIT 1");
    // $ultRef = $base->query("SELECT CAST(SUBSTRING_INDEX(ref,' /', 1) AS INTEGER)  as ref FROM mantenimiento WHERE RIGHT(ref,4) = '" . $ano . "' ORDER BY CAST(SUBSTRING_INDEX(ref,' /', 1) AS INTEGER) DESC LIMIT 1");
    $refAnt = intval($ultRef[0]['ref']);
    $datos['ref'] = ($refAnt + 1) . " /" . $ano;

    // INGRESAR DATOS
    if (empty($datos['mtoId'])) {
        //echo $datos['vivSelect'];
        //Creamos mto
        $keys = [
            'fecha',
            'ref',
            'tipo',
            'forma',
            'concepto',
            'descripcion',
            'estado',
            'facturado',
            'observaciones',
            'idVivienda',
            'actuacion',
            'creador_id'
        ];
        $valores = [
            $datos['fecha'],
            $datos['ref'],
            $datos['tipoSelect'],
            $datos['formaSelect'],
            "",
            "",
            0,
            0,
            "",
            $datos['vivSelect'],
            "",
            99
        ];
        $datos['mtoId'] = $base->nuevoRegistro("mantenimiento", $keys, $valores);
    }

    $rma = $base->registroID('mantenimiento', $datos['mtoId']);
    //HORAS
    $keys = ['mto_id', 'hinicio', 'hfin', 'fecha'];
    $valores = [$datos['mtoId'], $datos['hinicio'], $datos['hfin'], $datos['fecha']];
    $horas = $base->nuevoRegistro("horasMto", $keys, $valores);

    //total Horas 
    $horas = $base->query("select * from horasMto where mto_id=" . $datos['mtoId']);
    $datos['tablaHoras'] = '<table><tr><th>Fecha</th><th>Hora inicio</th><th>Hora fin</th></tr>';
    foreach ($horas as $hora) {
        $datos['tablaHoras'] .= '<tr><td>' . $hora['fecha'] . '</td><td>' . $hora['hinicio'] . '</td><td>' . $hora['hfin'] . '</td></tr>';
    }
    $datos['tablaHoras'] .= '</table>';
    $viviendaid = $base->registroID('vivienda', $rma['idVivienda']);
    $inquilinoId = $base->query("SELECT * FROM contratoUsuario WHERE vivienda_id ='" . $rma['idVivienda'] . "' AND vigente = 1");
    if (empty($inquilinoId[0]['inquilino_id']) || is_null($inquilinoId[0]['inquilino_id'])) {
        $datosParte = [
            'nombre' => 'PUERTA SEVILLA',
            'apellido1' => '',
            'apellido2' => '',
            'telefono' => '622782891',
        ];
    } else {
        $datosParte = $base->registroID('tercero', $inquilinoId[0]['inquilino_id']);
    }

    //VUELCO DE DATOS
    $datos['nombreInquilino'] = $datosParte['nombre'] . " " . $datosParte['apellido1'] . " " . $datosParte['apellido2'];
    $datos['direccionInquilino'] = $viviendaid['direccion'];
    $datos['emailInquilino'] = "";
    $datos['telefonoInquilino'] = $datosParte['telefono'];
    $datos['ref'] = $rma['ref'];
    $datos['referencia'] = $datos['fecha'] . "-" . $rma['id'] . "App";

    //CIERRA PARTE
    if ($datos['terminado'] == "ok") {
        $modifica = $base->modificaID("mantenimiento", $datos['mtoId'], "estado", 3);
    }


    if ($datos['formaSelect'] != 'Entrada/Salida') {
        $plantilla = 'plantilla/parte/parteAppMto.html';
        //FOTOS
        $fotosPlantilla = "";
        foreach ($_FILES as $file) {
            $fichero = explode(".", $file['name']); //dividimos nombre y extension
            $numExtension = count($fichero) - 1; // por si el archivo tienes varios puntos.
            //GENERAMOS DOC EN SQL
            //datos que necesita el método
            $doc['rma'] = $datos['mtoId'];
            $doc['vivienda'] = $datos['vivSelect'];
            $doc['nombre'] = $file['name'];
            $idDoc = $docObjeto->nuevoDoc($doc, $fichero[$numExtension]);
            // }
            //subimos fichero
            if (move_uploaded_file($file["tmp_name"], "../files/$idDoc." . $fichero[$numExtension])) {
                //SE SUBE Y SE AÑADE A LA PLANTILLA
                // $fotosPlantilla .= "<img src='../files/$idDoc.".$fichero[$numExtension]."' width=200px /> ";
            } else {
                //OCURRE ERROR Y SE ELIMINA DEL DOC
                $borra = $docObjeto->borrar($id);
            }
        }
        $fotosLink = $base->query("select concat(id,'.',extension) as 'link' from documento where  (extension='jpg' or extension='png') and fk_rma=" . $rma['id']);
        $salidaFoto = "";
        foreach ($fotosLink as $foto) {
            $salidaFoto .= "<img src='../files/" . $foto['link'] . "' width=200px /> ";
        }
        $datos['fotos'] = $salidaFoto;
    } else {
        $plantilla = 'plantilla/parte/parteES.html';
        //var_dump($datos);
        //FOTOS
        foreach ($_FILES as $key => $file) {
            //echo $key;
            $fichero = explode(".", $file['name']); //dividimos nombre y extension
            $numExtension = count($fichero) - 1; // por si el archivo tienes varios puntos.
            //GENERAMOS DOC EN SQL
            //datos que necesita el método
            $doc['rma'] = $datos['mtoId'];
            $doc['vivienda'] = $datos['vivSelect'];
            $doc['nombre'] = $file['name'];
            $idDoc = $docObjeto->nuevoDoc($doc, $fichero[$numExtension]);
            // }
            //subimos fichero
            $datos['fotosGeneral'] = "";
            $datos['fotosSalon'] = "";
            $datos['fotosCocina'] = "";
            $datos['fotosAseo'] = "";
            $datos['fotosHabit'] = "";
            $datos['fotosExtra'] = "";
            if (move_uploaded_file($file["tmp_name"], "../files/$idDoc." . $fichero[$numExtension])) {
                //SE SUBE Y SE AÑADE A LA PLANTILLA
                $tipo = substr($key, 0, 3);
                switch ($tipo) {
                    case "FGE":
                        $datos['fotosGeneral'] .= "<img src='../files/$idDoc." . $fichero[$numExtension] . "' width=200px /> ";
                        break;
                    case "SAL":
                        $datos['fotosSalon'] .= "<img src='../files/$idDoc." . $fichero[$numExtension] . "' width=200px /> ";
                        break;
                    case "COC":
                        $datos['fotosCocina'] .= "<img src='../files/$idDoc." . $fichero[$numExtension] . "' width=200px /> ";
                        break;
                    case "ASE":
                        $datos['fotosAseo'] .= "<img src='../files/$idDoc." . $fichero[$numExtension] . "' width=200px /> ";
                        break;
                    case "HAB":
                        $datos['fotosHabit'] .= "<img src='../files/$idDoc." . $fichero[$numExtension] . "' width=200px /> ";
                        break;
                    case "EXT":
                        $datos['fotosExtra'] .= "<img src='../files/$idDoc." . $fichero[$numExtension] . "' width=200px /> ";
                        break;
                }
                // $fotosPlantilla .= "<img src='../files/$idDoc.".$fichero[$numExtension]."' width=200px /> ";
            } else {
                //OCURRE ERROR Y SE ELIMINA DEL DOC
                $borra = $docObjeto->borrar($id);
            }
        }
        //CIERRA PARTE
        //$modifica = $base->modificaID("mantenimiento", $datos['mtoId'], "estado", 1);
    }
    //ACTUALIZAR DATOS
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'actuacion', $datos['actuacion']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'firma', $datos['firma']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'firmante', $datos['firmante']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'descripcion', $datos['descripcion']);

    crearPDF($plantilla, $datos, "../files");
    //AÑADIMOS AL GESTOR DOCUMENTAL
    $doc['rma'] = $datos['mtoId'];
    $doc['vivienda'] = $datos['vivSelect'];
    $doc['nombre'] = $datos['referencia'] . ".pdf";
    $idDoc = $docObjeto->nuevoDoc($doc, "pdf");

    copy("../files/" . $datos['referencia'] . ".pdf", "../files/" . $idDoc . ".pdf");
    echo $datos['referencia'] . ".pdf";
}

if (isset($_REQUEST['listaPictures'])) {
    $mtoId = $_REQUEST['mtoId'];
    $base = new BD();
    $links = $base->query("select concat(id,'.',extension) as 'link' from documento where  (extension='jpg' or extension='png') and fk_rma=" . $mtoId);
    echo json_encode($links);
}

if (isset($_REQUEST['firmarDoc'])) {
    //  var_dump($_REQUEST);
    echo "ok";

    $desc = $_REQUEST['descripcion'];
    $viv = $_REQUEST['vivienda_id'];
    $datosFirmas = json_decode($_REQUEST['datos']);
    $pdf = new PDFMerger();
    $cont = 0;
    foreach ($_FILES['docsFirma']['tmp_name'] as $file) {
        if (move_uploaded_file($file, "../files/$cont.pdf")) {
            $pdf->addPDF("../files/" . $cont . ".pdf", 'all', 'vertical');
        }
        $cont++;
    }
    //CREAR DOC      
    $doc['vivienda'] = $viv;
    $doc['nombre'] = $desc;
    $idDoc = $docObjeto->nuevoDoc($doc, "pdf");
    //FUSION PDF
    $pdf->merge('file', '../files/' . $idDoc . '.pdf');
    //INSERTAR EN TABLA
    $keys = ['fecha', 'vivienda_id', 'descripcion', 'fk_doc'];
    $valores = [date('Y-m-d'), $viv, $desc, $idDoc];
    $reg = $base->nuevoRegistro("firma", $keys, $valores);
    //ENVIAR FIRMA
    //recogerDatos
    //Contrato
    $idContrato = ($base->query("SELECT MAX(contratoUsuario.id) AS 'idContrato' FROM contratoUsuario WHERE contratoUsuario.vigente = 1 AND contratoUsuario.vivienda_id =" . $viv))[0][0];
    $firmantes = $datosFirmas;
    envioFirma($firmantes, $idDoc, $reg);
}

if (isset($_POST['addObs'])) {
    $keys = ['fecha', 'contacto', 'texto', 'vivienda_id'];
    $valores = [date("Y-m-d"), $_POST['contacto'], $_POST['texto'], $_POST['vivienda_id']];
    $registro = $base->nuevoRegistro("obs", $keys, $valores);
}


if (isset($_REQUEST['valorarParteApp'])) {
    $docObjeto = new documento();
    $datos = $_POST;
    // var_dump($datos);


    //DATOS FIRMA
    if (empty($datos['firma'])) {
        $datos['firma'] = "https://puertasevillainmobiliaria.online/img/firma-correo.png";
    }


    $rma = $base->registroID('mantenimiento', $datos['mtoId']);

    // //CIERRA PARTE
    if ($datos['terminado'] == "ok") {
        $modifica = $base->modificaID("mantenimiento", $datos['mtoId'], "estado", 3);
    }

    $viviendaid = $base->registroID('vivienda', $rma['idVivienda']);
    $inquilinoId = $base->query("SELECT * FROM contratoUsuario WHERE vivienda_id ='" . $rma['idVivienda'] . "' AND vigente = 1");
    if (empty($inquilinoId[0]['inquilino_id']) || is_null($inquilinoId[0]['inquilino_id'])) {
        $datosParte = [
            'nombre' => 'PUERTA SEVILLA',
            'apellido1' => '',
            'apellido2' => '',
            'telefono' => '622782891',
        ];
    } else {
        $datosParte = $base->registroID('tercero', $inquilinoId[0]['inquilino_id']);
    }

    //total Horas 
    $horas = $base->query("select * from horasMto where mto_id=" . $datos['mtoId']);
    $datos['tablaHoras'] = '<table><tr><th>Fecha</th><th>Hora inicio</th><th>Hora fin</th></tr>';
    foreach ($horas as $hora) {
        $datos['tablaHoras'] .= '<tr><td>' . $hora['fecha'] . '</td><td>' . $hora['hinicio'] . '</td><td>' . $hora['hfin'] . '</td></tr>';
    }
    $datos['tablaHoras'] .= '</table>';

    //VUELCO DE DATOS
    $datos['nombreInquilino'] = $datosParte['nombre'] . " " . $datosParte['apellido1'] . " " . $datosParte['apellido2'];
    $datos['direccionInquilino'] = $viviendaid['direccion'];
    $datos['emailInquilino'] = "";
    $datos['telefonoInquilino'] = $datosParte['telefono'];
    $datos['ref'] = $rma['ref'];
    $datos['referencia'] = $datos['fecha'] . "-" . $rma['id'] . "App";


    // if ($datos['formaSelect'] != 'entrada/salida') {
    //     $plantilla = 'plantilla/parte/parteAppMtoValorado.html';
    //     //FOTOS
    //     $fotosPlantilla = "";
    //     foreach ($_FILES as $file) {
    //         $fichero = explode(".", $file['name']); //dividimos nombre y extension
    //         $numExtension = count($fichero) - 1; // por si el archivo tienes varios puntos.
    //         //GENERAMOS DOC EN SQL
    //         //datos que necesita el método
    //         $doc['rma'] = $datos['mtoId'];
    //         $doc['vivienda'] = $datos['vivSelect'];
    //         $doc['nombre'] = $file['name'];
    //         $idDoc = $docObjeto->nuevoDoc($doc, $fichero[$numExtension]);
    //         // }
    //         //subimos fichero
    //         if (move_uploaded_file($file["tmp_name"], "../files/$idDoc." . $fichero[$numExtension])) {
    //             //SE SUBE Y SE AÑADE A LA PLANTILLA
    //             // $fotosPlantilla .= "<img src='../files/$idDoc.".$fichero[$numExtension]."' width=200px /> ";
    //         } else {
    //             //OCURRE ERROR Y SE ELIMINA DEL DOC
    //             $borra = $docObjeto->borrar($id);
    //         }
    //     }
    //     $fotosLink = $base->query("select concat(id,'.',extension) as 'link' from documento where  (extension='jpg' or extension='png') and fk_rma=" . $rma['id']);
    //     $salidaFoto = "";
    //     foreach ($fotosLink as $foto) {
    //         $salidaFoto .= "<img src='../files/" . $foto['link'] . "' width=200px /> ";
    //     }
    //     $datos['fotos'] = $salidaFoto;
    // }
    //ACTUALIZAR DATOS
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'actuacion', $datos['actuacion']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'firma', $datos['firma']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'firmante', $datos['firmante']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'descripcion', $datos['descripcion']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'importe', $datos['venta']);

    //VALORACIÓN
    //1 eliminar todas las líneas
    $elimina = $base->query("DELETE FROM coste WHERE fk_mto=" . $datos['mtoId']);
    //2 recoger array de coste
    $arrayPto = json_decode($_POST['coste'], true);
    $lineas = "<table style='width: 100%'><tr style='background-color:yellow; width:100%'><td width='300px'>Descripción</td><td>Cantidad</td><td>Precio Unitario</td><td>TOTAL</td></tr>";
    $total = 0;
    foreach ($arrayPto as $linea) {
        $bi = round(floatval($linea['unidad']) * floatval($linea['importe']), 2);
        $total += $bi;
        $lineas .= "<tr><td>" . $linea['concepto'] . "</td><td>" . $linea['unidad'] . "</td><td>" . $linea['importe'] . " €</td><td>" . $bi . " €</td></tr>";
        //añadimos línea
        $keys = ['concepto', 'unidad', 'importe', 'fk_mto', 'tipo'];
        $value = [$linea['concepto'], $linea['unidad'], $linea['importe'], $datos['mtoId'], $linea['tipo']];
        $idCoste = $base->nuevoRegistro("coste", $keys, $value);
    }
    $lineas .= "<tr style='background-color:yellow; width:100%'><td width='300px'>TOTAL COSTE</td><td></td><td></td><td>" . $total . " €</td></tr></table>";
    $datos['tablaCoste'] = $lineas;
    //SALIDA
    // crearPDF($plantilla, $datos, "../files");
    //AÑADIMOS AL GESTOR DOCUMENTAL
    // $doc['rma'] = $datos['mtoId'];
    // $doc['vivienda'] = $datos['vivSelect'];
    // $doc['nombre'] = $datos['referencia'] . ".pdf";
    // $idDoc = $docObjeto->nuevoDoc($doc, "pdf");

    // copy("../files/" . $datos['referencia'] . ".pdf", "../files/" . $idDoc . ".pdf");
    // echo $datos['referencia'] . ".pdf";

    //MODIFICA PARTE
    //CIERRA PARTE
    $modifica = $base->modificaID("mantenimiento", $datos['mtoId'], "estado", 4);




    if ($datos['tipoparte'] == 'Entrada/Salida') {
        $plantilla = 'plantilla/parte/parteES.html';
        $plantilla2 = "plantilla/parte/parteESInv.html";
        //Recoge los datos enviados mediante el POST
        $arrayCos = json_decode($_POST['datoscoste'], true);
        $arrayInv = json_decode($_POST['datosinv'], true);
        //Pintamos la tabla para que sea enviada junto con los datos
        $lineasCos = "<table style='width: 100%;'><tr><td colspan='5' style='text-align:center; background-color: darkgreen; color:white;'>TABLA COSTES</td> </tr><tr><td>TIPO</td><td>CONCEPTO</td><td>UNIDAD </td><td>P.U</td><td>IMPORTE</td></tr>";
        //FOR TABLA COSTES   
        //For que recorre el arrayCos linea x linea y va pitando los valores
        foreach ($arrayCos as $linea) {
            $lineasCos .= "<tr><td>" . $linea['tipo'] . "</td><td>" . $linea['concepto'] . "</td><td>" . $linea['unidad'] . " </td><td>" . $linea['importe'] . " €</td><td>" . $linea['bi'] . " €</td></tr>";
            //añadimos línea
            $keys = ['tipo', 'concepto', 'importe'];
            $value = [$linea['tipo'], $linea['concepto'], $datos['importe']];
            $idTablaCoste = $base->nuevoRegistro("mantenimiento", $keys, $value);
        }
        $lineasCos .= "</table>";
        // $lineasCos = "Hola mundo";
        $datos['datoscoste'] = $lineasCos;

        //Pintamos la tabla para que sea enviada junto con los datos
        $lineasInv = "<table style='width: 70%;margin-left:8em;'><tr><td colspan='5' style='background-color:green; border-color: green; color: white; text-align: center;'>TABLA INVERSIONISTAS</td></tr><tr colspan='5'><td style='width:50%;'>TIPO</td><td style='width:50%;'>CONCEPTO</td><td>UNIDAD </td></tr>";

        //FOR TABLA INVERSIONISTAS   
        //For que recorre el arrayCos linea x linea y va pitando los valores
        foreach ($arrayInv as $linea) {
            $lineasInv .= "<tr><td>" . $linea['tipo'] . "</td><td>" . $linea['concepto'] . "</td><td>" . $linea['unidad'] . " </td><td></tr>";
            //añadimos línea
            $keys = ['tipo', 'concepto', 'importe'];
            $value = [$linea['tipo'], $linea['concepto'], $datos['importe']];
            $idTablaInv = $base->nuevoRegistro("mantenimiento", $keys, $value);
        }

        //Cerramos la tabla y pasamos todos los valores pintados al array
        $lineasInv .= "</table>";
        $datos['datosinv'] = $lineasInv;

        $datos['referencia']="Valorado1";


        //AÑADIMOS AL GESTOR DOCUMENTAL
        $doc['rma'] = $datos['mtoId'];
        $doc['vivienda'] = $datos['vivSelect'];
        $doc['nombre'] = $datos['referencia'] . ".pdf";
        $idDoc = $docObjeto->nuevoDoc($doc, "pdf");
        $datos['referencia'] = $idDoc;
        //Creamos el pdf costes y le añadimos el nombre
        crearPDF($plantilla, $datos, "../files/");
        echo $idDoc . ".pdf ";

        $datos['referencia']="Valorado2";

        //AÑADIMOS AL GESTOR DOCUMENTAL INVERSIONISTAS
        $doc['rma'] = $datos['mtoId'];
        $doc['vivienda'] = $datos['vivSelect'];
        $doc['nombre'] = $datos['referencia'] . ".pdf";
        $idDoc = $docObjeto->nuevoDoc($doc, "pdf");
        $datos['referencia'] = $idDoc;
        //Creamos el pdf inversionistas y le añadimos el nombre
        crearPDF($plantilla2, $datos, "../files/");
        echo $idDoc . ".pdf ";
    };


    if ($datos['tipoparte'] == 'mantenimiento') {
        //INICIALIZAR VARIABLES
        $plantilla = 'plantilla/parte/parteAppMtoValorado.html';

        // var_dump($datos['referencia']);
        //Recoge los datos enviados mediante el POST
        $arrayCos = json_decode($_POST['datoscoste'], true);
        //Pintamos la tabla paea que sea enviada junto con los datos
        $lineasCos = "<table style='width: 100%;'><tr><td colspan='5' style='background-color:green; border-color: green; color: white; text-align: center;'>TABLA COSTES</td> </tr><tr><td>TIPO</td><td>CONCEPTO</td><td>UNIDAD </td><td>P.U</td><td>IMPORTE</td></tr>";
        $total = 0;

        //FOR TABLA COSTES   
        //For que recorre el arrayCos linea x linea y va pitando los valores
        foreach ($arrayCos as $linea) {
            $lineasCos .= "<tr><td>" . $linea['tipo'] . "</td><td>" . $linea['concepto'] . "</td><td>" . $linea['unidad'] . " €</td><td>" . $linea['importe'] . " €</td><td>" . $linea['bi'] . " €</td></tr>";
            //añadimos línea
            $keys = ['tipo', 'concepto', 'importe'];
            $value = [$linea['tipo'], $linea['concepto'], $datos['importe']];
            $idTablaCoste = $base->nuevoRegistro("mantenimiento", $keys, $value);
        };
        $lineasCos .= "</table>";
        $datos['datoscoste'] = $lineasCos;

        //AÑADIMOS AL GESTOR DOCUMENTAL
        $doc['rma'] = $datos['mtoId'];
        $doc['vivienda'] = $datos['vivSelect'];
        $doc['nombre'] = $datos['referencia'] . ".pdf";
        $idDoc = $docObjeto->nuevoDoc($doc, "pdf");
        $datos['referencia'] = $idDoc;


        crearPDF($plantilla, $datos, "../files");
        echo $idDoc . ".pdf";
    }
};

if (isset($_REQUEST['actualizarValorar'])) {
    //echo "hola";
    //$docObjeto = new documento();
    //var_dump($_FILES);
    $datos = $_POST;
    //var_dump($_POST);
    //$base = new BD();
    //HORA FIN
    //$datos['hfin'] = date("H:m");

    //DATOS FIRMA
    if (empty($datos['firma'])) {
        $datos['firma'] = "https://appmorrina.voluta.es/img/firma-correo.png";
    }


    $rma = $base->registroID('mantenimiento', $datos['mtoId']);

    // //CIERRA PARTE
    // if($datos['terminado'] == "ok"){
    //     $modifica = $base->modificaID("mantenimiento",$datos['mtoId'],"estado",3);
    // }

    //total Horas 
    $horas = $base->query("select * from horasMto where mto_id=" . $datos['mtoId']);
    $datos['tablaHoras'] = '<table><tr><th>Fecha</th><th>Hora inicio</th><th>Hora fin</th></tr>';
    foreach ($horas as $hora) {
        $datos['tablaHoras'] .= '<tr><td>' . $hora['fecha'] . '</td><td>' . $hora['hinicio'] . '</td><td>' . $hora['hfin'] . '</td></tr>';
    }
    $datos['tablaHoras'] .= '</table>';

    $viviendaid = $base->registroID('vivienda', $rma['idVivienda']);
    $inquilinoId = $base->query("SELECT * FROM contratoUsuario WHERE vivienda_id ='" . $rma['idVivienda'] . "' AND vigente = 1");
    if (empty($inquilinoId[0]['inquilino_id']) || is_null($inquilinoId[0]['inquilino_id'])) {
        $datosParte = [
            'nombre' => 'PUERTA SEVILLA',
            'apellido1' => '',
            'apellido2' => '',
            'telefono' => '622782891',
        ];
    } else {
        $datosParte = $base->registroID('tercero', $inquilinoId[0]['inquilino_id']);
    }

    //VUELCO DE DATOS
    $datos['nombreInquilino'] = $datosParte['nombre'] . " " . $datosParte['apellido1'] . " " . $datosParte['apellido2'];
    $datos['direccionInquilino'] = $viviendaid['direccion'];
    $datos['emailInquilino'] = "";
    $datos['telefonoInquilino'] = $datosParte['telefono'];
    $datos['ref'] = $rma['ref'];
    $datos['referencia'] = $datos['fecha'] . "-" . $rma['id'] . "App";


    if ($datos['formaSelect'] != 'entrada/salida') {
        $plantilla = 'plantilla/parte/parteAppMtoValorado.html';
        //FOTOS
        $fotosPlantilla = "";
        foreach ($_FILES as $file) {
            $fichero = explode(".", $file['name']); //dividimos nombre y extension
            $numExtension = count($fichero) - 1; // por si el archivo tienes varios puntos.
            //GENERAMOS DOC EN SQL
            //datos que necesita el método
            $doc['rma'] = $datos['mtoId'];
            $doc['vivienda'] = $datos['vivSelect'];
            $doc['nombre'] = $file['name'];
            $idDoc = $docObjeto->nuevoDoc($doc, $fichero[$numExtension]);
            // }
            //subimos fichero
            if (move_uploaded_file($file["tmp_name"], "../files/$idDoc." . $fichero[$numExtension])) {
                //SE SUBE Y SE AÑADE A LA PLANTILLA
                // $fotosPlantilla .= "<img src='../files/$idDoc.".$fichero[$numExtension]."' width=200px /> ";
            } else {
                //OCURRE ERROR Y SE ELIMINA DEL DOC
                $borra = $docObjeto->borrar($id);
            }
        }
        $fotosLink = $base->query("select concat(id,'.',extension) as 'link' from documento where  (extension='jpg' or extension='png') and fk_rma=" . $rma['id']);
        $salidaFoto = "";
        foreach ($fotosLink as $foto) {
            $salidaFoto .= "<img src='../files/" . $foto['link'] . "' width=200px /> ";
        }
        $datos['fotos'] = $salidaFoto;
    }
    //ACTUALIZAR DATOS
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'actuacion', $datos['actuacion']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'firma', $datos['firma']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'firmante', $datos['firmante']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'descripcion', $datos['descripcion']);
    $modificaDatos = $base->modificaID("mantenimiento", $datos['mtoId'], 'importe', $datos['venta']);

    //VALORACIÓN
    //1 eliminar todas las líneas
    $elimina = $base->query("DELETE FROM coste WHERE fk_mto=" . $datos['mtoId']);
    //2 recoger array de coste
    $arrayPto = json_decode($_POST['coste'], true);
    $lineas = "<table style='width: 100%'><tr style='background-color:yellow; width:100%'><td width='300px'>Descripción</td><td>Cantidad</td><td>Precio Unitario</td><td>TOTAL</td></tr>";
    $total = 0;
    foreach ($arrayPto as $linea) {
        $bi = round(floatval($linea['unidad']) * floatval($linea['importe']), 2);
        $total += $bi;
        $lineas .= "<tr><td>" . $linea['concepto'] . "</td><td>" . $linea['unidad'] . "</td><td>" . $linea['importe'] . " €</td><td>" . $bi . " €</td></tr>";
        //añadimos línea
        $keys = ['concepto', 'unidad', 'importe', 'fk_mto', 'tipo'];
        $value = [$linea['concepto'], $linea['unidad'], $linea['importe'], $datos['mtoId'], $linea['tipo']];
        $idCoste = $base->nuevoRegistro("coste", $keys, $value);
    }
    $lineas .= "<tr style='background-color:yellow; width:100%'><td width='300px'>TOTAL COSTE</td><td></td><td></td><td>" . $total . " €</td></tr></table>";
    $datos['tablaCoste'] = $lineas;
    //SALIDA
    //crearPDF($plantilla, $datos, "../files");
    //AÑADIMOS AL GESTOR DOCUMENTAL
    $doc['rma'] = $datos['mtoId'];
    $doc['vivienda'] = $datos['vivSelect'];
    $doc['nombre'] = $datos['referencia'] . ".pdf";
    $idDoc = $docObjeto->nuevoDoc($doc, "pdf");

    copy("../files/" . $datos['referencia'] . ".pdf", "../files/" . $idDoc . ".pdf");
    echo $datos['referencia'] . ".pdf";
}

//2023.07.04 ANDRÉS
if (isset($_REQUEST['modDoc'])) {
    //Definir la clase BD para poder realizar la consulta
    $base = new BD();
    //Definir datos
    $tipo = $_REQUEST['tipo'];              //
    $item_id = $_REQUEST['item_id'];        //Valor a meter en la BD
    $idDoc = $_REQUEST['idDoc'];            //ID del documento
    $tipoBD = "";                           //Nombre de la columna
    $datos["fk_vivienda"] = "";
    $datos["fk_propietario"] = "";
    $datos["fk_inquilino"] = "";
    $datos["fk_rma"] = "";
    $datos["fk_gasto"] = "";
    //Testigo para ver lo que se envia en el Request
    //var_dump($_REQUEST);

    //Utilizamos la sentencia switch para comparar muchos valores diferentes
    switch ($tipo) {

        case 'prop':
            $datos["fk_propietario"] = $item_id;

            break;
        case 'inq':
            $datos["fk_inquilino"] = $item_id;
            break;
        case 'viv':
            $datos["fk_vivienda"] = $item_id;
            break;
        case 'mto':
            $datos["fk_rma"] = $item_id;
            break;
        case 'cont':
            $datos["fk_gasto"] = $item_id;
            break;
    };
    $keys = array_keys($datos);
    $valores = array_values($datos);

    //utilizamos una funcion creada en BD.php que modifica y inserta un valor nuevo en un campo
    // $modificaDatos = $base->modificaID("documento", $idDoc, $datos, $item_id);
    $modificaDatos = $base->modificaRegistro("documento", "id", $idDoc, $keys, $valores);

    echo 'ok';
};

// Sergio
if (isset($_REQUEST['verifyFirma'])) {
    $nombreFirma = $_REQUEST['verifyFirma'];
    $ruta = '../files/contratoInquilino/'.$nombreFirma.'.pdf';
    if (file_exists($ruta)) {
        echo "ok";
    } else {
        echo "ko";
    }
}

function convertirAEuros($numero) {
    $euros = intval($numero);
    $centimos = round(($numero - $euros) * 100, 2);
    return $euros . " euros y " . $centimos . " céntimos";
}

function numeroALetras($numero) {
    $partes = explode('.', $numero);
    $parte_entera = (int)$partes[0];
    $parte_decimal = isset($partes[1]) ? (int)$partes[1] : 0;

    // Lógica para la parte entera
    $unidad = array('Cero', 'Uno', 'Dos', 'Tres', 'Cuatro', 'Cinco', 'Seis', 'Siete', 'Ocho', 'Nueve');
    // ... resto del array de unidades, decenas y centenas

    // Lógica para la parte decimal (en centésimas)
    $decimales = array('', 'Diez', 'Veinte', 'Treinta', 'Cuarenta', 'Cincuenta', 'Sesenta', 'Setenta', 'Ochenta', 'Noventa');
    // ... puedes añadir más para incluir milésimas, diezmilésimas, etc.

    $letras = '';

    // Proceso de la parte entera
    // ...

    // Proceso de la parte decimal
    if ($parte_decimal > 0) {
        $letras_decimal = '';

        if ($parte_decimal < 10) {
            $letras_decimal = $unidad[$parte_decimal];
        } elseif ($parte_decimal >= 10 && $parte_decimal < 20) {
            // Lógica para números entre 10 y 19
            // ...
        } elseif ($parte_decimal >= 20 && $parte_decimal < 100) {
            // Lógica para números entre 20 y 99
            // ...
        }

        // Concatenar la parte decimal al resultado
        $letras .= " con $letras_decimal céntimos"; // Cambiar "céntimos" según corresponda
    }

    return $letras;
}

function convertirNumeroALetras2($numero) {
    $unidades = array('', 'Uno', 'Dos', 'Tres', 'Cuatro', 'Cinco', 'Seis', 'Siete', 'Ocho', 'Nueve');
    $decenas = array('', 'Diez', 'Veinte', 'Treinta', 'Cuarenta', 'Cincuenta', 'Sesenta', 'Setenta', 'Ochenta', 'Noventa');
    $centenas = array('', 'Cien', 'Doscientos', 'Trescientos', 'Cuatrocientos', 'Quinientos', 'Seiscientos', 'Setecientos', 'Ochocientos', 'Novecientos');

    $numero = (string) $numero;
    $longitud = strlen($numero);
    $letras = '';

    // La lógica para convertir números a letras sigue aquí...
    // No incluyo la función completa para no extender demasiado la respuesta.

    return $letras;
}

function convertirNumeroALetras($numero) {
    $unidades = array('', 'Uno', 'Dos', 'Tres', 'Cuatro', 'Cinco', 'Seis', 'Siete', 'Ocho', 'Nueve');
    $decenas = array('', 'Diez', 'Veinte', 'Treinta', 'Cuarenta', 'Cincuenta', 'Sesenta', 'Setenta', 'Ochenta', 'Noventa');
    $centenas = array('', 'Cien', 'Doscientos', 'Trescientos', 'Cuatrocientos', 'Quinientos', 'Seiscientos', 'Setecientos', 'Ochocientos', 'Novecientos');

    $numero = (string) $numero;
    $longitud = strlen($numero);
    $letras = '';

    if ($longitud > 3) {
        $parte_miles = substr($numero, 0, -3);
        $parte_centenas = substr($numero, -3);

        if ($parte_miles == 1) {
            $letras .= 'Mil ';
        } else {
            $letras .= convertirNumeroALetras($parte_miles) . ' Mil ';
        }

        $numero = $parte_centenas;
        $longitud = strlen($numero);
    }

    if ($longitud == 3) {
        $centena = intval($numero / 100);
        $decena = intval(($numero % 100) / 10);
        $unidad = $numero % 10;

        if ($centena > 0) {
            if ($decena == 0 && $unidad == 0) {
                $letras .= $centenas[$centena] . ' ';
            } else {
                $letras .= $centenas[$centena] . ' ';
            }
        }

        if ($decena > 0) {
            if ($decena == 1) {
                $letras .= $decenas[$unidad] . ' ';
                $unidad = 0;
            } else {
                $letras .= $decenas[$decena] . ' ';
            }
        }

        if ($unidad > 0) {
            $letras .= $unidades[$unidad] . ' ';
        }
    } elseif ($longitud == 2) {
        $decena = intval($numero / 10);
        $unidad = $numero % 10;

        if ($decena == 1) {
            $letras .= $decenas[$unidad] . ' ';
        } else {
            $letras .= $decenas[$decena] . ' ';
            if ($unidad > 0) {
                $letras .= $unidades[$unidad] . ' ';
            }
        }
    } elseif ($longitud == 1) {
        $letras .= $unidades[(int) $numero] . ' ';
    }

    return trim($letras);
};

function cantidadEnLetras($cantidad) {
    $partes = explode('.', $cantidad);
    $parte_entera = (int) $partes[0];
    $parte_decimal = isset($partes[1]) ? (int) $partes[1] : 0;

    $letras = convertirNumeroALetras($parte_entera) . ' euros';

    if ($parte_decimal > 0) {
        $letras .= ' con ' . convertirNumeroALetras($parte_decimal) . ' céntimos';
    }

    return $letras;
};

function convertirParteDecimalALetras($numero, $unidades) {
    $letrasDecimal = '';

    // Convertir el número decimal a un array de palabras directamente
    $numerosLetras = [
        '0' => 'cero',
        '1' => 'uno',
        '2' => 'dos',
        '3' => 'tres',
        '4' => 'cuatro',
        '5' => 'cinco',
        '6' => 'seis',
        '7' => 'siete',
        '8' => 'ocho',
        '9' => 'nueve',
        '10' => 'diez',
        '11' => 'once',
        '12' => 'doce',
        '13' => 'trece',
        '14' => 'catorce',
        '15' => 'quince',
        '20' => 'veinte',
        '30' => 'treinta',
        '40' => 'cuarenta',
        '50' => 'cincuenta',
        '60' => 'sesenta',
        '70' => 'setenta',
        '80' => 'ochenta',
        '90' => 'noventa'
    ];

    // Convertir cada parte de la parte decimal a letras
    $decenasUnidades = substr($numero, -2); // Tomar las últimas dos cifras

    if ($decenasUnidades <= 15 || $decenasUnidades % 10 === 0) {
        $letrasDecimal .= $numerosLetras[$decenasUnidades];
    } else {
        $decenas = substr($decenasUnidades, 0, 1) . '0';
        $unidades = substr($decenasUnidades, 1, 1);

        $letrasDecimal .= $numerosLetras[$decenas] . ' y ' . $numerosLetras[$unidades];
    }

    return $letrasDecimal;
}

if (isset($_REQUEST['enviarSuministros'])) {
    // Verificar si la carpeta de destino existe, y si no, crearla
    sleep(1);
    $id = $base->query("SELECT documento.fk_vivienda FROM documento LEFT JOIN vivienda ON documento.fk_vivienda = vivienda.id
    WHERE vivienda.direccion LIKE '%".$_REQUEST['direccion']."%'");
    $fk_vivienda = $base->query("SELECT documento.fk_vivienda FROM documento LEFT JOIN vivienda ON documento.fk_vivienda = vivienda.id
    WHERE vivienda.direccion LIKE '%".$_REQUEST['direccion']."%' AND extension = 'csv'");

    $rutaDocumentos = "../files/suministros/" . $id[0][0];
    file_exists($rutaDocumentos) ? "hola" : mkdir($rutaDocumentos, 0777, true);


    foreach ($_FILES as $valor) {
        var_dump($valor['name']);
        
        $nombreArchivo = $valor["name"];
        $archivoTemporal = $valor["tmp_name"];
        
        if (move_uploaded_file($archivoTemporal, $rutaDocumentos."/".$nombreArchivo)) {
            echo "La imagen se ha subido correctamente a: " . $rutaDocumentos."/".$fk_vivienda[0][0];
            $keys = ["fecha","fk_vivienda","nivel","nombre","extension","creador_id"];
            $values = [$hoy,$id[0][0],3,$nombreArchivo,"csv",$_SESSION['rowid']];
            $salida = $base->nuevoRegistro("documento",$keys,$values);
        } else {
            echo "Error al subir la imagen.";
        }
    };


    echo $salida;
}

if(isset($_REQUEST['tableSuministros'])){
    $datos = $_REQUEST;
    // var_dump($datos);
    $salida = $base->query("SELECT * FROM suministros WHERE fk_ref =".$datos['ref']);

    echo json_encode($salida);

}

    //este tiene que ser para recoger y tratar los datos del formulario de añadir suministros.
if (isset($_REQUEST['enviarSuministro'])) {

    $fecha = $_REQUEST['fecha'];
    $tipo = $_REQUEST['tipo'];
    $cups = $_REQUEST['cups'];
    $referencia = $_REQUEST['referencia'];
    $suministrador = $_REQUEST['suministrador'];
    $pagador = $_REQUEST['pagador'];
    $ref = $_REQUEST['ref'];

    //aqui hay q conectarse a la base de datos
    $keys = ["fk_ref", "numeroRef", "tipo", "cups", "suministrador", "pagador", "activo"];
    $values =[$ref, $referencia, $tipo, $cups, $suministrador, $pagador, 0];
    $salida = $base->nuevoRegistro('suministros',$keys, $values);

}

if(isset($_REQUEST['cambioActivo'])){
    //inicializamos variables
    $datos = $_REQUEST['datos'];
    //Relizamos una consulta para ver si hay otro suministro activo
    $verificar = $base->query("SELECT * FROM suministros WHERE fk_ref = ".$_REQUEST['ref']." AND activo = 1");
    //Y si nos devuelve algun suminitro en 1 lo modificamos a 0
    if(!empty($verificar)){
        $salida = $base->modificaRegistro("suministros","id",$verificar[0]["id"],["activo"],[0]);
    }
    $salida = $base->modificaRegistro("suministros","id",$datos["id"],["activo"],[$datos["activo"]]);

}

