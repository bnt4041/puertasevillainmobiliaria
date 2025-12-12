<?php
// APLICACION API PARA ENVIO DE FIRMA ELECTRONICA

header("Access-Control-Allow-Origin:*");
include_once 'functions.php';
$errorhtml = file_get_contents('error.html');

// //OBTENCION DE SOLICITUD
//$sol= explode("/",key($_GET));
if (isset($_REQUEST['action'])) {
    include_once 'firma.php';
} else {
    // if (isset($_REQUEST['firmante'])) {
    //     $datosFirm = json_decode(decrypt($_REQUEST['firmante'], $key));
    // } else {
    //     $datosFirm[0] = "";
    // }

    if (isset($_REQUEST['doc'])) {
        $datosDoc = json_decode(decrypt($_REQUEST['doc'], $key));
        $firmaId = $baseAR->consultaID("firma", $datosDoc[0], "id");

        //REVISAR
        $firmaBD =  $baseAR->registroID("firma", $firmaId);

        // Comprobación firma
        if ($firmaId == null || $datosDoc == false || !file_exists(__DIR__."/docs/".$datosDoc[0])) {
            $errorhtml = str_replace("_{error}_","No se ha encontrado el documento",$errorhtml);
            echo $errorhtml;
            exit;
        }
        // Acepta más firmantes
        $countFirmantes = $baseAR->query("SELECT COUNT(*) as total FROM firmantes WHERE firmaId=".$firmaId." AND fechaFirma IS NOT NULL")[0]['total'];
        if (($countFirmantes >= 4 || $firmaBD['firmantesNum'] > 0 && $firmaBD['estado'] == "Firmado") || ($firmaBD['firmantesNum'] == 0 && $countFirmantes >= 4)) {
            $errorhtml = str_replace("_{error}_","No se permiten más firmantes en este documento",$errorhtml);
            echo $errorhtml;
            exit;
        }
        // Comprobación de id de firmante
        if (isset($_REQUEST['firmante'])) {
        $datosFirm = json_decode(decrypt($_REQUEST['firmante'], $key));
        $firmanteId = $baseAR->consultaID("firmantes", $datosFirm[0], "id");
            if ($firmanteId == null || $datosFirm == false) {
                $errorhtml = str_replace("_{error}_","No se ha encontrado al firmante",$errorhtml);
                echo $errorhtml;
                exit;
            }
        }
        // Comprobación de fecha de caducidad
        $fechaCad = $baseAR->consultaID("firma", $datosDoc[0], "fechaCad");
        if (strtotime($fechaCad) < strtotime($hoy)) {
            $errorhtml = str_replace("_{error}_","El documento ha caducado",$errorhtml);
            echo $errorhtml;
            exit;
        }
        $prov = fileProv($url . '/docs/' . $datosDoc[0] . '/' . $datosDoc[0] . '.pdf');
        include_once 'frontSign.php';
        delTemp(__DIR__."/temp");
    }

    if (isset($_REQUEST['addFirmante'])) {
        $firmanteId = json_decode($_REQUEST['addFirmante']);
        $datosFirm =  arrayNominales($baseAR->registroID("firmantes", $firmanteId));
        echo json_encode($datosFirm);
    }

    if (isset($_REQUEST['link'])) {
        $doc = decrypt($_REQUEST['link'], $key);
        $rutaArchivo = __DIR__."/docs/".$doc;
        if (!file_exists($rutaArchivo) || $doc == false) {
            $errorhtml = str_replace("_{error}_","No se ha encontrado el documento",$errorhtml);
            echo $errorhtml;
            exit;
        }
        
        // Ruta del archivo que deseas descargar
        $prov = fileProv(__DIR__."/docs/".$doc);
        // Establecer las cabeceras HTTP para la descarga
        header("Location: ".$url."/".$prov);
        // Leer el archivo y enviar su contenido al navegador
        readfile($rutaArchivo);
        //LOG
        $firmaId = explode("/", $doc);
        $keys = ['firmaId', 'descripcion', 'fecha'];
        $values = [$firmaId[0], 'solicitud de descarga del documento', $fechaHora];
        $logId = $baseAR->nuevoRegistro("log",$keys,$values);
    }

    if (isset($_REQUEST['addVerificacion'])) {
        include_once 'verificacion.php';
    }

    if (isset($_REQUEST['verificacionEmail'])) {
        $firmanteId = json_decode(decrypt($_REQUEST['verificacionEmail'], $key))[0];
        $datosFirm = arrayNominales($baseAR->registroID("firmantes", $firmanteId));
        $datosDoc = $baseAR->registroID("firma", $datosFirm['firmaId']);
        //COMPROBACIONES
        //Documento
        if ($firmanteId == false || !file_exists(__DIR__."/docs/".$datosDoc[0])) {
            $errorhtml = str_replace("_{error}_","No se ha encontrado el documento",$errorhtml);
            echo $errorhtml;
            exit;
        }
        //Limite firmantes
        $countFirmantes = $baseAR->query("SELECT COUNT(*) as total FROM firmantes WHERE firmaId=".$datosDoc[0]." AND fechaFirma IS NOT NULL")[0]['total'];
        if (($countFirmantes >= 4 || $datosDoc['firmantesNum'] > 0 && $datosDoc['estado'] == "Firmado") || ($datosDoc['firmantesNum'] == 0 && $countFirmantes >= 4)) {
            $errorhtml = str_replace("_{error}_","No se permiten más firmantes en este documento",$errorhtml);
            echo $errorhtml;
            exit;
        }
        //Fecha de caducidad
        $fechaCad = $baseAR->consultaID("firma", $datosDoc[0], "fechaCad");
        if (strtotime($fechaCad) < strtotime($hoy)) {
            $errorhtml = str_replace("_{error}_","El documento ha caducado",$errorhtml);
            echo $errorhtml;
            exit;
        }
        $prov = fileProv($url . '/docs/' . $datosDoc[0] . '/' . $datosDoc[0] . '.pdf');
        include_once 'frontSign.php';
        delTemp(__DIR__."/temp");
    }

    if (isset($_REQUEST['verifyVerification'])) {
        include_once 'firmanteSign.php';
    }

    if (isset($_REQUEST['estado'])) {
        $firmaId = $_REQUEST['estado'];
        if (isset($_POST['token'])) {
            $token = $baseAR->selectMYSQL('*', "cliente", "token = '" . $_POST['token'] . "'")[0];
            if ($token != null) {
                $salida['firma'] = $baseAR->queryAssoc("SELECT * FROM firma where id=".$firmaId)[0];
                $salida['firmantes'] = $baseAR->queryAssoc("SELECT * FROM firmantes where firmaId=".$firmaId);
                $link = $url."/index.php?doc=".encrypt(json_encode([$firmaId,$datos['doc']]),$key);
                $salida['link'] = $link;
                foreach ($salida['firmantes'] as $firmante) {
                    $salida['linkFirmantes'][] = $salida['link'] . "&firmante=" . encrypt(json_encode([$firmante['id']]), $key);
                }
                echo json_encode($salida);
            } else {
                echo "Token inválido";
            }
        } else {
            echo "Token inválido";
        }
    }

    if (isset($_REQUEST['infoCliente'])) {
        $token = $_REQUEST['infoCliente'];
        $clienteId = $baseAR->queryAssoc("SELECT id FROM cliente WHERE token='$token'")[0]["id"];

        if ($clienteId != null) {
            $datosCliente = $baseAR->queryAssoc("SELECT * FROM cliente WHERE id = '$clienteId'");
            $salida['cliente'] = $datosCliente;

            $queryFirmas = "SELECT firma.* FROM firma JOIN cliente ON firma.clienteId = cliente.id WHERE cliente.id = '$clienteId'";

            // FILTROS
            if (isset($_POST['filtroFecha'])) {
                $fechas = explode(';', $_POST['filtroFecha']);
                if (count($fechas) == 1) {
                    $fechaInicio = $fechas[0];
                    $fechaFin = $fechas[0];
                } elseif (count($fechas) == 2) {
                    $fechaInicio = $fechas[0];
                    $fechaFin = $fechas[1];
                }
                $queryFirmas .= " AND firma.fecha BETWEEN '$fechaInicio' AND '$fechaFin'";
            }

            if (isset($_POST['filtroDoc'])) {
                $doc = $_POST['filtroDoc'];
                $queryFirmas .=  " AND firma.doc = '$doc'";
            }

            if (isset($_POST['filtroEstado'])) {
                $estadoFirma = $_POST['filtroEstado'];
                $queryFirmas .=  " AND firma.estado = '$estadoFirma'";
            }

            $firmas = $baseAR->queryAssoc($queryFirmas);

            // Añade firmantes y logs a cada firma
            if (!empty($firmas)) {
                foreach ($firmas as $firma) {
                    $firmaId = $firma['id'];

                    $firmantes = $baseAR->queryAssoc("SELECT * FROM firmantes WHERE firmaId = '$firmaId'");
                    if (!empty($firmantes)) {
                        $firma['firmantes'] = $firmantes;
                    } else {
                        $firma['firmantes'] = "No se han encontrado firmantes.";
                    }

                    $firma['logs'] = $baseAR->queryAssoc("SELECT * FROM log WHERE firmaId = '$firmaId'");

                    $salida['firmas'][] = $firma;
                }
            } else {
                $salida['firmas'] = "No se han encontrado firmas.";
            }

        } else {
            $salida = "No se ha encontrado al cliente.";
        }
        echo json_encode($salida);
    }
}