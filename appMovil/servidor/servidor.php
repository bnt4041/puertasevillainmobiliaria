<?php

//COMPOSER


// SESSION Y CLASES

session_start();
include_once "./BD.php";


//PHPMAILER

//Funcion llamar a la key
function callAPI($method, $apikey, $url, $data = false)
{
    $curl = curl_init();
    // $httpheader = ['DOLAPIKEY: ' . $apikey];

    switch ($method) {
        case "POST":
            curl_setopt($curl, CURLOPT_POST, 1);
            $httpheader[] = "Content-Type:application/json";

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

function email($emailDestino,$asunto,$rutaDocumento,$cuerpo){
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
$headers = "De: $fromName"." <".$from.">";

//Limite Email
$semi_rand = md5(time()); 
$mime_boundary = "==Multipart_Boundary_x{$semi_rand}x"; 

//Encabezados para archivo adjunto 
$headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\""; 

//límite multiparte
$message = "--{$mime_boundary}\n" . "Content-Type: text/html; charset=\"UTF-8\"\n" .
"Content-Transfer-Encoding: 7bit\n\n" . $htmlContent . "\n\n"; 

//preparación de archivo
if(!empty($file) > 0){
    if(is_file($file)){
        $message .= "--{$mime_boundary}\n";
        $fp =    @fopen($file,"rb");
        $data =  @fread($fp,filesize($file));

        @fclose($fp);
        $data = chunk_split(base64_encode($data));
        $message .= "Content-Type: application/octet-stream; name=\"".basename($file)."\"\n" . 
        "Content-Description: ".basename($files[$i])."\n" .
        "Content-Disposition: attachment;\n" . " filename=\"".basename($file)."\"; size=".filesize($file).";\n" . 
        "Content-Transfer-Encoding: base64\n\n" . $data . "\n\n";
    }
}
$message .= "--{$mime_boundary}--";
$returnpath = "-f" . $from;

//Enviar EMail
$mail = @mail($to, $subject, $message, $headers, $returnpath);

}

function generaDatosInforme($idInforme){
        $base = new BD();
        // INGRESAR DATOS
        $informe = $base->registroID('informe', $idInforme);
        $datos['id'] = $informe['id'];
        $datos['finicio'] =date("d-m-Y",strtotime($informe['finicio']));
        $datos['ffin'] = date("d-m-Y",  strtotime($informe['ffin']));
        $datos['referencia'] = $informe['id'];
        $datos['vivienda'] = $base->consultaID("vivienda", $informe['vivienda_id'],"direccion");
        $datos['propietario_id'] = $informe['propietario_id'];
        $datos['observaciones'] = $informe['observaciones'];
        $datos['fecha'] = date("d-m-Y");
        // vemos las distintas opciones
          // INFORMES DE VIVIENDAS E INFORMES DE PROPIETARIOS
          if (is_null($datos['vivienda'])){
              //TITULO
              $datos['titulo'] = $base->consultaID("tercero", $informe['propietario_id'],"nombre")." ".$base->consultaID("tercero", $informe['propietario_id'],"apellido1")." ".$base->consultaID("tercero", $informe['propietario_id'],"apellido2");
              // MANTENIMIENTO PROPIETARIO
                  if ($informe['mantenimiento'] == 1){
                      $datos['mantenimiento'] = file_get_contents("plantilla/informe/mantenimientoPropietario.html");
                      $datosMantenimiento = $base->query("SELECT fecha,vivienda.direccion,concepto,descripcion,observaciones,mantenimiento.estado FROM mantenimiento LEFT JOIN vivienda ON mantenimiento.idVivienda = vivienda.id WHERE vivienda.propietario_id =".$informe['propietario_id']." and fecha >= '".$informe['finicio']."' and fecha <= '".$informe['ffin']."'");
                      foreach($datosMantenimiento as $fila){
                      $mantenimientoLineas .="<tr>";
                      $cont = 0;
                      foreach($fila as $columna){
                          if ($cont%2 == 0){
                              //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                              switch($cont){
                                  case 0:
                                      $fecha = strtotime($columna);
                                      $mantenimientoLineas .="<td style='vertical-align:top; font-size: 10px'>".date("d-m-Y",$fecha)."</td>";
                                  break;
                                  case 10:
                                      if ($columna == '1'){
                                          $mantenimientoLineas .="<td style='color:green; text-align:center; vertical-align:top; font-size: 10px'>Terminado</td>"; 
                                      }else{
                                          $mantenimientoLineas .="<td style='color:red; text-align:center; vertical-align:top; font-size: 10px'>Tramitándose</td>"; 
                                      } 
                                  break;
                                  default:
                                      $mantenimientoLineas .="<td style='vertical-align:top; font-size: 10px'>".$columna."</td>";
                                  break;    
                              }   
                          }
                          $cont++;
                      }
                      $mantenimientoLineas .="</tr>";
                      } 
                      
                  $datos['mantenimiento'] = str_replace('${{mantenimientoLineas}}',$mantenimientoLineas,$datos['mantenimiento']);  
                  }else{
                  $datos['mantenimiento'] = "";  
                  }
      
                  // FACTURAS MORRIÑA
      
                  if ($informe['factura'] == 1){
                      $datos['factura'] = file_get_contents("plantilla/informe/facturaPropietario.html");
                      $datosFactura = $base->query("SELECT fecha,vivienda.direccion,referencia,descripcion,importe,iva FROM facturaProp LEFT JOIN vivienda ON facturaProp.vivienda_id = vivienda.id WHERE facturaProp.propietario_id ='".$informe['propietario_id']."' AND facturaProp.fecha >= '".$informe['finicio']."' and facturaProp.fecha <= '".$informe['ffin']."'");
                      $totalFacturas = 0;
                      foreach($datosFactura as $fila){
                      $facturaLineas .="<tr>";
                      $cont = 0;
                      $totalLinea = 0;
                      foreach($fila as $columna){
                          if ($cont%2 == 0){
                              //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                              switch($cont){
                                  case 0:
                                      $fecha = strtotime($columna);
                                      $facturaLineas .="<td style='vertical-align:top; font-size: 10px'>".date("d-m-Y",$fecha)."</td>";
                                  break;
                                  case 8: // IMPORTE
                                      $totalLinea = $columna;
                                  break;
                                  case 10: // IVA
                                      if ($columna != 0){
                                      $totalLinea = floatval($totalLinea*(100+$columna)/100);
                                      }
                                  break;
                                  default:
                                      $facturaLineas .="<td style='vertical-align:top; font-size: 10px'>".$columna."</td>";
                                  break;    
                              }   
                          }
                          
                          $cont++;
                      }
                      $totalFacturas = $totalFacturas + $totalLinea;
                      $facturaLineas .="<td style='text-align: right; vertical-align:top; font-size: 10px'>".$totalLinea." €</td>";  
                      $facturaLineas .="</tr>";
                      } 
                  // TOTAL  
                  $facturaLineas .="<tr style='border-style:solid;text-align:center; border-color:darkgrey;color:white; background:darkgrey'>"
                          . "<td></td><td></td><td></td><td></td><td style='text-align: right;'><b>".$totalFacturas." €</b></td>"
                          . "</tr>";
                  
                  $datos['factura'] = str_replace('${{facturaLineas}}',$facturaLineas,$datos['factura']);  
                  }else{
                  $datos['factura'] = "";  
                  }
      
      
                  // CONTABILIDAD CON CAJA PROPIETARIO
      
                  if ($informe['caja'] == 1){
                      $informe['contabilidad'] = 0;             
                      $datos['caja'] = file_get_contents("plantilla/informe/cajaPropietario.html");
                      $datosCaja = $base->query("SELECT categoria, fecha,vivienda.direccion,nombre,descripcion,tipo,importe,cantidadPagada,contabilidad.estado FROM contabilidad LEFT JOIN vivienda ON contabilidad.idVivienda = vivienda.id WHERE contabilidad.idPropietario ='".$informe['propietario_id']."' AND fecha >= '".$informe['finicio']."' and fecha <= '".$informe['ffin']."'");
                      foreach($datosCaja as $fila){
                      $cajaLineas .="<tr>";
                      $cont = 0;
                      $tipo = 0;
                      $importe = 0;
                      foreach($fila as $columna){  
                          if ($cont%2 == 0){
                              //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                              switch($cont){
                                  
                                  case 2:
                                      $fecha = strtotime($columna);
                                      $cajaLineas .="<td style='vertical-align:top; font-size: 12px'>".date("d-m-Y",$fecha)."</td>";
                                  break;
                                  case 10: // IMPORTE
                                      $tipo = intval($columna);
                                  break;
                                  case 12: // GASTOS/INGRESOS
                                      if ($tipo == 1){
                                      $cajaLineas .= "<td></td>"."<td style='text-align: right; vertical-align:top; font-size: 12px'>".floatval($columna)." €</td>";
                                      $totalIngreso = floatval($columna) + $totalIngreso;
                                      }else{
                                      $cajaLineas .= "<td style='text-align: right; vertical-align:top; font-size: 12px'>".floatval($columna)." €</td>"."<td></td>";
                                      $totalGastos =  floatval($columna) + $totalGastos;
                                      }
                                  break;
                                  case 14:
                                      $cajaLineas .= "<td style='text-align: right; vertical-align:top; font-size: 12px'>".floatval($columna)." €</td>";
                                  break;
                                  case 16:
                                      if ($columna == "1"){
                                          $cajaLineas .= "<td style='vertical-align:top; font-size: 12px; text-align: center'>Pagado</td>";
                                      }else{
                                          $cajaLineas .= "<td style='color:red;vertical-align:top; font-size: 12px; text-align: center'>Pendiente</td>";
                                      }
                                  break;
                              
                                  default:
                                      $cajaLineas .="<td style='vertical-align:top; font-size: 12px'>".$columna."</td>";
                                  break;    
                              }   
                          }
                          
                          $cont++;
                      }
      
                      $cajaLineas .="</tr>";
                      } 
                  // TOTAL CONTA CON CAJA/PROPIETARIO 
                  $cajaLineas .="<tr style='border:solid 1px;text-align:center; border-color:#A9DFBF;color:white; background:#A9DFBF'>"
                          . "<td></td><td></td><td></td><td></td><td></td><td style='text-align: right;'><b>".$totalGastos." €</b></td><td style='text-align: right;'><b>".$totalIngreso." €</b></td>"
                          . "<td></td><td></td></tr>";
                  
                  $datos['caja'] = str_replace('${{cajaLineas}}',$cajaLineas,$datos['caja']);
                  $datos['caja'] = str_replace('${{rentabilidad}}',$totalIngreso-$totalGastos." €",$datos['caja']);    
                  }else{
                  $datos['caja'] = "";  
                  }
      
                  // CONTABILIDAD SIN CAJA / PROPIETARIO
      
                  if ($informe['contabilidad'] == 1){             
                      $datos['contabilidad'] = file_get_contents("plantilla/informe/contabilidadPropietario.html");
                      $datosCaja = $base->query("SELECT categoria, fecha,vivienda.direccion,nombre,descripcion,tipo,importe FROM contabilidad LEFT JOIN vivienda ON contabilidad.idVivienda = vivienda.id WHERE contabilidad.idPropietario ='".$informe['propietario_id']."' AND fecha >= '".$informe['finicio']."' and fecha <= '".$informe['ffin']."'");
                      foreach($datosCaja as $fila){
                      $cajaLineas .="<tr>";
                      $cont = 0;
                      $tipo = 0;
                      $importe = 0;
                      foreach($fila as $columna){
                          
                          if ($cont%2 == 0){
                              //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                              switch($cont){
                                  case 2:
                                      $fecha = strtotime($columna);
                                      $cajaLineas .="<td style='vertical-align:top; font-size: 12px'>".date("d-m-Y",$fecha)."</td>";
                                  break;
                                  case 10: // IMPORTE
                                      $tipo = intval($columna);
                                  break;
                                  case 12: // GASTOS/INGRESOS
                                      if ($tipo == 1){
                                      $cajaLineas .= "<td></td>"."<td style='text-align: right; vertical-align:top; font-size: 12px'>".floatval($columna)." €</td>";
                                      $totalIngreso = floatval($columna) + $totalIngreso;
                                      }else{
                                      $cajaLineas .= "<td style='text-align: right; vertical-align:top; font-size: 12px'>".floatval($columna)." €</td>"."<td></td>";
                                      $totalGastos =  floatval($columna) + $totalGastos;
                                      }
                                  break;
                                  
                                  default:
                                      $cajaLineas .="<td style='vertical-align:top; font-size: 12px'>".$columna."</td>";
                                  break;    
                              }   
                          }
                          
                          $cont++;
                      }
      
                      $cajaLineas .="</tr>";
                      } 
                  // TOTAL  CONTA PROPIETARIO
                  $cajaLineas .="<tr style='border:solid 1px;text-align:center; border-color:#A9DFBF;color:white; background:#A9DFBF'>"
                          . "<td></td><td></td><td></td><td></td><td></td><td style='text-align: right;'><b>".$totalGastos." €</b></td><td style='text-align: right;'><b>".$totalIngreso." €</b></td>"
                          . "</tr>";
                  
                  $datos['contabilidad'] = str_replace('${{contabilidadLineas}}',$cajaLineas,$datos['contabilidad']);
                  $datos['contabilidad'] = str_replace('${{rentabilidad}}',$totalIngreso-$totalGastos." €",$datos['contabilidad']);  
                  }else{
                  $datos['contabilidad'] = "";  
                  } 

          }else{
              // INFORME DE VIVIENDAS
              //TITULO
              $datos['titulo'] = $datos['vivienda'];
                          // MANTENIMIENTO
                      if ($informe['mantenimiento'] == 1){
                      $datos['mantenimiento'] = file_get_contents("plantilla/informe/mantenimiento.html");
                      $datosMantenimiento = $base->selectMYSQL("fecha,concepto,descripcion,observaciones,estado","mantenimiento", "idVivienda = '".$informe['vivienda_id']."' AND fecha >= '".$informe['finicio']."' and fecha <= '".$informe['ffin']."'");
                      foreach($datosMantenimiento as $fila){
                      $mantenimientoLineas .="<tr>";
                      $cont = 0;
                      foreach($fila as $columna){
                          if ($cont%2 == 0){
                              //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                              switch($cont){
                                  case 0:
                                      $fecha = strtotime($columna);
                                      $mantenimientoLineas .="<td>".date("d-m-Y",$fecha)."</td>";
                                  break;
                                  case 8:
                                      if ($columna == '1'){
                                          $mantenimientoLineas .="<tdstyle='color:green; text-align:center;'>Terminado</td>"; 
                                      }else{
                                          $mantenimientoLineas .="<td style='color:red; text-align:center;'>Tramitándose</td>"; 
                                      } 
                                  break;
                                  default:
                                      $mantenimientoLineas .="<td>".$columna."</td>";
                                  break;    
                              }   
                          }
                          $cont++;
                      }
                      $mantenimientoLineas .="</tr>";
                      } 
                      
                  $datos['mantenimiento'] = str_replace('${{mantenimientoLineas}}',$mantenimientoLineas,$datos['mantenimiento']);  
                  }else{
                  $datos['mantenimiento'] = "";  
                  }
      
                  // FACTURAS MORRIÑA
      
                  if ($informe['factura'] == 1){
                      $datos['factura'] = file_get_contents("plantilla/informe/factura.html");
                      $datosFactura = $base->selectMYSQL("fecha,referencia,descripcion,importe,iva","facturaProp", "vivienda_id = '".$informe['vivienda_id']."' AND fecha >= '".$informe['finicio']."' and fecha <= '".$informe['ffin']."'");
                      $totalFacturas = 0;
                      foreach($datosFactura as $fila){
                      $facturaLineas .="<tr>";
                      $cont = 0;
                      $totalLinea = 0;
                      foreach($fila as $columna){
                          if ($cont%2 == 0){
                              //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                              switch($cont){
                                  case 0:
                                      $fecha = strtotime($columna);
                                      $facturaLineas .="<td>".date("d-m-Y",$fecha)."</td>";
                                  break;
                                  case 6: // IMPORTE
                                      $totalLinea = $columna;
                                  break;
                                  case 8: // IVA
                                      if ($columna != 0){
                                      $totalLinea = floatval($totalLinea*(100+$columna)/100);
                                      }
                                  break;
                                  default:
                                      $facturaLineas .="<td>".$columna."</td>";
                                  break;    
                              }   
                          }
                          
                          $cont++;
                      }
                      $totalFacturas = $totalFacturas + $totalLinea;
                      $facturaLineas .="<td style='text-align: right;'>".$totalLinea." €</td>";  
                      $facturaLineas .="</tr>";
                      } 
                  // TOTAL  
                  $facturaLineas .="<tr style='border-style:solid;text-align:center; border-color:darkgrey;color:white; background:darkgrey'>"
                          . "<td></td><td></td><td></td><td style='text-align: right;'><b>".$totalFacturas." €</b></td>"
                          . "</tr>";
                  
                  $datos['factura'] = str_replace('${{facturaLineas}}',$facturaLineas,$datos['factura']);  
                  }else{
                  $datos['factura'] = "";  
                  }
      
      
                  // CONTABILIDAD CON CAJA
      
                  if ($informe['caja'] == 1){
                      $informe['contabilidad'] = 0;             
                      $datos['caja'] = file_get_contents("plantilla/informe/caja.html");
                      $datosCaja = $base->selectMYSQL("categoria,fecha,nombre,descripcion,tipo,importe,cantidadPagada,estado","contabilidad", "idVivienda = '".$informe['vivienda_id']."' AND fecha >= '".$informe['finicio']."' and fecha <= '".$informe['ffin']."'");
                      foreach($datosCaja as $fila){
                      $cajaLineas .="<tr>";
                      $cont = 0;
                      $tipo = 0;
                      $importe = 0;
                      foreach($fila as $columna){
                          
                          if ($cont%2 == 0){
                              //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                              switch($cont){
                                  case 2:
                                      $fecha = strtotime($columna);
                                      $cajaLineas .="<td>".date("d-m-Y",$fecha)."</td>";
                                  break;
                                  case 8: // IMPORTE
                                      $tipo = intval($columna);
                                  break;
                                  case 10: // GASTOS/INGRESOS
                                      if ($tipo == 1){
                                      $cajaLineas .= "<td></td>"."<td style='text-align: right;'>".floatval($columna)." €</td>";
                                      $totalIngreso = floatval($columna) + $totalIngreso;
                                      }else{
                                      $cajaLineas .= "<td style='text-align: right;'>".floatval($columna)." €</td>"."<td></td>";
                                      $totalGastos =  floatval($columna) + $totalGastos;
                                      }
                                  break;
                                  case 12:
                                      $cajaLineas .= "<td style='text-align: right;'>".floatval($columna)." €</td>";
                                  break;
                                  case 14:
                                      if ($columna == "1"){
                                          $cajaLineas .= "<td>Pagado</td>";
                                      }else{
                                          $cajaLineas .= "<td style='color:red;'>Pendiente</td>";
                                      }
                                  break;
                              
                                  default:
                                      $cajaLineas .="<td>".$columna."</td>";
                                  break;    
                              }   
                          }
                          
                          $cont++;
                      }
      
                      $cajaLineas .="</tr>";
                      } 
                  // TOTAL  
                  $cajaLineas .="<tr style='border:solid 1px;text-align:center; border-color:#A9DFBF;color:white; background:#A9DFBF'>"
                          . "<td></td><td></td><td></td><td></td><td style='text-align: right;'><b>".$totalGastos." €</b></td><td style='text-align: right;'><b>".$totalIngreso." €</b></td>"
                          . "<td></td><td></td></tr>";
                  
                  $datos['caja'] = str_replace('${{cajaLineas}}',$cajaLineas,$datos['caja']);
                  $datos['caja'] = str_replace('${{rentabilidad}}',$totalIngreso-$totalGastos." €",$datos['caja']);    
                  }else{
                  $datos['caja'] = "";  
                  }
      
                  // CONTABILIDAD SIN CAJA
      
                  if ($informe['contabilidad'] == 1){             
                      $datos['contabilidad'] = file_get_contents("plantilla/informe/contabilidad.html");
                      $datosCaja = $base->selectMYSQL("categoria,fecha,nombre,descripcion,tipo,importe","contabilidad", "idVivienda = '".$informe['vivienda_id']."' AND fecha >= '".$informe['finicio']."' and fecha <= '".$informe['ffin']."'");
                      foreach($datosCaja as $fila){
                      $cajaLineas .="<tr>";
                      $cont = 0;
                      $tipo = 0;
                      $importe = 0;
                      foreach($fila as $columna){
                          
                          if ($cont%2 == 0){
                              //la consulta nos da los valores key y los nominales, con esto hago que sólo pase los keys
                              switch($cont){
                                  case 2:
                                      $fecha = strtotime($columna);
                                      $cajaLineas .="<td>".date("d-m-Y",$fecha)."</td>";
                                  break;
                                  case 8: // IMPORTE
                                      $tipo = intval($columna);
                                  break;
                                  case 10: // GASTOS/INGRESOS
                                      if ($tipo == 1){
                                      $cajaLineas .= "<td></td>"."<td style='text-align: right;'>".floatval($columna)." €</td>";
                                      $totalIngreso = floatval($columna) + $totalIngreso;
                                      }else{
                                      $cajaLineas .= "<td style='text-align: right;'>".floatval($columna)." €</td>"."<td></td>";
                                      $totalGastos =  floatval($columna) + $totalGastos;
                                      }
                                  break;
                                  
                                  default:
                                      $cajaLineas .="<td>".$columna."</td>";
                                  break;    
                              }   
                          }
                          
                          $cont++;
                      }
      
                      $cajaLineas .="</tr>";
                      } 
                  // TOTAL  
                  $cajaLineas .="<tr style='border:solid 1px;text-align:center; border-color:#A9DFBF;color:white; background:#A9DFBF'>"
                          . "<td></td><td></td><td></td><td></td><td style='text-align: right;'><b>".$totalGastos." €</b></td><td style='text-align: right;'><b>".$totalIngreso." €</b></td>"
                          . "</tr>";
                  
                  $datos['contabilidad'] = str_replace('${{contabilidadLineas}}',$cajaLineas,$datos['contabilidad']);
                  $datos['contabilidad'] = str_replace('${{rentabilidad}}',$totalIngreso-$totalGastos." €",$datos['contabilidad']);  
                  }else{
                  $datos['contabilidad'] = "";  
                  } 
            };
            return $datos;
};


