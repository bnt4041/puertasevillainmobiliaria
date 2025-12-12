/* 
 * @author: Voluta Estudio
 * 
 */

var resString = "";

$(document).ready(function(){
    
    $("#mensaje").hide();
    $("#aviso").hide();
    $("#menu-2").hide();
    $("#alerta").hide();
    $("#credenciales").hide();
    $("form").submit(function () {
        event.preventDefault();
    });
    
    //Ver si está logado
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        data: {
            verRol: "ok",
        },
        method: "POST",
        beforeSend: function () {
            resString = "";
            esperaAlert();
        },
        error: function () {
            avisoindex("No se puede conectar al Servidor");
        },
        success: function (respuesta) {
            resString = respuesta;
            console.log(resString);
        },
        complete: function () {
            if (resString == "administrador" || resString == "propietario" || resString == "inquilino" ) {
                location.href = "login.html";
            }else{
                eliminaspam();
            }
        }
    });
    
    
    
    //disparadores
    $("#acceder").click(function(){
       $("#mensaje").children().remove();
       $("#aviso").children().remove();
       $("#mensaje").toggle();
       $("#aviso").toggle();
       $("#mensaje").load("inc/formlogin.html");
    });
});


