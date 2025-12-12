<?php

class Whatsapp {
    
    //constantes
    private $instancia = '279963';
    private $token = 'mbnpb0kqcy9os1sw';

    //funciones
    public function envioMensaje($telefono,$mensaje){
        $data = [
            'phone' => "34".$telefono, // Receivers phone
            'body' => $mensaje, // Message
        ];
        $json = json_encode($data);
        $url = 'https://api.chat-api.com/instance'.$this->instancia.'/message?token='.$this->token;
        $options = stream_context_create(['http' => [
            'method'  => 'POST',
            'header'  => 'Content-type: application/json',
            'content' => $json
        ]
    ]); 
    
    $result = file_get_contents($url, false, $options);

    return $result;
    
    }

    public function envioArchivo($telefono,$url,$nombre){
        $data = [
            'phone' => $telefono, // Receivers phone
            'body' => $url, // Message
            'filename' => $nombre
        ];
        $json = json_encode($data);
        $url = 'https://api.chat-api.com/instance'.$this->instancia.'/sendFile?token='.$this->token;
        $options = stream_context_create(['http' => [
            'method'  => 'POST',
            'header'  => 'Content-type: application/json',
            'content' => $json
        ]
    ]); 
    
    $result = file_get_contents($url, false, $options);

    return $result;
    
    }

    public function reenviar($telefono,$chat_id){
        $data = [
            'phone'=> $telefono, // Receivers phone
            'messageId'=> $chat_id // Message
        ];
        $json = json_encode($data);
        $url = 'https://api.chat-api.com/instance'.$this->instancia.'/forwardMessage?token='.$this->token;
        $options = stream_context_create(['http' => [
            'method'  => 'POST',
            'header'  => 'Content-type: application/json',
            'content' => $json
        ]
    ]); 
    
    $result = file_get_contents($url, false, $options);

    return $result;
    
    }

    public function recibirMensaje(){
        $url = 'https://api.chat-api.com/instance'.$this->instancia.'/messages?token='.$this->token.'&lastMessageNumber=1&last=1500&limit=20';
        $result = file_get_contents($url); // Send a request
        $data = json_decode($result, 1); // Parse JSON
        return $data;
    }

    public function recibirChat($chat_id){
        $url = 'https://api.chat-api.com/instance'.$this->instancia.'/messages?token='.$this->token.'&chatId='.$chat_id;
        $result = file_get_contents($url); // Send a request
        $data = json_decode($result, 1); // Parse JSON
        return $data;
    }

    public function datosChat($chat_id){
        $url = 'https://api.chat-api.com/instance'.$this->instancia.'/dialog?token='.$this->token.'&chatId='.$chat_id;
        $result = file_get_contents($url); // Send a request
        $data = json_decode($result, 1); // Parse JSON
        return $data;
    }

}

$whatsapp = new Whatsapp();

//enviar por get
if (!empty($_GET['enviar'])){
    $mensaje = $_GET['mensaje'];
    $movil = $_GET['tel'];
    $salida = $whatsapp ->envioMensaje('34'.$movil,$mensaje);
    var_dump($salida);
}

if (!empty($_GET['recibir'])){
    $salida = $whatsapp ->recibirMensaje();
    echo "Lista de mensajes";
    var_dump($salida);
}





?>