function crearPDF($plantilla,$datos,$destino){  
//    ob_start();
//    require_once $plantilla;
//    $html=ob_get_clean();
//    
    //Pasamos esa vista a PDF
     
    //Le indicamos el tipo de hoja y la codificación de caracteres
    $html = file_get_contents($plantilla);
    
    //datos en html
    $salida = $html;
    foreach($datos as $fila=>$contenido){
        $salida = str_replace('${'.$fila.'}',$contenido,$salida);
    }
    $mipdf= new \Mpdf\Mpdf();
//    $estilo = file_get_contents('plantilla/css.css');
//    //Escribimos el contenido en el PDF
    $mipdf->WriteHTML($salida);
    $mipdf->allow_charset_conversion=true;
//    $mipdf->WriteHTML($html,\Mpdf\HTMLParserMode::HTML_BODY);
//    Generamos el PDF
     $mipdf->Output($destino."/".$datos['referencia'].".pdf",\Mpdf\Output\Destination::FILE);
};

function enviaPDF($plantilla,$datos,$destino,$emailDestino,$asunto,$cuerpo){
    //    ob_start();
    //    require_once $plantilla;
    //    $html=ob_get_clean();
    //    
        //Pasamos esa vista a PDF
         
        //Le indicamos el tipo de hoja y la codificación de caracteres
        $html = file_get_contents($plantilla);
        
        //datos en html
        $salida = $html;
        foreach($datos as $fila=>$contenido){
            $salida = str_replace('${'.$fila.'}',$contenido,$salida);
        }
        $mipdf= new \Mpdf\Mpdf();
    //    $estilo = file_get_contents('plantilla/css.css');
    //    //Escribimos el contenido en el PDF
        $mipdf->WriteHTML($salida);
        $mipdf->allow_charset_conversion=true;
    //    $mipdf->WriteHTML($html,\Mpdf\HTMLParserMode::HTML_BODY);
    //    Generamos el PDF
         $mipdf->Output($destino."/".$datos['referencia'].".pdf",\Mpdf\Output\Destination::FILE);
         $fila = $destino."/".$datos['referencia'].".pdf";
         email($emailDestino,$asunto,$fila,$cuerpo);
    };



