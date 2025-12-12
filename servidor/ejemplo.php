<?php

// FUNCION LLAMADA A UNA API POR CURL
function callAPI($method, $apikey, $url, $data = false)
{
    $curl = curl_init();
    $httpheader = ['DOLAPIKEY: '.$apikey];

    switch ($method)
    {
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

function creaProductos($nombre){

    $apiKey = '1088D3EHDrYvi1zPA29PJgn3FIdenvx6';
    $apiUrl =  'http://democastillo.voluta.es/api/index.php/products';

    // create an order with 2 products

// The array where there will be all the products lines of my order.
$newCommandeLine = [];

// product 1
	$ref1 = $nombre;
	$prix1 = 10;
	$qtt1  = 100;
	$tva1 = 20;
	$fk_product1;
// product 2
	$newCommandeLine[] = [
		"desc"		=> $ref1,
		"subprice"	=> $prix1,
		"qty"		=> $qtt1,
		"tva_tx"	=> floatval($tva1),
		"fk_product"=> $fk_product1
	];

	if (count($newCommandeLine) > 0) {
		$newCommande = [
			"socid"			=> '1', //ejemplo 
			"type" 			=> "0",
			"lines"			=> $newCommandeLine,
			"note_private"	=> "Ejemplo creado para Cristina. Que le encantan las apis",
		];
		$newCommandeResult = CallAPI("POST", $apiKey, $apiUrl."orders", json_encode($newCommande));
		$newCommandeResult = json_decode($newCommandeResult, true);
	}

    return $newCommandeResult;
}

$salida = creaProductos("Beni");

echo $salida;

?>