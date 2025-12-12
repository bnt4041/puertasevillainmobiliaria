<?php

include_once 'whatsapp.php';
include_once 'BD.php';
include_once 'base.php';
include_once 'BDMensajeria.php';

//variables

//$movil = '622782891';
$movil = '622782891';
$movilChat = '644668299';

//declarar Bases
$BDMorrina = new BD();
$BDchat = new BDMensajeria();

//API
$wsp = new whatsapp();
$telefonos = array();
//registrar whatsapps
$recibidos = $wsp->recibirMensaje();
$total = 0;
foreach($recibidos['messages'] as $mensaje){
    
    $enbase = $BDchat->query("select id from log where chatid_id='".$mensaje['id']."'");

        if (is_null($enbase[0])){
                $keys = [
                'chatid_id',
                'fecha',
                'tipo',
                'autor',
                'chat_id',
                'chatname',
                'nombreAutor',
                'mensaje',
                'leido',
                'empresa_id'
                ];
                $tiempo = date("Y-m-d H:i:s",$mensaje['time']);
                $valores = [
                    $mensaje['id'],
                    $tiempo,
                    $mensaje['type'],
                    $mensaje['author'],
                    $mensaje['chatId'],
                    $mensaje['chatName'],
                    $mensaje['senderName'],
                    $mensaje['body'],
                    '0',
                    '0'
                ];
                
                $registro = $BDchat->nuevoRegistro('log', $keys,$valores);
                
                $telefono = substr($mensaje['author'],2,9);
                        //Revisar empresas
                        $empresas  = $BDchat->query("SELECT * from empresa");
                        foreach ($empresas as $empresa){
                            switch ($empresa['id']){
                                case '5': //MORRIÑA
                                    $baseEmpresa = new Base($empresa['bbdd']);
                                    $terceros = $baseEmpresa->query("SELECT * from tercero where telefono =".$telefono);
                                    if (is_null($terceros[0])){
                                        //DESCONOCIDO
                                        if ($movil != $telefono){
                                            //$wsp->envioMensaje('34'.$telefono,"*Bienvenidos a Morriña!* En breve nos pondremos en contacto con usted.");
                                        }
                                        echo "desconocido Morriña <br>";
                                    }else{
                                        //EN BBDD
                                        //inserta id empresa
                                        $registro = $BDchat->modificaID("log", $registro,"empresa_id",$empresa['id']);
                                        //ingresamos en el listado
                                        //envio automático emisor
                                        //comprobar que en este cron, no haya recibido más mensajes

                                        if (!in_array($telefono,$telefonos)){
                                            $telefonos[] = $telefono;
                                            $tercero = $terceros[0];
                                            $imagen = $wsp->envioArchivo("34".$telefono,$empresa['imagen'],"logo.png");
                                            $mensajeEmisor = "Bienvenido ".$tercero['nombre'].", gracias por el envio!, en breve nuestros agentes se pondrán en contacto con usted.";
                                            $wsp->envioMensaje($telefono,$mensajeEmisor);
                                            echo "enviado saludo <br>"; 
                                        }
                                        //reenvio mensaje receptor
                                            $mensajeReceptor = $tercero['nombre']." ".$tercero['apellido1']." ".$tercero['apellido2']."->".$tercero['telefono']. ": ";
                                            $wsp->envioMensaje($movil,$mensajeReceptor);
                                            $imagen = $wsp->reenviar("34".$movil,$mensaje['id']);
                                            echo "reenvio<br>";
                                        //
                                        }
                            
                                $total++;
                        
                                break;
                                default:
                                    echo "no reconocido<br>";
                                    $total++;
                                break;      

                            } //switch de acciones por empresa
                            

         } //foreach de empresas

        


        

    } //foreach de mensajes nuevos

}//foreach de mensajes
echo $total;


if (!empty($_GET['chatId'])){
   $sala = $BDchat->query("SELECT * FROM log WHERE chat_id = '".$_GET['chatId']."' ORDER BY fecha desc");
   $datos = $wsp->datosChat($_GET['chatId']);
   $fecha = date("d-m-Y");
   //vamos hacer una tabla con la conversación
   $salida = '<table>';
   foreach($sala as $mensaje){
        $fechaMensaje = strtotime($mensaje['fecha']);
        if (date("d-m-Y",$fechaMensaje) != $fecha){
         $salida .= "<tr><td></td><td><b>".date("d-m-Y",$fechaMensaje)."</b></td><td></td></tr>";
        }
        $telefono = substr($mensaje['autor'],2,9);
        //tipo de mensaje
        switch ($mensaje['tipo']){
            case 'image':
                $conv = "<img src='".$mensaje['mensaje']."' width=300>";
            break;
            case 'video':
                $conv = "<video src='".$mensaje['mensaje']."' width=200 controls></video>";
            break;
            case 'ptt':
                $conv = "<audio src='".$mensaje['mensaje']."' controls></audio>";
            break;
            case 'document':
                $conv = "<a href ='".$mensaje['mensaje']."'><p>Documento</p></a>";
            break;
            default:
                $conv = "<p>".$mensaje['mensaje']."</p>"; 
            break;
        }

        // pintamos la conversación
        if($telefono == $movilChat ){
            $salida .= "<tr><td></td><td style='text-align=right'>".$conv."----".date("H:i",$fechaMensaje)."</td><td><img src='https://img.icons8.com/fluent/452/chatbot.png' width=60></td></tr>";
        }else{
            $salida .= "<tr><td><img src='".$datos['image']."' width=60></td><td>".$conv."----".date("H:i",$fechaMensaje)."</td><td></td></tr>"; 
        }
   }
   $salida .="</table>";
   echo $salida;
}
?>