function fechaEUR($fecha){
    $fechaArray = explode("-",$fecha);
    return $fechaArray[2]."/".$fechaArray[1]."/".$fechaArray[0];
};



// Consulta Campo por id en cualquier Tabla

if(isset($_POST['registroID'])){
    $base = new BD();
    $respuesta = $base->registroID($_POST['tabla'],$_POST['id']);
    echo json_encode($respuesta);
            
}

// Consulta registtro por id en cualquier Tabla

if(isset($_POST['consultaID'])){
    $base = new BD();
    $respuesta = $base->consultaID($_POST['tabla'],$_POST['id'],$_POST['campo']);
    echo $respuesta;
            
}

if(isset($_POST['registro'])){
    $base = new BD();
    $strDatos = str_replace('\"','',$_POST['datos']);
    $stringDatos = explode(',',$strDatos);
    $strKeys = str_replace('\"','',$_POST['keys']);
    $stringKeys = explode(",",$strKeys);
    $numDatos = count($stringDatos);
    $respuesta = $base->nuevoRegistro($_POST['tabla'],$stringKeys,$stringDatos);
    echo $respuesta;
}

// Modifica registtro por id en cualquier Tabla

if(isset($_POST['modificaID'])){
    $base = new BD();
    $respuesta = $base->modificaID($_POST['tabla'],$_POST['id'],$_POST['campo'],$_POST['valor']);
    echo $respuesta;
            
}

// Consulta MySQl Generica (NO ABUSAR - LENTA RESPUESTAS)

if(isset($_POST['selectMYSQL'])){
    $base = new BD();
    $respuesta = $base->selectMYSQL($_POST['select'],$_POST['tabla'],$_POST['where']);
    if($_POST['esArray']){
        echo json_encode($respuesta);
    }else{
        echo $respuesta[0][0];
    } 
}

// Consulta MySQl Generica (NO ABUSAR - LENTA RESPUESTAS)

if(isset($_POST['queryString'])){
    $base = new BD();
    $respuesta = $base->query($_POST['queryString']);
    if($_POST['esArray']){
        echo json_encode($respuesta);
    }else{
        echo $respuesta[0][0];
    } 
}


// Borrar registro de cualquier tabla por ID 

if(isset($_POST['borrarID'])){
    $base = new BD();
    $respuesta = $base->borrarID($_POST['tabla'],$_POST['id']);
    echo $respuesta;   
}

if(isset($_POST['borrarDocumento'])){
    //localizamos el nombre del documento
    //buscamos el id y su extension
    $base = new BD();
    $documento = $base->registroID("documento",$_POST['id']);
    $fichero = $documento['id'].".".$documento['extension'];
    var_dump($fichero);
    unlink("../files/".$fichero);
    echo "ok";  
}


//METODOS POST

    //Acceso Login
