<?php

require 'BD.php';
$base = new BD();

if (isset($_GET['propietario'])) {
  $propId = $_GET['propietario'];
} else {
  echo "<script>alert('No hay propietario definido');</script>";
}

//1º BUSCAMOS DATOS DEL PROPIETARIO
$buscaNombre = $base->query("SELECT concat(tercero.nombre,' ',tercero.apellido1,' ',tercero.apellido2) AS 'nombreProp' FROM tercero WHERE tercero.id = '" . $propId . "'");
$propNom = $buscaNombre[0][0];
//echo "nombrE: ".$propNom;

//2º BUSCAMOS LISTADO DE VIVIENDAS vs PAGOS
$mes = date("n");
$ano = date("Y");
$sql = "SELECT contabilidad.id as 'contaId', contabilidad.importe, contabilidad.cantidadPagada, vivienda.id, vivienda.direccion
FROM contabilidad
LEFT JOIN vivienda ON vivienda.id = contabilidad.idVivienda
WHERE contabilidad.idPropietario = '" . $propId . "' AND MONTH (contabilidad.fecha) = '" . $mes . "' AND YEAR (contabilidad.fecha) = '" . $ano . "' AND contabilidad.categoria = 'alquiler'";
$viviendas = $base->query($sql);

//var_dump($sql);

?>


<!DOCTYPE html>
<html lang="es">

<head>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous">
  </script>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PUERTA SEVILLA INMOBILIARIA</title>
</head>

<body>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <div class="row w-100 text-center" id='cabecera'>
    <div class="col-sm-2"><img src="logo.png" alt="" height="120px"></div>
    <div class="col-sm-10 text-center text-white w-100" style='background-color:#83B9DE; display: flex;align-items: center;'>
      <h3>INFORME DE COBROS MENSUALES</h3>
    </div>
  </div>
  <!-- CAMPOS OCULTOS -->
  <input type="text" hidden value=<?php echo $propId?> id='propId'>
  <input type="text" hidden value=<?php echo $propNom?> id='nombre'>
  <div id="lineaAmarilla" class='row'>
    <div class="col-12" class="w-100" style='height:0.5cm; background-color:#FFC300'></div>
  </div>
  <div id="main" class="container">
    <br>
    <div class="card p-5 bg-light w-100">
      <b>Estimado Sr/Sra. <?php echo $propNom ?> </b>
      <br>
      <p>Por favor indiquenos el estado actual de sus propiedades</p>
    </div>
    <br>
    <div class="w-100 row" id='listadoViviendas'>
      <div class="col-sm-3"></div>
      <div class="col-sm-6">
        <table class='w-100 table'>
          <tr>
            <td style='width:60%; text-align:center'>VIVIENDAS</td>
            <td style='text-align:center'>ESTADO</td>
          </tr>

          <?php
          //RECORREMOS VIVIENDA
          foreach ($viviendas as $vivienda) {
            echo "<tr>";
            echo "<th>" . $vivienda['direccion'] . "</th>";
            echo "<th><select class='form-select vivienda w-100 text-center' vivienda='" . $vivienda['id'] . "' direccion='".$vivienda['direccion']."' contaId = '".$vivienda['contaId']."'>";
            if ($vivienda['importe'] == $vivienda['cantidadPagada']) {
              echo "<option value=1 selected>PAGADO</option>";
              echo "<option value=0>PENDIENTE</option>";
            } else {
              echo "<option value=1>PAGADO</option>";
              echo "<option value=0 selected>PENDIENTE</option>";
            }
            echo "</select>";
            echo "</td>";
            echo "</tr>";
          }
          ?>

        </table>

      </div>
      <div class="col-sm-3"></div>
      <div id="observaciones" class='w-100'>
      <div class="form-group row w-100">
        <div class="col-sm-3">

        </div>
        <div class="col-sm-6 p-4">
        <div class="w-100">
       <p>OBSERVACIONES: </p>
      <textarea id="obs" name="obs" cols="40" rows="5" class="form-control p-2"></textarea>
    </div>
        </div>
        <div class="col-sm-3">
          
        </div> 
   
  </div> 
      </div>


    </div>
    <br>
    <div class="alert alert-info" role="alert" id='infoEnvio'> </div>
    <br>
    <div id="EnviarDiv">
      <div class="row">
        <div class="col-4"></div>
        <div class="col-4"><button class="btn w-100 btn-success" id='enviarFormulario'>enviar</button></div>
        <div class="col-4"></div>
      </div>
    </div>
    <br>
    <br>





</body>

</html>



<script>
  $("document").ready(function() {
    $("#infoEnvio").hide();
  })


  $("form").submit(function(e) {
    e.prevenDefault();
  });

  $("#enviarFormulario").click(function() {
    //CREAMOS OBJECT DE SALIDA
    var salida = new Object();
    var i = 0;
    $(".vivienda").each(function(key, value) {
      console.log("key: " + key);
      console.log("vivienda: " + $(this).attr('vivienda'));
      console.log("pagado: " + $(this).val());
      salida[key] = [$(this).attr('vivienda'), $(this).val(),$(this).attr('direccion'),$(this).attr('contaId')];
    });
    //CONEXION AJAX PARA GESTION DE DATOS RECOGIDOS
    $.ajax({
      url: "gestor.php",
      method: "POST",
      data: {
        informeViv: "ok",
        datos: JSON.stringify(salida),
        propId: '<?php echo $propId ?>',
        nombre: '<?php echo $propNom ?>',
        obs: $("#obs").val()
      },
      method: "POST",
    
      error: function() {
        alert("No se puede conectar al Servidor");
      },
      success: function(respuesta) {
        resString = respuesta;
      },
      complete: function() {
          $("#infoEnvio").html("Mensaje enviado. Gracias");
          $("#infoEnvio").show("slow");
      }
    });

    console.log("salida: ");
    console.log(salida);

  });
</script>