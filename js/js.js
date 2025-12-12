/* 
 * Scripts
 * Voluta Estudio
 */
/*VARIABLES GLOBALES */
var espera = "<img src='img/ps-spinner.gif' width=300>";
var esperaSmall = "<img src='img/ps-spinner.gif' width=20>";
var mensaje = "";
var dominio = "https://www.morriña.voluta.es";


/*FUNCIONES*/
function avisoDosBotones(mensaje, mensajeUno, mensajeDos) {
    $("#aviso").show();
    $("#mensaje").show();
    $("#mensaje").children().remove();
    $("#mensaje").append("<p>" + mensaje + "</p><button id=" + mensajeUno + ">" + mensajeUno + "</button><button id=" + mensajeDos + ">" + mensajeDos + "</button>");
    //evento
    $("#" + mensajeUno).click(function () {
        return 1;
    });
    $("#" + mensajeDos).click(function () {
        return 2;
    }); 
    
}


function aviso(mensaje) {
    $("#aviso").show();
    $("#mensaje").show();
    $("#mensaje").children().remove();
    $("#mensaje").append("<p>" + mensaje + "</p><button name=aceptar>Aceptar</button>");
    //evento
    $("#mensaje button[name=aceptar]").click(function () {
        $("#aviso").toggle();
        $("#mensaje").toggle();
    });
}

function avisoLink(mensaje, link) {
    $("#aviso").show();
    $("#mensaje").show();
    $("#marco").children().remove();
    $("#marco").append("<p>" + mensaje + "</p><button name=aceptar class='btn btn-secondary'>Aceptar</button><br>");
    //evento
    $("#mensaje button[name=aceptar]").click(function () {
        $("#aviso").toggle();
        $("#mensaje").toggle();
        location.href = link;
    });
}


function avisoindex(mensaje) {
    $("#aviso").show();
    $("#mensaje").show();
    $("#mensaje").children().remove();
    $("#mensaje").append("<p>" + mensaje + "</p><button name=aceptar>Aceptar</button>");
    //evento
    $("#mensaje button[name=aceptar]").click(function () {
        $("#aviso").toggle();
        $("#mensaje").toggle();
        location.href = "index.html";
    });
}

function autodireccion() {
    // var busqueda = new google.maps.places.Autocomplete(
    //         document.getElementById("direccion"),
    //         document.getElementById("direccion-vivienda")
    //         );
}

function autodireccionCampo(id) {
}

function esperaAlert() {
    $("#aviso").show();
    $("#mensaje").show();
    $("#mensaje").children().remove();
    $("#mensaje").append("<p>" + espera + "</p>");
}

function eliminaspam() {
    $("#aviso").hide();
    $("#mensaje").hide();
    $("#contenidoEmergente").hide();
}

function info(texto) {
    $("#aviso").show();
    $("#mensaje").show();
    $("#mensaje").children().remove();
    $("#mensaje").append("<p>" + texto + "</p>");
}

function fechaEUR(fecha) {
    var fechaArray = fecha.split("-");
    var salida = fechaArray[2] + "/" + fechaArray[1] + "/" + fechaArray[0];
    return salida;
}

function EURO(importe) {
    var moneda = importe.toString();
    var importeArray = moneda.split(".");
    var salida = "";
    $.each(importeArray,function(index,value){
        if(index == 1){
            salida +=",";
        }
        if (value == 'undefined'){
            salida += "00"
        }else{
            salida += value;
        }
    });
    salida +=" €";
    return salida;
}


// REVISIONES

function vacio(texto) {
    if (texto == "" || texto == null || texto == [] || texto == " ") {
        return true;
    } else {
        return false;
    }
}

function revisaTexto(texto) {
    var revisado = texto;
    if(revisado === undefined){
        return false;
    }else if(revisado.length > 255)  {
        return false;
    } else {
        return true;
    }
}

function revisaEmail(texto) {
    var revisado = texto;
    if (revisado.length > 255) {
        return false;
    } else {
        var re = /^([\da-zñ_\.-]+)@([\da-zñ\.-]+)\.([a-z\.]{2,6})$/;
        if (!re.exec(revisado)) {
            return false;
        } else {
            return true;
        }
    }
}

function revisaNumero(texto) {
    var revisado = texto;
    if (revisado.length > 255) {
        return false;
    } else {
        var re = /^-?[0-9]+([,\.][0-9]*)?$/;
        if (!re.exec(revisado)) {
            return false;
        } else {
            return true;
        }
    }
}

