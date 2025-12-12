<?php
//VARIABLES
//include_once "../BD.php";

//FUNCIONES
// function callAPI($method, $url, $data = false)
// {
//     $curl = curl_init();
//     //$httpheader = ['DOLAPIKEY: '.$apikey];

//     switch ($method)
//     {
//         case "POST":
//             curl_setopt($curl, CURLOPT_POST, 1);
//             $httpheader[] = "Content-Type:application/json";

//             if ($data)
//                 curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

//             break;
//         case "PUT":

// 	    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'PUT');
//             $httpheader[] = "Content-Type:application/json";

//             if ($data)
//                 curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

//             break;
//         default:
//             if ($data)
//                 $url = sprintf("%s?%s", $url, http_build_query($data));
//     }

//     // Optional Authentication:
//     //    curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
//     //    curl_setopt($curl, CURLOPT_USERPWD, "username:password");

//     curl_setopt($curl, CURLOPT_URL, $url);
//     curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
//     curl_setopt($curl, CURLOPT_HTTPHEADER, $httpheader);

//     $result = curl_exec($curl);

//     curl_close($curl);

//     return $result;
// }


//LLAMADAS
if(isset($_REQUEST['solicitudToken'])){
    
    $datos['action']="login";
    $datos['usuario']='bbarrios@alrescate.com';
    $datos['password']='Boliche-0064';
    $datosjson=json_encode($datos);

    // Este es el orden que tienes que seguir para llamar a la api --> $method, $apikey, $url, $data 
    echo callAPI('POST',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);
}

if(isset($_REQUEST['solicitudFirma'])){
    //SOLICITUD TOKEN
    $datos['action']="login";
    $datos['usuario']='bbarrios@alrescate.com';
    $datos['password']='Boliche-0064';
    $datosjson=json_encode($datos);

    // Este es el orden que tienes que seguir para llamar a la api --> $method, $apikey, $url, $data 
    $respuesta =  callAPI('POST',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);
    $respArray = json_decode($respuesta,true);
    var_dump($respArray);
    $token = $respArray['data'];

    unset($datos);
    //SOLICITUD FIRMA
    $datos['action']="request";
    $datos['token']= $token;
    $datos['id_show']="1ef5fa27be39892c2b69b2f70333c327";
    //Trabajador
    $datos['signer'][0]['nombre']="Carmen";
    $datos['signer'][0]['nif']='77937349D';
    $datos['signer'][0]['cargo']='Inquilino';
    $datos['signer'][0]['email']='alozano@alrescate.com';
    $datos['signer'][0]['telefono']=638983128;
    $datos['signer'][0]['type_notifications']='email';

    //Responsable
    $datos['signer'][1]['nombre']="Benito";
    $datos['signer'][1]['nif']='28778763J';
    $datos['signer'][1]['cargo']='Responsable';
    $datos['signer'][1]['email']='bbarrios@alrescate.com';
    $datos['signer'][1]['telefono']=650926309;
    $datos['signer'][1]['empresa']='alrescate';
    $datos['signer'][1]['cif']='B11111111';
    $datos['signer'][1]['type_notifications']='email';
    $datos['pdf_name']='contrato';
    
    $pdf = file_get_contents('907.pdf');
    $data = base64_encode($pdf);
    
    $datos['pdf_base64']=$data;
    $datosjson=json_encode($datos);
    

     echo callAPI('POST',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);

}

if(isset($_REQUEST['SolicitudEstadoFirma'])){

      //SOLICITUD TOKEN
      $datos['action']="login";
      $datos['usuario']='bbarrios@alrescate.com';
      $datos['password']='Boliche-0064';
      $datosjson=json_encode($datos);
  
      // Este es el orden que tienes que seguir para llamar a la api --> $method, $apikey, $url, $data 
      $respuesta =  callAPI('POST',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);
      $respArray = json_decode($respuesta,true);
      var_dump($respArray);
      $token = $respArray['data'];
  
      unset($datos);
    $datos['action']="webhook";
    $datos['token']= $token;
    $datos['id_show']="1ef5fa27be39892c2b69b2f70333c327";
    $datos['type']=1;
    $datos['method']=1;
    $datos['url_webhook']='https://appmorrina.voluta.es/servidor/firmafy/webhook.php';

    $datosjson=json_encode($datos);
    echo callAPI('POST',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);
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

function envioFirma($firmantes,$pdf){
      //$firmantes = Array con ['nombre','nif','cargo','email','telefono'] por firmantes
      //link de pdf

      //SOLICITUD TOKEN
      $datos['action']="login";
      $datos['usuario']='infomorrinarealstate@gmail.com';
      $datos['password']='Morrina-2023';
      $idShow = "a6fe84ae7f9012454476ad79bcae14cd";
      $datosjson=json_encode($datos);
  
      // Este es el orden que tienes que seguir para llamar a la api --> $method, $apikey, $url, $data 
      $respuesta =  callAPI('POST',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);
      $respArray = json_decode($respuesta,true);
      //var_dump($respArray);
      $token = $respArray['data'];
  
      unset($datos);
      //SOLICITUD FIRMA
      $datos['action']="request";
      $datos['token']= $token;
      $datos['id_show']=$idShow;
    
      $firmCont = 0;
      foreach ($firmantes as $firm){
        $datos['signer'][$firmCont]['nombre']=$firm['nombre'];
        $datos['signer'][$firmCont]['nif']=$firm['nif'];
        $datos['signer'][$firmCont]['cargo']=$firm['rol'];
        $datos['signer'][$firmCont]['email']=$firm['email'];
        $datos['signer'][$firmCont]['telefono']=$firm['telefono'];
        $datos['signer'][$firmCont]['type_notifications']='email,sms';
        $firmCont++;
      }
      
      $pdf = file_get_contents($pdf);
      $data = base64_encode($pdf);
      
      $datos['pdf_base64']=$data;
      $datosjson=json_encode($datos);
      
       echo callAPI('POST',"https://app.firmafy.com/ApplicationProgrammingInterface.php",$datosjson);
  
  }
}