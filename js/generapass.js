// ENVIO DE DATOS

//  VARIABLES

// FUNCIONES



//INTEGRACIÓN

$(document).ready(function(){
    // PREPARAR DISPLAY
    $("#mensaje").hide();
    $("#aviso").hide();
    $("#credenciales").hide();
    $("form").submit(function () {
        event.preventDefault();
    });
    
    // DISPARADORES
    $("#boton-confirmarPass").click(function(){
        //DOM - Datos
       var hash = $("#email-hash").val();
       var email = $("#email").val();
       var pass1 = $("#pass1").val();
       var pass2 = $("#pass2").val();
        
        // REVISIÓN - FRONT
        
       if(vacio(pass1) || vacio(pass2) || vacio(email)){
           aviso("No puedes tener campos vacíos, Reviselo por favor");
       
        }else if(pass1 != pass2){
            aviso("contraseñas distintas, reviselo por favor");
        }else{
            // envio a Servidor
            $.ajax({
                url: "servidor.php",
                method: "POST",
                data: {
                    cambiapass: "ok",
                    email: email,
                    pass: pass1,
                    hash: hash
                },
                method: "POST",

                error: function () {
                    avisoindex("No se puede conectar al Servidor");
                },
                
                beforeSend: function (respuesta) {
                    $("#aviso").show();
                    $("#mensaje").show();
                    $("#mensaje").children().remove();
                    $("#mensaje").append("<p><img src='../img/espera.gif'></p>");
                },

                success: function (respuesta) {
                    resString = "";
                    resString = respuesta;
                    console.log(respuesta);

                },
                complete: function () {
                    $("#mensaje").children().remove();
                    if (resString == "ok") {
                       $("#mensaje").append("<p>Se ha generado correctamente el Password</p>"); 
                
                    } else{
                        $("#mensaje").append("<p>Se ha producido un error, contacte con el administador</p>"); 
                    }
                }
            });
        }
       
     
    });
    
});