function revisaIBAN(IBAN) {
    var salida = function fn_ValidateIBAN(IBAN) {
        console.log(IBAN);
        //Se pasa a Mayusculas  
        IBAN = IBAN.toUpperCase();
        //Se quita los blancos de principio y final.
        IBAN = IBAN.trim();
        IBAN = IBAN.replace(/\s/g, ""); //Y se quita los espacios en blanco dentro de la cadena

        var letra1, letra2, num1, num2;
        var isbanaux;
        var numeroSustitucion;
        //La longitud debe ser siempre de 24 caracteres
        if (IBAN.length != 24) {
            return false;
        }

        // Se coge las primeras dos letras y se pasan a números
        letra1 = IBAN.substring(0, 1);
        letra2 = IBAN.substring(1, 2);
        num1 = getnumIBAN(letra1);
        num2 = getnumIBAN(letra2);
        //Se sustituye las letras por números.
        isbanaux = String(num1) + String(num2) + IBAN.substring(2);
        // Se mueve los 6 primeros caracteres al final de la cadena.
        isbanaux = isbanaux.substring(6) + isbanaux.substring(0, 6);

        //Se calcula el resto, llamando a la función modulo97, definida más abajo
        resto = modulo97(isbanaux);
        if (resto == 1) {
            return true;
        } else {
            return false;
        }
        return salida;
    }

    function modulo97(iban) {
        var parts = Math.ceil(iban.length / 7);
        var remainer = "";

        for (var i = 1; i <= parts; i++) {
            remainer = String(parseFloat(remainer + iban.substr((i - 1) * 7, 7)) % 97);
        }

        return remainer;
    }

    function getnumIBAN(letra) {
        ls_letras = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        return ls_letras.search(letra) + 10;
    }
}


function validarDNI(value) {
    var validChars = 'TRWAGMYFPDXBNJZSQVHLCKET';
    var nifRexp = /^[0-9]{8}[TRWAGMYFPDXBNJZSQVHLCKET]{1}$/i;
    var nieRexp = /^[XYZ]{1}[0-9]{7}[TRWAGMYFPDXBNJZSQVHLCKET]{1}$/i;
    var pasaRexp = /^[a-z]{3}[0-9]{6}[a-z]?$/i;
    var str = value.toString().toUpperCase();
    var validar = false;
    if (!nifRexp.test(str)){
        validar = true;
    }
    if (!nieRexp.test(str)){
        validar = true;
    }
    if (!pasaRexp.test(str)){
        validar = true;
    }

    return validar;
//    var nie = str
//            .replace(/^[X]/, '0')
//            .replace(/^[Y]/, '1')
//            .replace(/^[Z]/, '2');
//
//    var letter = str.substr(-1);
//    var charIndex = parseInt(nie.substr(0, 8)) % 23;
//
//    if (validChars.charAt(charIndex) === letter)
//        return true;
//
//    return false;
}

function validarCIF(abc) {
    par = 0;
    non = 0;
    letras = "ABCDEFGHKLMNPQS";
    let = abc.charAt(0);

    if (abc.length != 9) {
        //alert('El Cif debe tener 9 dígitos');
        return false;
    }

    if (letras.indexOf(let.toUpperCase()) == -1) {
        //alert("El comienzo del Cif no es válido");
        return false;
    }

    for (zz = 2; zz < 8; zz += 2) {
        par = par + parseInt(abc.charAt(zz));
    }

    for (zz = 1; zz < 9; zz += 2) {
        nn = 2 * parseInt(abc.charAt(zz));
        if (nn > 9)
            nn = 1 + (nn - 10);
        non = non + nn;
    }

    parcial = par + non;
    control = (10 - (parcial % 10));
    if (control == 10)
        control = 0;

    if (control != abc.charAt(8)) {
        //alert("El Cif no es válido");
        return false;
    }
    //alert("El Cif es válido");
    return true;
}

function validarTelefono(tel) {
     
     if(/^[0-9]{9}$/.test(parseInt(tel,10))) {
       return true;
     }
     else {
       return false;
     }
}


//ACCIONES COMUNES

function deslogar() {
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        data: {
            deslogue: "ok",
        },
        method: "POST",
                beforeSend: function () {
                    esperaAlert();
                },
        error: function () {
            avisoindex("No se puede conectar al Servidor");
        },
        success: function (respuesta) {
            resString = respuesta;
        },
        complete: function () {
            eliminaspam();
            if (resString == "ok") {
                avisoindex("Hasta pronto!");
            }
        }
    });
}