if (isset($_POST['accesoLogin'])) {
    $Logueado = new login();
    $usuFront = $_POST['usuarioEmail'];
    $passFront = $_POST['password'];
    $hash = $Logueado->acceder($usuFront, $passFront);
    $base = new BD();
    $tercero = $base->consultaID("usuario", $Logueado->usuario($usuFront)['id'], "tercero_id");
    $activo = $base->consultaID("tercero",$tercero,"activo");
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
    $direccion = $_POST['direccion'];
    $formaPago = $_POST['formaPago'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $nif = $_POST['nif'];
    $NombreRolTercero = $_POST['tipo'];
    $usuarioCreador = $_SESSION['usuario']['id'];
    //Inyección
    
    if ($NombreRolTercero == "administrador"){
        $tipo = "1";
    }elseif ($NombreRolTercero == "propietario"){
        $tipo = "2";
    }else{
        $tipo = "3";
    }
    $ObjetoUsuario= new usuario(); 
    
    // CREACION DE TERCERO
    $id = $ObjetoUsuario->NuevoTercero($nombre,$apellido1,$apellido2,
            $iban,$direccion,$formaPago,$email,$telefono,$nif,$tipo,$usuarioCreador);
    
    // CREACION DE USUARIO
    $ObjetoUsuario->NuevoUsuario($email, $id, $tipo, $usuarioCreador);
    
    // ENVIO DE CONTRASEÑA
    $ObjetoUsuario->envioPass($email,"../inc/usuario/plantillaemail.html","Bienvenidos a Morriña");
    echo $id; 
   
    
}

//Solicitar cambio de contraseña

if(isset($_POST['solicitaPass'])){
    $email = $_POST['email'];
    $objetoUsuario = new usuario();
    $objetoUsuario->envioPass($email,"../inc/usuario/emailpass.html","Morriña Real Estate: Cambio de Contraseña");
    echo "ok";
}

//Modifica Usuario

if (isset($_POST['modificaUsuario'])) {
    //datos
    $nombre = $_POST['nombre'];
    $apellido1 = $_POST['apellido1'];
    $apellido2 = $_POST['apellido2'];
    $iban = $_POST['iban'];
    $direccion = $_POST['direccion'];
    $formaPago = $_POST['formaPago'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $nif = $_POST['nif'];
    $tercero = $_POST['tercero'];
    $usuarioCreador = $_SESSION['usuario']['id'];
    //Inyección
    if ($NombreRolTercero == "administrador"){
        $tipo = "1";
    }elseif ($NombreRolTercero == "propietario"){
        $tipo = "2";
    }else{
        $tipo = "3";
    }
    $ObjetoUsuario= new usuario(); 
    
    // CREACION DE TERCERO
    $salida = $ObjetoUsuario->modificaTercero($tercero,$nombre,$apellido1,$apellido2,
            $iban,$direccion,$formaPago,$email,$telefono,$nif,$tipo,$usuarioCreador);
    
    // CREACION DE USUARIO
    $ObjetoUsuario->modificaUsuario($tercero, $email);
    
    // ENVIO DE CONTRASEÑA
    echo $salida;
    
}


    // Genera Contraseña

if(isset($_POST['cambiapass'])){
    //Verifica post-email
    $verificaHash = password_verify($_POST['email'], $_POST['hash']);
    if($verificaHash){
        $ObjetoUsuario = new usuario();
        $cambiaPass = $ObjetoUsuario->cambiaPass($_POST['email'],$_POST['pass']);
        echo "ok";
    }else{
        echo "No se puede verificar el email.";
    }
}

    //listado propietario

if(isset($_POST['verPropietarios'])){
    $ObjetoUsuario = new usuario();
    $listadoPropietario =  $ObjetoUsuario->listadoPropietario();
    echo json_encode($listadoPropietario);
}


    //Ingresar Vivienda

if(isset($_POST['ingresaVivienda'])){
    $direccion = $_POST['direccionVivienda'];
    $superficieVivienda = $_POST['superficieVivienda'];
    $bagnosVivienda = $_POST['bagnosVivienda'];
    $propietarioVivienda = $_POST['propietarioVivienda'];
    $habitacionesVivienda = $_POST['habitacionesVivienda'];
    $suministrosVivienda = $_POST['suministrosVivienda'];
    $colorVivienda = $_POST['colorVivienda'];
    $usuarioCreador = $_SESSION['usuario']['id'];
    // Inyección SQL
    $objetoVivienda = new vivienda();
    $id = $objetoVivienda->nuevaVivienda($direccion,$superficieVivienda,$bagnosVivienda,$propietarioVivienda,$habitacionesVivienda,$suministrosVivienda,$usuarioCreador,$colorVivienda);
    echo $id;
};

    //Modificar Vivienda

if(isset($_POST['modificaVivienda'])){
    $id = $_POST['viviendaId'];
    $direccion = $_POST['direccionVivienda'];
    $superficieVivienda = $_POST['superficieVivienda'];
    $bagnosVivienda = $_POST['bagnosVivienda'];
    $propietarioVivienda = $_POST['propietarioVivienda'];
    $habitacionesVivienda = $_POST['habitacionesVivienda'];
    $suministrosVivienda = $_POST['suministrosVivienda'];
    $colorVivienda = $_POST['colorVivienda'];
    $usuarioCreador = $_SESSION['usuario']['id'];
    // Inyección SQL
    $objetoVivienda = new vivienda();
    $id = $objetoVivienda->modificaVivienda($id,$direccion,$superficieVivienda,$bagnosVivienda,$propietarioVivienda,$habitacionesVivienda,$suministrosVivienda,$colorVivienda,$usuarioCreador);
    echo $id;
};

//listado Viviendas

if(isset($_POST['listadoVivienda'])){
    $ObjetoVivienda = new vivienda();
    $listadoVivienda =  $ObjetoVivienda->listadoVivienda();
    echo json_encode($listadoVivienda);
}

//listado Inquilino
if(isset($_POST['listadoInquilino'])){
    $ObjetoInquilino = new usuario();
    $listadoInquilino =  $ObjetoInquilino->listadoInquilino();
    echo json_encode($listadoInquilino);
}


    // Datos vivienda
if(isset($_POST['verVivienda'])){
    $ObjetoVivienda = new vivienda();
    $listadoVivienda =  $ObjetoVivienda->datosVivienda($_POST['vivienda_id']);
    echo json_encode($listadoVivienda);
};

    //Actualizar Config

if(isset($_POST['config-contrato'])){
      //Var_dump($_FILES);
    if (move_uploaded_file($_FILES["contrato"]["tmp_name"], "../files/plantillacontrato.docx")) {
        echo "Cambiado Correctamente";
    } else {
        echo "Ha ocurrido un error";
    }
};

if(isset($_POST['config-factura'])){
      //Var_dump($_FILES);
    if (move_uploaded_file($_FILES["factura"]["tmp_name"], "../files/plantillafactura.docx")) {
        echo "Cambiado Correctamente";
    } else {
        echo "Ha ocurrido un error";
    }
};

if(isset($_POST['config-contrato-inquilino'])){
      //Var_dump($_FILES);
    if (move_uploaded_file($_FILES["contratoInquilino"]["tmp_name"], "../files/plantillaContratoInquilino.docx")) {
        echo "Cambiado Correctamente";
    } else {
        echo "Ha ocurrido un error";
    }
};

if(isset($_POST['config-factura-inquilino'])){
      //Var_dump($_FILES);
    if (move_uploaded_file($_FILES["facturaInquilino"]["tmp_name"], "../files/plantillaFacturaInquilino.docx")) {
        echo "Cambiado Correctamente";
    } else {
        echo "Ha ocurrido un error";
    }
};

// CONTRATOS
   //Nuevo contrato
if(isset($_POST['nuevo-Contrato'])){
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
    $plantillaWord->setValue('nombrePropietario',$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2']);
    $plantillaWord->setValue('domicilioPropietario',$datosPropietario['direccion']);
    $plantillaWord->setValue('cif',$datosPropietario['nif']);
    $plantillaWord->setValue('clausulaIncl',strval($_POST['clausulaInc']));
    $plantillaWord->setValue('clausulaExc',strval($_POST['ClausulaExc']));
    $plantillaWord->setValue('finicio',fechaEUR($_POST['finicio']));
    $plantillaWord->setValue('ffinal',fechaEUR($_POST['ffinal']));
    $plantillaWord->setValue('periodo',$_POST['periodo']);
    $plantillaWord->setValue('importe',$_POST['Importe']);
    $plantillaWord->setValue('ffinal',fechaEUR($_POST['ffinal']));
       // Grabar
    $plantillaWord->saveAs('../files/contratosPropietarios/contrato-'.$id.'.docx');
       // Registrar Documento (FALTA)
       // Generar Factura (FALTA)
       // Revisar vigencia
       if($datosContrato['vigente'] == 1){
           $objetoContrato->vigencia($id,$datosContrato['vivienda_id']); 
       }
        
    echo $id;
}


    //Lista Contrato
if(isset($_POST['listadoContrato'])){
    // Cribar si hay viviendas o no para filtrar
    if(empty($_POST['vivienda_id'])){
        $vivienda = "vacio";
    }else{
        $vivienda = $_POST['vivienda_id'];
    }
    
    // Cribar si hay propietarios o no para filtrar
    if(empty($_POST['propietario_id'])){
        $propietario = "vacio";
    }else{
        $propietario = $_POST['propietario_id'];
    }
    // Realizar Read
    $objetoContrato = new contrato();
    $listadoContrato = $objetoContrato->listar($vivienda,$propietario);
    echo json_encode($listadoContrato);
    
};

        //modificar contrato
if(isset($_POST['modificarContrato'])){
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
    $plantillaWord->setValue('nombrePropietario',$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2']);
    $plantillaWord->setValue('domicilioPropietario',$datosPropietario['direccion']);
    $plantillaWord->setValue('cif',$datosPropietario['nif']);
    $plantillaWord->setValue('clausulaIncl',strval($_POST['clausulaInc']));
    $plantillaWord->setValue('clausulaExc',strval($_POST['ClausulaExc']));
    $plantillaWord->setValue('finicio',$_POST['finicio']);
    $plantillaWord->setValue('ffinal',$_POST['ffinal']);
    $plantillaWord->setValue('periodo',$_POST['periodo']);
    $plantillaWord->setValue('importe',$_POST['Importe']);
    $plantillaWord->setValue('ffinal',$_POST['ffinal']);
       // Grabar
    $plantillaWord->saveAs('../files/contratosPropietarios/contrato-'.$id.'.docx');
    echo $id;
}

 //Nuevo factura
if(isset($_POST['nueva-Factura'])){
    $datosFactura = $_POST;
    $datosFactura['usuario'] = $_SESSION['usuario']['id'];
    $objetoFactura = new contrato();
    //Añadimos Factura o Recibo
    $id = $objetoFactura->nuevaFactura($datosFactura);
    
       // Añadir Conta
        
    echo $id;
}


        //Listado Factura Propietario
if(isset($_POST['listadoFactura'])){
    // Cribar si hay viviendas o no para filtrar
    if(empty($_POST['vivienda_id'])){
        $vivienda = "vacio";
    }else{
        $vivienda = $_POST['vivienda_id'];
    }
    
    // Cribar si hay propietarios o no para filtrar
    if(empty($_POST['propietario_id'])){
        $propietario = "vacio";
    }else{
        $propietario = $_POST['vivienda_id'];
    }
    // Realizar Read
    $objetoContrato = new contrato();
    $listadoContrato = $objetoContrato->listarFactura($vivienda,$propietario);
    echo json_encode($listadoContrato);
    
};
      

//modificar factura
if(isset($_POST['modificarFactura'])){
    $datosFactura = $_POST;
    $objetoFactura = new contrato();
    //Modificar Factura
    $id = $objetoFactura->modificarFactura($datosFactura);
    echo $id;
};

//eliminar factura
if(isset($_POST['elimFactura'])){
    $idFactura = $_POST['factura_id'];
    $objetoFactura = new contrato();
    //elimina Factura
    $objetoFactura->eliminaFactura($idFactura);
    
    echo "ok";
};


//Generar PDF Factura
if(isset($_POST['pdfFactura'])){
  $Cliente = new BD();
  $datos = $Cliente->registroID('facturaProp', $_POST['factura_id']);
  $datosCliente = $Cliente->registroID('tercero', $datos['propietario_id']);
  //Preparación de datos
  $fechaSalida = date_create_from_format('Y-m-d',$datos['fecha']);
  $datos['fechaDocumento'] = date_format($fechaSalida,'d-m-Y');
  $datos['nombrePropietario'] = $datosCliente['nombre']." ".$datosCliente['apellido1']." ".$datosCliente['apellido2'];
  $datos['nifPropietario'] = $datosCliente['nif'];
  $datos['direccionPropietario'] = $datosCliente['direccion'];
  $datos['emailPropietario'] = $datosCliente['email'];
  $datos['factura'] = $datos['referencia'];
  $datos['bi'] = $datos['importe']." €";
  $datos['importeIVA'] = round($datos['importe']*$datos['iva']/100,2)." €";
  $datos['total'] = round($datos['importe']*(100+$datos['iva'])/100,2)." €";
  $datos['ivaSalida'] = $datos['iva']." %";
  if($datos['iva'] == 0){
      $datos['tipo'] = "RECIBO";
  }else{
      if($datos['bi']>0){
        $datos['tipo'] = "FACTURA";
      }else{
        $datos['tipo'] = "ABONO";  
      }
  }
  
  crearPDF('plantilla/factura/plantillaFactura.html',$datos,"../files/facturaPropietario");
  echo $datos['referencia'].".pdf";
};

//subir Documentos
if(isset($_POST['documentoSubir'])){
    // Añadimos
    $datos = $_POST;
    $datos['usuario'] = $_SESSION['usuario']['id'];
    $docObjeto = new documento();
    // Recorremos Archivos: Registramos y subimos.
    $salida = "";
    foreach($_FILES['archivos']['name'] as $file=>$valor){
        //Imputar en Mysql
        $fichero =  explode(".", $_FILES["archivos"]["name"][$file]);//dividimos nombre y extension
        $numExtension =count($fichero)-1;// por si el archivo tienes varios puntos.
        $datos['nombre'] = $datos['nombre'];
        
        if($_FILES["archivos"]["size"][$file]>15485760){
            $salida.="el archivo ".$_FILES['archivos']['name'][$file]." supera 15 Mbs.";
            $id = "error";
        }else{
            $id = $docObjeto->nuevoDoc($datos,$fichero[$numExtension]);
        }
        

        if ($id == "error"){
            $salida.=" Se ha producido un error al registrar el archivo ".$_FILES['archivos']['name'][$file]." ";
            echo $errores;
        }else{
            //subimos el fichero
            if (move_uploaded_file($_FILES["archivos"]["tmp_name"][$file], "../files/$id.".$fichero[1])) {
                $salida .= $_FILES['archivos']['name'][$file]." Subido Correctamente <br>";
            } else {
                $salida .= "Ha ocurrido un error en la subida de ".$_FILES['archivos']['name'][$file]." ";
                $docObjeto->borrar($id);
            }
        }  
    }
    if(empty($salida)){
        echo "Subido correctamente. <br>";
    }else{
        echo $salida;
    }
};

//listado Documentos
if(isset($_POST['listadoDocumentos'])){
    $datos = $_POST;
    $docObjeto = new documento();
    $listado = $docObjeto->listar($datos);
    echo json_encode($listado);
};


//Listado de Inquilinos sin viviendas
if(isset($_POST['inquilinosLibres'])){
    $ObjetoUsuario = new usuario();
    $Inquilinolibres =  $ObjetoUsuario->inquilinosLibres();
    echo json_encode($Inquilinolibres);
}

// CONTRATOS INQUILINOS
   //Nuevo contrato Inquilino
if(isset($_POST['nuevo-Contrato-Inquilino'])){
    $datosContrato = $_POST;
    $datosContrato['usuario'] = $_SESSION['usuario']['id'];
    if($datosContrato['contratoPropietario'] == 'on'){
        $datosContrato['contratoPropietario'] = '1';
    }else{
        $datosContrato['contratoPropietario'] = '0';
    }
    $objetoContrato = new contratoInquilino();
    //Add Nuevo Contrato
    $id = $objetoContrato->nuevoContrato($datosContrato);
    // Crear contrato Propietario
    if($datosContrato['contratoPropietario'] == '1'){
        //Creamos contrato al Propietario
        $keys = ['vigente','vivienda_id','propietario_id','finicio','ffin','periodo','importe','IVA','clausulaInc','ClausulaExc','autofactura','firma','creador_id'];
        $base = new BD();
        $propietario_id = $base->consultaID("vivienda",$datosContrato['vivienda_id'],"propietario_id");
        $direccion = $base->consultaID("vivienda",$datosContrato['vivienda_id'],"direccion");
        $valores = ['1',$datosContrato['vivienda_id'],$propietario_id,$datosContrato['finicio'],$datosContrato['ffinal'],'mensual',$datosContrato['Importe'],'21','','','1','1',$datosContrato['usuario']];
        $contId = $base->nuevoRegistro("contratoPropietario", $keys,$valores);

        //si hay algún contrato Propietario-Vivienda anterior, lo desvinculamos
        $vigencia = $base->query('UPDATE contratoPropietario SET vigente = 0 WHERE id !='.$contId);
        
        // Creamos word


        // Creamos la factura al cliente
        $facturaClass = new contrato();
        $valoresFactura = [
            'vivienda_id'=> $datosContrato['vivienda_id'],
            'propietario_id' => $propietario_id,
            'fecha' =>$datosContrato['finicio'],
            'descripcion'=>'Servicios realizados de gestión patrimonial en vivienda sita en '.$direccion, 
            'importe' =>$datosContrato['Importe'],
            'iva'=>'21',
            'observaciones' =>'',
            'usuario' => $datosContrato['usuario']
        ]; 
        $facturaId = $facturaClass->nuevaFactura($valoresFactura);
        $keys = ['fecha','nombre','descripcion','categoria','tipo','importe','idInquilino','idPropietario','idVivienda'];
        $datos = [
            $datosContrato['finicio'],
            'Servicios Morriña',
            "Documento nº ".$facturaId,
            "Otros","0",
            $datosContrato['Importe']*1.21,
            "0",
            $propietario_id,
            $datosContrato['vivienda_id']];
        $apunte = $base->nuevoRegistro("contabilidad", $keys,$datos);
            // Creamos Contrato Propietario en word
        // Crear Contrato Word
            $phpWord = new \PhpOffice\PhpWord\PhpWord();
            $plantillaWord = new \PhpOffice\PhpWord\TemplateProcessor('../files/plantillacontrato.docx');
                // Cargo Datos
            $vivienda = new vivienda();
            $datosVivienda = $vivienda->datosVivienda($datosContrato['vivienda_id']);
            $propietario = new usuario();
            $datosPropietario = $propietario->datosUsuario($datosVivienda[0]['propietario_id']);
            $plantillaWord->setValue('nombrePropietario',$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2']);
            $plantillaWord->setValue('domicilioPropietario',$datosPropietario['direccion']);
            $DatosPdf['domicilioPropietario']= $datosPropietario['direccion'];
            $plantillaWord->setValue('cif',$datosPropietario['nif']);
            $plantillaWord->setValue('clausulaIncl',"");
            $plantillaWord->setValue('clausulaExc',"");
            $plantillaWord->setValue('finicio',fechaEUR($datosContrato['finicio']));
            $plantillaWord->setValue('ffinal',fechaEUR($datosContrato['ffinal']));
            $plantillaWord->setValue('periodo','anual');
            $plantillaWord->setValue('importe',$datosContrato['Importe']);
            $plantillaWord->setValue('ffinal',fechaEUR($datosContrato['ffinal']));
            // Grabar
            $plantillaWord->saveAs('../files/contratosPropietarios/contrato-'.$contId.'.docx');

    }
        

    //$phpWord = new \PhpOffice\PhpWord\PhpWord();
        //Carga PLantilla
    $plantillaWord = new PhpOffice\PhpWord\TemplateProcessor('../files/plantillaContratoInquilino.docx');
        // Cargo Datos
    $base  = new BD();    
    $datosContrato = $base->registroID("contratoUsuario", $id);
    $DatosPdf = array_merge($datosContrato, $DatosPdf);
    $datosPropietario = $base->registroID("tercero", $datosContrato['propietario_id']);
    $DatosPdf = array_merge($datosPropietario, $DatosPdf);
    $datosInquilino = $base->registroID("tercero", $datosContrato['inquilino_id']);
    $DatosPdf = array_merge($datosInquilino, $DatosPdf);
    $datosVivienda = $base->registroID("vivienda", $datosContrato['vivienda_id']);
    $DatosPdf = array_merge($datosVivienda, $DatosPdf);
    //campos a cambiar
    // CONTRATO
    //aval
    if ($datosContrato['avalista'] == ""){
        $plantillaWord->setValue('aval',"");
        $DatosPdf['aval']= "";
    }else{
        $plantillaWord->setValue('aval',"En dicho contrato se denomina como avalista a D.Dña: ".$datosContrato['avalista']." siendo su DNI/CIF ".$datosContrato['cif_avalista']);
        $DatosPdf['aval']= "En dicho contrato se denomina como avalista a D.Dña: ".$datosContrato['avalista']." siendo su DNI/CIF ".$datosContrato['cif_avalista'];
    }
    //representacion
    if ($datosContrato['representante'] == ""){
        $plantillaWord->setValue('representacion',"");
        $DatosPdf['representacion']= "";
    }else{
        $plantillaWord->setValue('representacion',"La propiedad será representada en este contrato por D. ".$datosContrato['representante'].", teniendo el poder suficiente, con DNI/CIF ".$datosContrato['cif_representante']);
        $DatosPdf['representacion']= "La propiedad será representada en este contrato por D. ".$datosContrato['representante'].", teniendo el poder suficiente, con DNI/CIF ".$datosContrato['cif_representante'];

    }
    $plantillaWord->setValue('incluye',$datosContrato['clausulaInc']);
    $DatosPdf['incluye']=$datosContrato['clausulaInc'];
    $plantillaWord->setValue('excluye',$datosContrato['clausulaExc']);
    $DatosPdf['excluye']=$datosContrato['clausulaExc'];
    $plantillaWord->setValue('finicio',date("d-m-Y", strtotime($datosContrato['finicio'])));
    $DatosPdf['finicio']=date("d-m-Y", strtotime($datosContrato['finicio']));
    $plantillaWord->setValue('inventario',$datosContrato['inventario']);
    $DatosPdf['inventario']=strtotime($datosContrato['inventario']);

    if($datosContrato['periodo'] == "mensual"){
        $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;  
        $plantillaWord->setValue('importe',$total);
        $DatosPdf['importe']=$total;
        $plantillaWord->setValue('pagoAnual',$total*12);
        $DatosPdf['importe']=$total*12;
    }else{
        $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;  
        $plantillaWord->setValue('importe',$total/12);
        $DatosPdf['importe']=$total/12;
        $plantillaWord->setValue('pagoAnual',$total);
        $DatosPdf['pagoAnual']=$total;
    }
    $fecha = explode("-",$datosContrato['finicio']);
    $mes = $base ->query("SELECT nombre FROM meses where mes =".$fecha[1]);
    $plantillaWord->setValue('mes',$mes[0][0]);
    $DatosPdf['mes']=$$mes[0][0];
    //INQUILINO
    $plantillaWord->setValue('direccionInquilino',$datosInquilino['direccion']);
    $DatosPdf['direccionInquilino']=$datosInquilino['direccion'];
    $plantillaWord->setValue('emailInquilino',$datosInquilino['email']);
    $DatosPdf['emailInquilino']=$datosInquilino['email'];
    $plantillaWord->setValue('nifInquilino',$datosInquilino['nif']);
    $DatosPdf['nifInquilino']=$datosInquilino['nif'];
    $plantillaWord->setValue('nombreInquilino',$datosInquilino['nombre']." ".$datosInquilino['apellido1']." ".$datosInquilino['apellido2']);
    $DatosPdf['nombreInquilino']=$datosInquilino['nombre']." ".$datosInquilino['apellido1']." ".$datosInquilino['apellido2'];
    $plantillaWord->setValue('telefonoInquilino',$datosInquilino['telefono']);
    $DatosPdf['telefonoInquilino']=$datosInquilino['telefono'];
    //PROPIETARIO
    $plantillaWord->setValue('direccionPropietario',$datosPropietario['direccion']);
    $DatosPdf['direccionPropietario']=$datosPropietario['direccion'];
    $plantillaWord->setValue('correoPropietario',$datosPropietario['email']);
    $DatosPdf['correoPropietario']=$datosPropietario['email'];
    $plantillaWord->setValue('nifPropietario',$datosPropietario['nif']);
    $DatosPdf['nifPropietario']=$datosPropietario['nif'];
    $plantillaWord->setValue('nombrePropietario',$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2']);
    $DatosPdf['nombrePropietario']=$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2'];
    $plantillaWord->setValue('telefonoPropietario',$datosPropietario['telefono']);
    $DatosPdf['telefonoPropietario']=$datosPropietario['telefono'];
    //VIVIENDA
    $plantillaWord->setValue('direccion',$datosVivienda['direccion']);
    $DatosPdf['direccion']=$datosVivienda['direccion'];
    $plantillaWord->setValue('m2',$datosVivienda['superficie']);
    $DatosPdf['m2']=$datosVivienda['superficie'];
       // Grabar
   
     
    //CCC
    if (empty($datosContrato['ccc']) || is_null($datosContrato['ccc']) ){
        $plantillaWord->setValue('ccc',$datosPropietario['iban']);
        $DatosPdf['ccc']=$datosVivienda['iban'];
    }else{
        $plantillaWord->setValue('ccc',$datosContrato['ccc']);
        $DatosPdf['ccc']=$datosVivienda['ccc'];
    }
    $plantillaWord->saveAs('../files/contratoInquilino/contratoInquilino-'.$id.'.docx');
    $DatosPdf['referencia']=$id;
     crearPDF('plantilla/parte/contratoInquilino.html',$DatosPdf,"../files/contratoInquilino") ;
       echo $id;
}


 //Lista Contrato Inquilino
if(isset($_POST['listadoContratoInquilino'])){
    // Cribar si hay viviendas o no para filtrar
    if(empty($_POST['vivienda_id'])){
        $vivienda = "vacio";
    }else{
        $vivienda = $_POST['vivienda_id'];
    }
    
    // Cribar si hay propietarios o no para filtrar
    if(empty($_POST['propietario_id'])){
        $propietario = "vacio";
    }else{
        $propietario = $_POST['vivienda_id'];
    }
    // Realizar Read
    $objetoContrato = new contratoInquilino();
    $listadoContrato = $objetoContrato->listar($vivienda,$propietario);
    echo json_encode($listadoContrato);
    
};


  //modificar contrato
if (isset($_POST['modificarContratoInquilino'])){
    $datosContrato = $_POST;
    $datosContrato['usuario'] = $_SESSION['usuario']['id'];
    if($datosContrato['contratoPropietario'] == 'on'){
        $datosContrato['contratoPropietario'] = '1';
    }else{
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
        $base  = new BD();    
        $datosContrato = $base->registroID("contratoUsuario", $id);
        $datosPropietario = $base->registroID("tercero", $datosContrato['propietario_id']);
        $datosInquilino = $base->registroID("tercero", $datosContrato['inquilino_id']);
        $datosVivienda = $base->registroID("vivienda", $datosContrato['vivienda_id']);
        //campos a cambiar
        // CONTRATO
        //aval
        if ($datosContrato['avalista'] == ""){
            $plantillaWord->setValue('aval',"");
        }else{
            $plantillaWord->setValue('aval',"En dicho contrato se denomina como avalista a D.Dña: ".$datosContrato['avalista']." siendo su DNI/CIF ".$datosContrato['cif_avalista']);
        }
        //representacion
        if ($datosContrato['representante'] == ""){
            $plantillaWord->setValue('representacion',"");
        }else{
            $plantillaWord->setValue('representacion',"La propiedad será representada en este contrato por D. ".$datosContrato['representante'].", teniendo el poder suficiente, con DNI/CIF ".$datosContrato['cif_representante']);
        }
        $plantillaWord->setValue('incluye',$datosContrato['clausulaInc']);
        $plantillaWord->setValue('excluye',$datosContrato['clausulaExc']);
        $plantillaWord->setValue('finicio',date("d-m-Y", strtotime($datosContrato['finicio'])));
        $plantillaWord->setValue('inventario',$datosContrato['inventario']);
        if($datosContrato['periodo'] == "mensual"){
            $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;  
            $plantillaWord->setValue('importe',$total);
            $plantillaWord->setValue('pagoAnual',$total*12);
        }else{
            $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;  
            $plantillaWord->setValue('importe',$total/12);
            $plantillaWord->setValue('pagoAnual',$total);
        }
        $fecha = explode("-",$datosContrato['finicio']);
        $mes = $base ->query("SELECT nombre FROM meses where mes =".$fecha[1]);
        $plantillaWord->setValue('mes',$mes[0][0]);
        //INQUILINO
        $plantillaWord->setValue('direccionInquilino',$datosInquilino['direccion']);
        $plantillaWord->setValue('emailInquilino',$datosInquilino['email']);
        $plantillaWord->setValue('nifInquilino',$datosInquilino['nif']);
        $plantillaWord->setValue('nombreInquilino',$datosInquilino['nombre']." ".$datosInquilino['apellido1']." ".$datosInquilino['apellido2']);
        $plantillaWord->setValue('telefonoInquilino',$datosInquilino['telefono']);
        //PROPIETARIO
        $plantillaWord->setValue('direccionPropietario',$datosPropietario['direccion']);
        $plantillaWord->setValue('correoPropietario',$datosPropietario['email']);
        $plantillaWord->setValue('nifPropietario',$datosPropietario['nif']);
        $plantillaWord->setValue('nombrePropietario',$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2']);
        $plantillaWord->setValue('telefonoPropietario',$datosPropietario['telefono']);
        //VIVIENDA
        $plantillaWord->setValue('direccion',$datosVivienda['direccion']);
        $plantillaWord->setValue('m2',$datosVivienda['superficie']);

        //CCC

        if (empty($datosContrato['ccc']) || is_null($datosContrato['ccc']) ){
            $plantillaWord->setValue('ccc',$datosPropietario['iban']);
        }else{
            $plantillaWord->setValue('ccc',$datosContrato['ccc']);
        }
       // Grabar
         $plantillaWord->saveAs('../files/contratoInquilino/contratoInquilino-'.$id.'.docx');
       // Revisar vigencia
       if($datosContrato['vigente'] == 1){
           $objetoContrato->vigencia($id,$datosContrato['vivienda_id']); 
       }
       // Generar Factura (FALTA)
       
       
        
    echo $id;
}

 //Nuevo contrato Inquilino
 if(isset($_POST['nuevo-Contrato-Inquilino'])){
    $datosContrato = $_POST;
    $datosContrato['usuario'] = $_SESSION['usuario']['id'];
    if($datosContrato['contratoPropietario'] == 'on'){
        $datosContrato['contratoPropietario'] = '1';
    }else{
        $datosContrato['contratoPropietario'] = '0';
    }
    //$objetoContrato = new contratoInquilino();
    //Add Nuevo Contrato
    $id = $objetoContrato->nuevoContrato($datosContrato);


    //$phpWord = new \PhpOffice\PhpWord\PhpWord();
        //Carga PLantilla
    $plantillaWord = new PhpOffice\PhpWord\TemplateProcessor('../files/plantillaContratoInquilino.docx');
        // Cargo Datos
    $base  = new BD();    
    $datosContrato = $base->registroID("contratoUsuario", $id);
    $DatosPdf = array_merge($datosContrato, $DatosPdf);
    $datosPropietario = $base->registroID("tercero", $datosContrato['propietario_id']);
    $DatosPdf = array_merge($datosPropietario, $DatosPdf);
    $datosInquilino = $base->registroID("tercero", $datosContrato['inquilino_id']);
    $DatosPdf = array_merge($datosInquilino, $DatosPdf);
    $datosVivienda = $base->registroID("vivienda", $datosContrato['vivienda_id']);
    $DatosPdf = array_merge($datosVivienda, $DatosPdf);
    //campos a cambiar
    // CONTRATO
    //aval
    if ($datosContrato['avalista'] == ""){
        $plantillaWord->setValue('aval',"");
        $DatosPdf['aval']= "";
    }else{
        $plantillaWord->setValue('aval',"En dicho contrato se denomina como avalista a D.Dña: ".$datosContrato['avalista']." siendo su DNI/CIF ".$datosContrato['cif_avalista']);
        $DatosPdf['aval']= "En dicho contrato se denomina como avalista a D.Dña: ".$datosContrato['avalista']." siendo su DNI/CIF ".$datosContrato['cif_avalista'];
    }
    //representacion
    if ($datosContrato['representante'] == ""){
        $plantillaWord->setValue('representacion',"");
        $DatosPdf['representacion']= "";
    }else{
        $plantillaWord->setValue('representacion',"La propiedad será representada en este contrato por D. ".$datosContrato['representante'].", teniendo el poder suficiente, con DNI/CIF ".$datosContrato['cif_representante']);
        $DatosPdf['representacion']= "La propiedad será representada en este contrato por D. ".$datosContrato['representante'].", teniendo el poder suficiente, con DNI/CIF ".$datosContrato['cif_representante'];

    }
    $plantillaWord->setValue('incluye',$datosContrato['clausulaInc']);
    $DatosPdf['incluye']=$datosContrato['clausulaInc'];
    $plantillaWord->setValue('excluye',$datosContrato['clausulaExc']);
    $DatosPdf['excluye']=$datosContrato['clausulaExc'];
    $plantillaWord->setValue('finicio',date("d-m-Y", strtotime($datosContrato['finicio'])));
    $DatosPdf['finicio']=date("d-m-Y", strtotime($datosContrato['finicio']));
    $plantillaWord->setValue('inventario',$datosContrato['inventario']);
    $DatosPdf['inventario']=strtotime($datosContrato['inventario']);

    if($datosContrato['periodo'] == "mensual"){
        $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;  
        $plantillaWord->setValue('importe',$total);
        $DatosPdf['importe']=$total;
        $plantillaWord->setValue('pagoAnual',$total*12);
        $DatosPdf['importe']=$total*12;
    }else{
        $total = $datosContrato['importe'] * (100 + $datosContrato['IVA']) / 100;  
        $plantillaWord->setValue('importe',$total/12);
        $DatosPdf['importe']=$total/12;
        $plantillaWord->setValue('pagoAnual',$total);
        $DatosPdf['pagoAnual']=$total;
    }
    $fecha = explode("-",$datosContrato['finicio']);
    $mes = $base ->query("SELECT nombre FROM meses where mes =".$fecha[1]);
    $plantillaWord->setValue('mes',$mes[0][0]);
    $DatosPdf['mes']=$$mes[0][0];
    //INQUILINO
    $plantillaWord->setValue('direccionInquilino',$datosInquilino['direccion']);
    $DatosPdf['direccionInquilino']=$datosInquilino['direccion'];
    $plantillaWord->setValue('emailInquilino',$datosInquilino['email']);
    $DatosPdf['emailInquilino']=$datosInquilino['email'];
    $plantillaWord->setValue('nifInquilino',$datosInquilino['nif']);
    $DatosPdf['nifInquilino']=$datosInquilino['nif'];
    $plantillaWord->setValue('nombreInquilino',$datosInquilino['nombre']." ".$datosInquilino['apellido1']." ".$datosInquilino['apellido2']);
    $DatosPdf['nombreInquilino']=$datosInquilino['nombre']." ".$datosInquilino['apellido1']." ".$datosInquilino['apellido2'];
    $plantillaWord->setValue('telefonoInquilino',$datosInquilino['telefono']);
    $DatosPdf['telefonoInquilino']=$datosInquilino['telefono'];
    //PROPIETARIO
    $plantillaWord->setValue('direccionPropietario',$datosPropietario['direccion']);
    $DatosPdf['direccionPropietario']=$datosPropietario['direccion'];
    $plantillaWord->setValue('correoPropietario',$datosPropietario['email']);
    $DatosPdf['correoPropietario']=$datosPropietario['email'];
    $plantillaWord->setValue('nifPropietario',$datosPropietario['nif']);
    $DatosPdf['nifPropietario']=$datosPropietario['nif'];
    $plantillaWord->setValue('nombrePropietario',$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2']);
    $DatosPdf['nombrePropietario']=$datosPropietario['nombre']." ".$datosPropietario['apellido1']." ".$datosPropietario['apellido2'];
    $plantillaWord->setValue('telefonoPropietario',$datosPropietario['telefono']);
    $DatosPdf['telefonoPropietario']=$datosPropietario['telefono'];
    //VIVIENDA
    $plantillaWord->setValue('direccion',$datosVivienda['direccion']);
    $DatosPdf['direccion']=$datosVivienda['direccion'];
    $plantillaWord->setValue('m2',$datosVivienda['superficie']);
    $DatosPdf['m2']=$datosVivienda['superficie'];
       // Grabar
   
     
    //CCC
    if (empty($datosContrato['ccc']) || is_null($datosContrato['ccc']) ){
        $plantillaWord->setValue('ccc',$datosPropietario['iban']);
        $DatosPdf['ccc']=$datosVivienda['iban'];
    }else{
        $plantillaWord->setValue('ccc',$datosContrato['ccc']);
        $DatosPdf['ccc']=$datosVivienda['ccc'];
    }
    $plantillaWord->saveAs('../files/contratoInquilino/contratoInquilino-'.$id.'.docx');
    $DatosPdf['referencia']=$id;
     crearPDF('plantilla/parte/contratoInquilino.html',$DatosPdf,"../files/contratoInquilino") ;
       echo $id;
}


//Listado Factura Propietario
if(isset($_POST['listadoFacturaInq'])){
    // Cribar si hay viviendas o no para filtrar
    if(empty($_POST['vivienda_id'])){
        $vivienda = "vacio";
    }else{
        $vivienda = $_POST['vivienda_id'];
    }
    
    // Cribar si hay propietarios o no para filtrar
    if(empty($_POST['propietario_id'])){
        $propietario = "vacio";
    }else{
        $propietario = $_POST['vivienda_id'];
    }
    // Realizar Read
    $objetoContrato = new contratoInquilino();
    $listadoContrato = $objetoContrato->listarFactura($vivienda,$propietario);
    echo json_encode($listadoContrato);
    
};

 //Nuevo factura Inquilino
if(isset($_POST['nueva-factura-Inquilino'])){
    $datosFactura = $_POST;
    $datosFactura['usuario'] = $_SESSION['usuario']['id'];
    $objetoFactura = new contratoInquilino();
    //Añadimos Factura o Recibo
    $id = $objetoFactura->nuevaFactura($datosFactura);
    
    // Añadir Conta
        
    echo $id;
}

//Generar PDF Factura Inquilino
if(isset($_POST['pdfFacturaInq'])){
  $Cliente = new BD();
  $datos = $Cliente->registroID('facturas', $_POST['factura_id']);
  $inquilino = $Cliente->selectMYSQL("inquilino_id", "contratoUsuario", "vigente = 1 AND vivienda_id = ".$datos['vivienda_id']);
  $datosInquilino = $Cliente->registroID('tercero',$inquilino[0][0]);
  //Preparación de datos
  $fechaSalida = date_create_from_format('Y-m-d',$datos['fecha']);
  $datos['fechaDocumento'] = date_format($fechaSalida,'d-m-Y');
  $datos['nombreInquilino'] = $datosInquilino['nombre']." ".$datosInquilino['apellido1']." ".$datosInquilino['apellido2'];
  $datos['direccionInquilino'] = $datosInquilino['direccion'];
  $datos['emailInquilino'] = $datosInquilino['email'];
  $datos['bi'] = $datos['importe']." €";
  $datos['total'] = round($datos['importe']*(100+$datos['iva'])/100,2)." €";
  $datos['referencia'] =  $datos['id'];
  
  crearPDF('plantilla/rec-inquilino/plantillaRecibo.html',$datos,"../files/reciboInquilino");
  echo $datos['id'].".pdf";
};

//modificar factura Inquilinos
if(isset($_POST['modificarFacturaInquilino'])){
    $datosFactura = $_POST;
    $objetoFactura = new contratoInquilino();
    //Modificar Factura
    $id = $objetoFactura->modificarFactura($datosFactura);
    echo $id;
};



//eliminar factura Inquilino

if(isset($_POST['elimFacturaInquilino'])){
    $idFactura = $_POST['factura_id'];
    $objetoFactura = new contratoInquilino();
    //elimina Factura
    $objetoFactura->eliminaFactura($idFactura);
    echo "ok";
};


//INFORMES
 //Lista Informes
if(isset($_POST['listadoInformes'])){
    $base = new BD();
    // Cribar si hay viviendas o no para filtrar
    if(!empty($_POST['vivienda_id'])){
        $vivienda = $_POST['vivienda_id'];
        $salida = $base->selectMYSQL("*", "informe", "vivienda_id=".$vivienda);
    }else if(!empty($_POST['propietario_id'])){ //Si no hay Vivienda, cribamos por propietario.
        $propietario = $_POST['propietario_id'];
        $salida = $base->selectMYSQL("*", "informe", "propietario_id=".$propietario);
    }else{
        $salida = $base->selectMYSQL("*", "informe", "id");
    }
    echo json_encode($salida);
    
};

// Crear PDF Informe
if(isset($_POST['pdfInforme'])){
  $base = new BD();
  // INGRESAR DATOS
  $datos = generaDatosInforme($_POST['informe_id']);
  crearPDF('plantilla/informe/plantllaInforme.html',$datos,"../files/informes");
  echo $datos['id'].".pdf";
};

// Crear PDF PARTE
if(isset($_POST['pdfParte'])){
    $base = new BD();
    
    // INGRESAR DATOS
    $rma = $base->registroID('mantenimiento', $_POST['mantenimiento']);
    $viviendaid = $base->registroID('vivienda', $rma['idVivienda']);
    $inquilinoId = $base->query("SELECT * FROM contratoUsuario WHERE vivienda_id ='".$rma['idVivienda']."' AND vigente = 1");
    if (empty($inquilinoId[0]['inquilino_id']) || is_null($inquilinoId[0]['inquilino_id'])){
        $datosParte = [
            'nombre' => 'MORRIÑA REAL ESTATE',
            'apellido1' => '',
            'apellido2' => '',
            'telefono' => '622782891',
        ];
    }else{
        $datosParte = $base->registroID('tercero',$inquilinoId[0]['inquilino_id']);
    }
     $datos['fecha'] =date("d-m-Y",strtotime($rma['fecha']));
     $datos['nombreInquilino'] = $datosParte['nombre']." ". $datosParte['apellido1']." ". $datosParte['apellido2'];
     $datos['direccionInquilino'] = $viviendaid['direccion'];
     $datos['emailInquilino'] = "";
     $datos['telefonoInquilino'] = $datosParte['telefono'];
     $datos['ref'] = $rma['ref'];
     $datos['concepto'] = $rma['concepto'];
     $datos['descripcion'] = $rma['descripcion'];
     $datos['referencia'] = $rma['id']; 
     crearPDF('plantilla/parte/parte.html',$datos,"../files/partes");
     echo $rma['id'].".pdf";
  };

  //MENSAJERIA


  //Recibir Chat
  if (isset($_POST['chatID'])){
        $basechat = new BDMensajeria();
        $base = new BD();
        if (empty($_POST['finicio']) || is_null($_POST['finicio'])){
            $chat = $basechat->query("SELECT * from log where chat_id='34".$_POST['telefono']."@c.us' order by fecha desc");
        }else{
            $chat = $basechat->query("SELECT * from log where chat_id='34".$_POST['telefono']."@c.us' and fecha > '".$_POST['finicio']."' order by fecha desc");
        }

        echo json_encode($chat);
  };

  // Recibir imagen perfil
  
  if (isset($_POST['perfil'])){
        $wsp = new Whatsapp();
        $chat_id = "34".$_POST['telefono']."@c.us";
        $datosChat = $wsp->datosChat($chat_id);
        echo $datosChat['image'];
  }

// Enviar mensaje

if (isset($_POST['enviarWSP'])){
    $wsp = new Whatsapp();
    $datosChat = $wsp->envioMensaje($_POST['telefono'],$_POST['mensaje']);
    echo $datosChat;
}

// Pagar Recibo
if (isset($_POST['subeChat'])){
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
   switch($tipo){
    case "image":
        $extension = '.jpg';
        $nuevo = $documento->nuevoDoc($datos,$extension);
        copy($mensaje,"../files/".$nuevo.$extension);
    break;
    case "video":
        $extension = '.mp4';
        $nuevo = $documento->nuevoDoc($datos,$extension);
        copy($mensaje,"../files/".$nuevo.$extension);
    break;
    case "ptt":
        $extension = '.ptt';
        $nuevo = $documento->nuevoDoc($datos,$extension);
        copy($mensaje,"../files/".$nuevo.$extension);
    break;
    case 'document':
        $extension = '.pdf';
        $nuevo = $documento->nuevoDoc($datos,$extension);
        copy($mensaje,"../files/".$nuevo.$extension);
    break;
    default:
        
    break;
   }

   $base = new BD();
   $importe = $base->consultaID("contabilidad",$idContabilidad,"importe");
   $base->modificaID("contabilidad", $idContabilidad,'cantidadPagada',$importe);
   $base->modificaID("contabilidad", $idContabilidad,'estado','1');

   echo "ok";
   
}

if (isset($_REQUEST['pruebaPdf'])){
    $datos['referencia']='prueba';
    crearPDF('plantilla/parte/contratoInquilino.html',$datos,"../files/partes") ;
    echo 'plantilla/parte/contratoInquilino.html';
}

// Funcion solicitud de Token
if(isset($_REQUEST['solicitudToken'])){
    
    $datos['action']="login";
    $datos['usuario']='alozano@alrescate.com';
    $datos['password']='Boliche-0064';
    $datosjson=json_encode($datos);

    // Este es el orden que tienes que seguir para llamar a la api --> $method, $apikey, $url, $data 
    echo callAPI('POST','',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);
}

if(isset($_REQUEST['solicitudToken'])){
    
    $datos['action']="login";
    $datos['usuario']='alozano@alrescate.com';
    $datos['password']='Boliche-0064';
    $datosjson=json_encode($datos);

    // Este es el orden que tienes que seguir para llamar a la api --> $method, $apikey, $url, $data 
    echo callAPI('POST','',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);
}

if(isset($_REQUEST['solicitudFirma'])){

    $datos['action']="request";
    $datos['token']="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE2NzM0NTYwNTEsImF1ZCI6IjdhNDE5ZWNhOTJlMmUyODRiYjMwYmM5MmQ5ZDUxNzgxNjYyZTk2ZDYiLCJkYXRhIjp7InVzZXIiOnsiaWQiOiIxMmRmY2Y5OGRiMGFhNGNmOTU2OWEzYWQ4YmQzY2MzNiIsInVzdWFyaW8iOiJhbG96YW5vQGFscmVzY2F0ZS5jb20iLCJwYXNzd29yZCI6IiIsIm5vbWJyZSI6IkFuZHJlcyBMb3phbm8gUmFtb3MiLCJ1c3Vhcmlvc0RuaSI6Ijc3OTM3MzQ5RCIsInVzdWFyaW9zTW9iaWxlIjoiKzM0NjM4OTgzMTI4IiwidXN1YXJpb3NFbWFpbCI6ImFsb3phbm9AYWxyZXNjYXRlLmNvbSIsInVzdWFyaW9zQXBwVmVyaWZ5IjoiMTg3MzE0IiwiYXBwX2N1c3RvbWVyc19pZGFwcF9jdXN0b21lcnMiOiIxNzUwNCIsInVzdWFyaW9zSWRTaG93IjoiMTJkZmNmOThkYjBhYTRjZjk1NjlhM2FkOGJkM2NjMzYiLCJ1c3Vhcmlvc1N0YXR1cyI6IjEiLCJ1bHRpbW9Vc29BcGkiOm51bGwsInVzdWFyaW9zQXBwUGVybWlzb3MiOiIxIiwidXN1YXJpb3NBcHBOaXZlbCI6bnVsbCwidXN1YXJpb3NSZWNvdmVyVG9rZW4iOiJleUowZVhBaU9pSktWMVFpTENKaGJHY2lPaUpJVXpJMU5pSjkuZXlKbGVIQWlPakV3TWpBM05EQTVORGc1T0N3aVlYVmtJam9pWW1RM09XSmxaVFk0WVRnMU5UVTBNemhrT0RobVptRmlZelV4TnpBMFpUVmhPREkzTkdVMlpDSXNJbVJoZEdFaU9uc2lhV1JoY0hCZlkzVnpkRzl0WlhKeklqb3hOelV3TkN3aWJtOXRZbkpsSWpvaVFXNWtjbVZ6SUV4dmVtRnVieUJTWVcxdmN5SXNJbVJ1YVY5MWMyVnlJam9pTnpjNU16Y3pORGxFSWl3aWRYTjFZWEpwYnlJNkltRnNiM3BoYm05QVlXeHlaWE5qWVhSbExtTnZiU0lzSW5CbGNtMXBjMjhpT2lJeElpd2lkWE4xWVhKcGIzTlRkR0YwZFhNaU9qRXNJblZ6WlhKZmJHRnVaM1ZoWjJVaU9pSkZVeUlzSW0xaGFXeGZibTkwYVdacFkyRjBhVzl1SWpwMGNuVmxMQ0p3YUc5dVpTSTZJall6T0RrNE16RXlPQ0o5ZlEucTFjTWVhT21kZ09iREt3cGk3akQ4a09oMmNiMjlwUTByTzA2cW1sZ1lISSIsInVzdWFyaW9zQWNjZXNzVG9rZW4iOiIiLCJ1c2VyX2xhbmd1YWdlIjoiRVMiLCJpZHVzZXJfZHB0byI6bnVsbCwiY3VzdG9tZXIiOiI3ZTc4ODQ3ZmQ4ZmQ0ZTYzMGViMDc2NzBiMTAyMzRlZiIsInBlcm1pc3Npb25zIjpbXSwicmVhbF9pZCI6IjE5OTg4Iiwic3RhdHVzIjp0cnVlLCJlcnJvciI6IiIsInBlcm1pc29fYXBpIjpudWxsfX19.3MDZ0YQev5zq-RwJI3CJJRB-GFq1HD4g96MTv7wfhRY";
    $datos['id_show']="7e78847fd8fd4e630eb07670b10234ef";
    //Trabajador
    $datos['signer'][0]['nombre']="Andrés";
    $datos['signer'][0]['nif']='77937349D';
    $datos['signer'][0]['cargo']='trabajador';
    $datos['signer'][0]['email']='alozano@alrescate.com';
    $datos['signer'][0]['telefono']=638983128;
    $datos['signer'][0]['type_notifications']='sms';
    //Responsable
    $datos['signer'][1]['nombre']="Benito";
    $datos['signer'][1]['nif']='77937349D';
    $datos['signer'][1]['cargo']='Responsable';
    $datos['signer'][1]['email']='bbarrios@alrescate.com';
    $datos['signer'][1]['telefono']=650926309;
    $datos['signer'][1]['empresa']='alrescate';
    $datos['signer'][1]['cif']='B11111111';
    $datos['signer'][1]['type_notifications']='sms';
    $datos['pdf_name']='contrato';
    
    $pdf = file_get_contents('../files/contratoInquilino/907.pdf');
    $data = base64_encode($pdf);
    
    $datos['pdf_base64']=$data;
    $datosjson=json_encode($datos);
    

     echo callAPI('POST','',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);

}

if(isset($_REQUEST['SolicitudEstadoFirma'])){

    $datos['action']="webhook";
    $datos['id_show']="7e78847fd8fd4e630eb07670b10234ef";
    $datos['token']="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE2NzM0NTYwNTEsImF1ZCI6IjdhNDE5ZWNhOTJlMmUyODRiYjMwYmM5MmQ5ZDUxNzgxNjYyZTk2ZDYiLCJkYXRhIjp7InVzZXIiOnsiaWQiOiIxMmRmY2Y5OGRiMGFhNGNmOTU2OWEzYWQ4YmQzY2MzNiIsInVzdWFyaW8iOiJhbG96YW5vQGFscmVzY2F0ZS5jb20iLCJwYXNzd29yZCI6IiIsIm5vbWJyZSI6IkFuZHJlcyBMb3phbm8gUmFtb3MiLCJ1c3Vhcmlvc0RuaSI6Ijc3OTM3MzQ5RCIsInVzdWFyaW9zTW9iaWxlIjoiKzM0NjM4OTgzMTI4IiwidXN1YXJpb3NFbWFpbCI6ImFsb3phbm9AYWxyZXNjYXRlLmNvbSIsInVzdWFyaW9zQXBwVmVyaWZ5IjoiMTg3MzE0IiwiYXBwX2N1c3RvbWVyc19pZGFwcF9jdXN0b21lcnMiOiIxNzUwNCIsInVzdWFyaW9zSWRTaG93IjoiMTJkZmNmOThkYjBhYTRjZjk1NjlhM2FkOGJkM2NjMzYiLCJ1c3Vhcmlvc1N0YXR1cyI6IjEiLCJ1bHRpbW9Vc29BcGkiOm51bGwsInVzdWFyaW9zQXBwUGVybWlzb3MiOiIxIiwidXN1YXJpb3NBcHBOaXZlbCI6bnVsbCwidXN1YXJpb3NSZWNvdmVyVG9rZW4iOiJleUowZVhBaU9pSktWMVFpTENKaGJHY2lPaUpJVXpJMU5pSjkuZXlKbGVIQWlPakV3TWpBM05EQTVORGc1T0N3aVlYVmtJam9pWW1RM09XSmxaVFk0WVRnMU5UVTBNemhrT0RobVptRmlZelV4TnpBMFpUVmhPREkzTkdVMlpDSXNJbVJoZEdFaU9uc2lhV1JoY0hCZlkzVnpkRzl0WlhKeklqb3hOelV3TkN3aWJtOXRZbkpsSWpvaVFXNWtjbVZ6SUV4dmVtRnVieUJTWVcxdmN5SXNJbVJ1YVY5MWMyVnlJam9pTnpjNU16Y3pORGxFSWl3aWRYTjFZWEpwYnlJNkltRnNiM3BoYm05QVlXeHlaWE5qWVhSbExtTnZiU0lzSW5CbGNtMXBjMjhpT2lJeElpd2lkWE4xWVhKcGIzTlRkR0YwZFhNaU9qRXNJblZ6WlhKZmJHRnVaM1ZoWjJVaU9pSkZVeUlzSW0xaGFXeGZibTkwYVdacFkyRjBhVzl1SWpwMGNuVmxMQ0p3YUc5dVpTSTZJall6T0RrNE16RXlPQ0o5ZlEucTFjTWVhT21kZ09iREt3cGk3akQ4a09oMmNiMjlwUTByTzA2cW1sZ1lISSIsInVzdWFyaW9zQWNjZXNzVG9rZW4iOiIiLCJ1c2VyX2xhbmd1YWdlIjoiRVMiLCJpZHVzZXJfZHB0byI6bnVsbCwiY3VzdG9tZXIiOiI3ZTc4ODQ3ZmQ4ZmQ0ZTYzMGViMDc2NzBiMTAyMzRlZiIsInBlcm1pc3Npb25zIjpbXSwicmVhbF9pZCI6IjE5OTg4Iiwic3RhdHVzIjp0cnVlLCJlcnJvciI6IiIsInBlcm1pc29fYXBpIjpudWxsfX19.3MDZ0YQev5zq-RwJI3CJJRB-GFq1HD4g96MTv7wfhRY";
    $datos['type']=1;
    $datos['method']=2;
    $datos['url_webhook']='../files/contratoInquilino/';

    $datosjson=json_encode($datos);
    echo callAPI('POST','',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);
}


if(isset($_REQUEST['Webhook'])){
    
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
         printf ("Message received from [%s] ID [%s] body [%s]", $message->{'from'}, $message->{'id'},
             $message->{'body'});
     } else if ($message->{'type'} === 'SENT') {
         printf ("Message sent to [%s] ID [%s] body [%s]", $message->{'to'}, $message->{'id'},
               $message->{'body'});
        }
}

}

if(isset($_REQUEST['docuFiltro'])){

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
    foreach($busqueda as $bus){

        switch ($bus['fk_tipo']) {
            
                //Si tiene Foreign key de contabilidad entra
            case 'fk_contabilidad':

                //buscar las viviendas
                $array = $base->query("SELECT contabilidad.idVivienda FROM `contabilidad` WHERE contabilidad.id = '".$bus['fk_id']."' ;");
                $vivienda[]= $array[0][0];
                //filtro
                $filtros[] = 'fk_contabilidad';
                break;

                //Si tiene Foreign key de propietario entra en el switch
            case 'fk_propietario':
            
                    //Realizamos la consulta en SQL 
                    $array = $base->query("SELECT vivienda.id FROM `vivienda` WHERE vivienda.propietario_id = '".$bus['fk_id']."' ;");
                foreach($array as $linea){

                    $vivienda[] =  $linea[0][0];

                }
                $filtros[] = 'fk_propietario';

                    break;
            case 'fk_mantenimiento':

                $array = $base->query("SELECT mantenimiento.idVivienda FROM `mantenimiento` WHERE mantenimiento.id = '".$bus['fk_id']."' ;");
                $vivienda[]= $array[0][0];
                $filtros[] = 'fk_mantenimiento';
                break;

            case 'fk_inquilino':

                    $array = $base->query("SELECT tercero.id FROM `tercero` WHERE tercero.id = '".$bus['fk_id']."' ;");
                    $vivienda[]= $array[0][0];
                    $filtros[] = 'fk_inquilino';
                    break;

            case 'fk_vivienda':

                        $array = $base->query("SELECT vivienda.id FROM `vivienda` WHERE vivienda.id = '".$bus['fk_id']."' ;");
                        $vivienda[]= $array[0][0];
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
    foreach($vivienda as $bus){

        //Salida propietario

        //1.Tenemos en el filtro un fk_propietario?

        if(!array_search('fk_propietario',$filtros)){
            //vamos a añadir todos los propietarios de las viviendas del Array Viviendas
            //Creamos el sql
            $sql = 'select tercero.id, 
                   concat(tercero.nombre," ",tercero.apellido1," ",tercero.apellido2) as nombre, 
                   tercero.telefono
                   FROM vivienda
                   LEFT JOIN tercero ON tercero.id = vivienda.propietario_id
                   WHERE vivienda.id ='.$vivienda[0];
                   for ($i=1;$i<count($vivienda);$i++){
                    $sql .= " or vivienda.id=".$vivienda[$i];
                   }
                   
            $salida['prop'] = $base->query($sql);

        }else{
           $sql = 'select tercero.id, 
           concat(tercero.nombre," ",tercero.apellido1," ",tercero.apellido2) as nombre, 
           tercero.telefono
           FROM tercero 
           LEFT JOIN vivienda on vivienda.propietario_id = tercero.id
           where tercero.id ='.$vivienda[0];
           $salida['prop'] = $base->query($sql);  
        }
        //2. Tenemos un fk_vivienda?
        if(!array_search('fk_vivienda',$filtros)){

            $sql = 'SELECT vivienda.direccion ,vivienda.id FROM vivienda WHERE vivienda.id ='.$vivienda[0];

            for($i=1;$i<count($vivienda);$i++){

                $sql.=" or vivienda.id=".$vivienda[$i];
            }

            $salida['viv'] = $base->query($sql);

        }else{

            $sql = 'SELECT vivienda.direccion ,vivienda.id FROM vivienda WHERE vivienda.id ='.$vivienda[0];

            $salida['viv'] = $base->query($sql);

        }
        
        //3. tenemos fk_inquilino?
        if(!array_search('fk_inquilino',$filtros)){

            $sql = 'SELECT tercero.id, 
            concat(tercero.nombre," ",tercero.apellido1," ",tercero.apellido2) as nombre,
            tercero.telefono 
            FROM tercero 
            LEFT JOIN contratoUsuario on contratoUsuario.inquilino_id = tercero.id
            WHERE contratoUsuario.vigente = 1 and contratoUsuario.vivienda_id = '.$vivienda[0];

            for($i=1;$i<count($vivienda);$i++){

                $sql.=" or contratoUsuario.vivienda_id=".$vivienda[$i];
            }

            $salida['inq'] = $base->query($sql);

        }else{

            $sql = 'SELECT tercero.id, 
            concat(tercero.nombre," ",tercero.apellido1," ",tercero.apellido2) as nombre,
            tercero.telefono 
            FROM tercero 
            LEFT JOIN contratoUsuario on contratoUsuario.inquilino_id = tercero.id
            WHERE contratoUsuario.vigente = 1 and contratoUsuario.vivienda_id = '.$vivienda[0];

            $salida['inq'] = $base->query($sql);

        }

        //3. tenemos fk_mantenimiento?

        if(!array_search('fk_mantenimiento',$filtros)){

            $sql = 'SELECT mantenimiento.concepto,mantenimiento.descripcion,vivienda.direccion
            FROM mantenimiento 
            LEFT JOIN vivienda on vivienda.id = mantenimiento.idVivienda
            WHERE idVivienda ='.$vivienda[0];


            for($i=1;$i<count($vivienda);$i++){

                $sql.=" or idVivienda=".$vivienda[$i];
            }

            $salida['mante'] = $base->query($sql);

        }else{

            $sql = 'SELECT mantenimiento.concepto,mantenimiento.descripcion,mantenimiento.id 
            FROM mantenimiento WHERE idVivienda ='.$vivienda[0];

        $salida['mante'] = $base->query($sql);

        }

         //5. tenemos fk_contabilidad?

         if(!array_search('fk_contabilidad',$filtros)){

            $sql = 'SELECT contabilidad.id, contabilidad.descripcion,vivienda.direccion
            FROM contabilidad 
            LEFT JOIN vivienda on vivienda.id = contabilidad.idVivienda
            WHERE idVivienda ='.$vivienda[0];


            for($i=1;$i<count($vivienda);$i++){

                $sql.=" or idVivienda=".$vivienda[$i];
            }

            $salida['contabilidad'] = $base->query($sql);

        }else{

            $sql = 'SELECT contabilidad.id, contabilidad.descripcion,vivienda.direccion
            FROM contabilidad 
            LEFT JOIN vivienda on vivienda.id = contabilidad.idVivienda
            WHERE idVivienda ='.$vivienda[0];
            
        $salida['mante'] = $base->query($sql);

        }


    }

    echo json_encode($salida);
    
}

if(isset($_REQUEST['ListaMantenimiento'])){

    $Base = new BD();

    $Consulta = $Base -> query("SELECT mantenimiento.*,vivienda.direccion 
                                FROM mantenimiento 
                                LEFT JOIN vivienda ON mantenimiento.idVivienda = vivienda.id 
                                where mantenimiento.estado=0 and (mantenimiento.forma = 'mantenimiento' or  mantenimiento.forma = 'trabajo' or mantenimiento.forma = 'seguro' or  mantenimiento.forma ='Entrada/Salida')");

    echo json_encode($Consulta);
    
}

if(isset($_REQUEST['ListaValorar'])){

    $Base = new BD();

    $Consulta = $Base -> query("SELECT mantenimiento.*,vivienda.direccion 
                                FROM mantenimiento 
                                LEFT JOIN vivienda ON mantenimiento.idVivienda = vivienda.id 
                                where mantenimiento.estado=3 and (mantenimiento.forma = 'mantenimiento' or  mantenimiento.forma = 'trabajo' or mantenimiento.forma = 'seguro' or  mantenimiento.forma ='Entrada/Salida')");

    echo json_encode($Consulta);
    
}

    //Hecho x Andrés

    // if(isset($_POST['borrarDocumento'])){
    //     //localizamos el nombre del documento
    //     //buscamos el id y su extension
    //     $base = new BD();
    //     $documento = $base->registroID("documento",$_POST['id']);
    //     $fichero = $documento['id'].".".$documento['extension'];
    //     var_dump($fichero);
    //     unlink("../files/".$fichero);
    //     echo "ok";  
    // }

    //REALIZA CONSULTA ok
    //crear un array de salida: salida = [];
    //mapeas Recorre todas las lineas foreach (consulta as linea){..
    //por cada linea tienes que crear 1)lineaS['fecha] 2) lineaS['nombre'] 3) lineaS['link'] = 'https://appmorrina.es/files/'.linea['id'].".".linea['extension']
    //estos datos tratados ($lineasS) se añaden a $salida
    //cierra el bucle foreach
    // y haces un echo de json_encode($salida) 

 if(isset($_REQUEST['ListarPdf'])){

//  Conexion a la base de datos

    $Base = new BD();

    $Consulta= $Base -> query("SELECT documento.nombre,documento.fecha,documento.id,documento.extension FROM documento WHERE fk_rma =".$_REQUEST['mtoId']);
    $salida =[];
    //Hacemos una Array llamada $lineaS para la salida de los datos 
    foreach ($Consulta as $linea) {
        $lineaS = [];
        if(!empty($linea['nombre'])){
            $lineaS['fecha'] = $linea ['fecha'];
            $lineaS['nombre'] = $linea['nombre'];
            $lineaS['link'] = 'https://appmorrina.voluta.es/files/'.$linea['id'].".".$linea['extension'];
            $salida[] = $lineaS;        
        }
    
    };

    echo json_encode($salida);


 }


if(isset($_REQUEST['ListaVivienda'])){

    $Base = new BD();

    $Consulta = $Base -> query("select * from vivienda");

    echo json_encode($Consulta);
    
}

if(isset($_REQUEST['cargarLineas'])){
    $Base = new BD();
    $Consulta = $Base -> query("SELECT coste.*,importe*unidad AS 'bi'  from coste where fk_mto = ".$_POST['mtoId']);

    echo json_encode($Consulta);
    
}


if(isset($_REQUEST['cargarHoras'])){
    $Base = new BD();
    $Consulta = $Base -> query("SELECT fecha,hinicio,hfin from horasMto where mto_id = ".$_REQUEST['mtoId']);

    echo json_encode($Consulta);
    
}