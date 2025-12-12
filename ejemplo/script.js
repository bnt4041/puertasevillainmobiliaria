/* 
 * @author: Benito Barrios
 */

//VARIABLES GENERALES
var resString = "";
var respuestaArray = new Array();


//FUNCIONES Y METODOS
function envioServidor(dato_envio){
    $.ajax({
        url: 'servidor/post.php',
        data: {preguntaServidor: "ok",
               datos: dato_envio},
        method: "POST",
        error: function () {
                alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
              resString = respuesta;
            },
        complete: function () {
                alert("Eres de genero "+resString);
            }
        
    })
}

function envioJSON(dato_envio){
    $.ajax({
        url: 'servidor/post.php',
        data: {preguntaServidorAjax: "ok",
               datos: dato_envio},
        method: "POST",
        error: function () {
                alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
              respuestaArray = JSON.parse(respuesta);
              console.log(respuestaArray);
            },
        complete: function () {
                alert("la respuesta es "+respuestaArray[0]);
            }
        
    })
}


//ANEXADO EN ELEMENTOS FRONT

$(document).ready(function(){
   $("form").submit(function () {
        event.preventDefault();
    });
   $("#envio_boton").click(function(){
     var valor = $("select[name='sexo']").val();
     console.log(valor);
     envioServidor(valor);
   });
   $("#envio_boton_json").click(function(){
     var valor = $("select[name='sexo']").val();
     console.log(valor);
     envioJSON(valor);
   });
});

