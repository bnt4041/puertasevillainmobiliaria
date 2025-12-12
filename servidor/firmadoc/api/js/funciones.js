/* 
 * Scripts
 * Voluta Estudio
 */
/*VARIABLES GLOBALES */
var esperaLink = "<div class='spinner-border text-primary' role='status'><span class='sr-only'>Un momento por favor...</span></div>";
var esperaSmall = "<img src='img/espera.gif' width=20>";
var mensaje = "";
setTimeout(function(){
    eliminaspam();
},500)

var geoDireccion = "";
var lat = "";
var long = "";
var fotos = 0;

function verSession() {
    var salida = "";
    $.ajax({
        url: "back/servidor.php",
        method: "POST",
        async: false,
        data: {
            session: "ok"
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            //resString = JSON.parse(respuesta);
            resString = respuesta;
            console.log(respuesta);

        },
        complete: function () {
            salida = resString;
        }
    });

    return salida;
};

function login(usuario, pass) {
    var salida = "";
    $.ajax({
        url: "back/servidor.php",
        method: "POST",
        async: false,
        data: {
            acceder: "ok",
            usuario: usuario,
            pass: pass
        },
        method: "POST",
        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            //resString = JSON.parse(respuesta);
            resString = respuesta;
            console.log(respuesta);

        },
        complete: function () {
            salida = resString;
            latlong();
        }
    });

    return salida;
};

function cerrarSession() {
    var salida = "";
    $.ajax({
        url: "back/servidor.php",
        method: "POST",
        async: false,
        data: {
            cerrarSession: "ok"
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            //resString = JSON.parse(respuesta);
            resString = respuesta;
            console.log(respuesta);

        },
        complete: function () {
            salida = resString;
        }
    });

    return salida;
};


function proyectosLista(div) {
    var proyectos = "";
    $.ajax({
        url: "back/servidor.php",
        method: "POST",
        async: false,
        data: {
            proyectos: "ok",
        },
        method: "POST",
        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = JSON.parse(respuesta);
        },
        complete: function () {
            salida = resString;
            $.each(resString, function (key, value) {
                $(div).append("<option value='" + value.rowid + "'>" + value.ref + "-" + value.title + "</option>")
            });
            // $(div).select2();

        }
    });
}

function parteAbierto() {
    var proyectos = "";
    $.ajax({
        url: "back/servidor.php",
        method: "POST",
        async: false,
        data: {
            parteAbierto: "ok",
        },
        method: "POST",
        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = JSON.parse(respuesta);
            console.log(resString);
        },
        complete: function () {
            salida = resString;
            if (resString[0].length > 0) {
                //PARTE ABIERTO
                $("#cerrarParte").show();
                $("#abreParte").hide();
                //relleno de datos
                $("#parteId").val(resString.id);
                $("#proyectos option[value='" + resString.fk_project + "']").attr("selected", true);
                $(".select2-selection__rendered").html($("#proyectos option[value='" + resString.fk_project + "']").html());
                $("#firmaAbierto").append("<h5>PARTE ABIERTO</h5>");
                $("#firmaAbierto").append("<h6>Hora: " + (resString.datep.split(' '))[1] + "</h6>");
                $("#firmaAbierto").append("<img src='" + resString.firma64 + "'>");
                $("select").attr("disabled", true);
                $("#inicioForm").hide();

            } else {
                //PARTE SIN ABRIR
                $("#cerrarParte").hide();
                $("#abreParte").show();
                $("#firmaAbierto").empty();
                $("#inicioForm").show();
            }


        }
    });
}


function anuncio(mensaje) {
    $("#aviso").show();
    $("#mensaje").show();
    $("#mensaje").children().remove();
    $("#mensaje").append("<p>" + mensaje + "</p><button name=aceptar class='btn btn-success'>Aceptar</button>");
    //evento
    $("#mensaje button[name=aceptar]").click(function () {
        $("#aviso").toggle();
        $("#mensaje").toggle();
    });
}

function aviso(mensaje) {
    $("#aviso").show();
    $("#mensaje").show();
    $("#mensaje").children().remove();
    $("#mensaje").append("<p>" + mensaje + "</p><button name=aceptar class='btn btn-success'>Aceptar</button>");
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

function espera() {
    $("#aviso").show();
    $("#mensaje").show();
    $("#mensaje").children().remove();
    $("#mensaje").append("<p>" + esperaLink + "</p>");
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


function existe(valor) {
    if (valor === null || valor === NaN || valor == "NaN" || valor == "" || valor == undefined || valor == null || valor == "(NULL)" || String(valor).trim() == "") {
        return false;
    } else {
        return true;
    }
}

function fechaFormat(input) {
    let dateParts = input.split(" ");
    let fecha = dateParts[0];
    let hora = dateParts[1] || "00:00:00";

    // Verificar el formato de fecha y corregir si es necesario
    if (fecha.length === 10) {
        fecha += " " + hora;
    }

    let dateObj = new Date(fecha);
    if (isNaN(dateObj.getTime())) {
        // Si el formato de fecha es inválido, usar la fecha y hora actuales
        dateObj = new Date();
        hora = dateObj.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        fecha = dateObj.toISOString().slice(0, 19).replace("T", " ");
    }

    // Formatear la fecha en 'yyyy-mm-dd' y 'dd-mm-yyyy'
    let date = fecha.split(" ")[0];
    let dateEUR = date.split("-").reverse().join("-");

    // Crear un objeto JSON con las fechas y la hora
    let result = {
        date: date,
        dateEUR: dateEUR,
        hora: hora
    };

    return result;
}

function latlong() {
    navigator.geolocation.watchPosition(function (position) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((position) => {
                lat = position.coords.latitude;
                long = position.coords.longitude;
            })
        } else {
            aviso("Acepte por favor la geolocalización;")
        }

    },
        function (error) {
            if (error.code == error.PERMISSION_DENIED)
                aviso("Acepte por favor la geolocalización;")
        });
}


function addFotoGaleria() {
    fotos++;

    addFoto("f_" + fotos, "#fotosInputs");
    setTimeout(function () {
        $("input[type='file'].filefield").change(function () {
            if (peso() > 16) {
                alert("No se puede subir más de 16 Mb en total. Superado");
                $(this).parent().parent().remove();
            }
        })

    }, 350)


}


function verificaParte(form) {
    respuesta = true;
    $(form).find("input").each(function (div) {
        if ($(this).attr("data-sb-validations") == "required" && !existe($(this).val())) {

            respuesta = false;
            $('div[data-sb-feedback="' + $(this).attr('name') + ':required"]').show();
            $(this).click(function () {
                $('div[data-sb-feedback="' + $(this).attr('name') + ':required"]').hide();
            })
        };
    });
    $(form).find("select").each(function (div) {
        if ($(this).attr("data-sb-validations") == "required" && !existe($(this).val())) {

            respuesta = false;
            $('div[data-sb-feedback="' + $(this).attr('name') + ':required"]').show();
            $(this).click(function () {
                $('div[data-sb-feedback="' + $(this).attr('name') + ':required"]').hide();
            })
        };
    });
    $(form).find("textarea").each(function (div) {
        if ($(this).attr("data-sb-validations") == "required" && !existe($(this).val())) {

            respuesta = false;
            $('div[data-sb-feedback="' + $(this).attr('name') + ':required"]').show();
            $(this).click(function () {
                $('div[data-sb-feedback="' + $(this).attr('name') + ':required"]').hide();
            })
        };
    });
    return respuesta;
}

function mapa(direccion) {
    // Expresión regular que busca las palabras al principio de la dirección
    var regex = /^(calle|plaza|residencial|avenida|urbanizacion|parque)\s+/i;

    // Eliminar las palabras al principio de la dirección
    var direccionSinPrefijo = direccion.replace(regex, '');

    var win = window.open("https://www.google.es/maps/place/" + direccionSinPrefijo, '_blank');
}

function contactsList(listaString) {
    lista = JSON.parse(listaString.replace(/\|/g, '"'));
    //imprimir en aviso
    pinta = "";
    $.each(lista, function (ind, val) {
        pinta += "<h6 class='w-100'><b>" + val.contacto + "</b></h6>";
        pinta += "<h6 class='w-100'><i class='fa fa-phone'></i> <a href='tel://" + val.tel + "'>" + val.tel + "</a></h6><hr>";
    })
    aviso(pinta);

}

function getParte(idParte) {
    salida = [{}];
    $.ajax({
        url: "back/servidor.php",
        method: "POST",
        async: false,
        data: {
            getParte: idParte,
        },
        method: "POST",
        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = JSON.parse(respuesta);
            console.log(resString);
        },
        complete: function () {
            salida = resString;
        }
    });
    return salida;
}


function openParte(idParte, direccion) {
    //Datos del Parte
    dP = getParte(idParte);
    console.log(dP);
    espera();
    setTimeout(function () {
        $("#main").load("inc/parte.html", function () {
             //ELIMINAR ACCION FORM
             $("form").submit(function (e) {
                e.preventDefault();
            })
            //DATOS PRINCIPALES
            $("#idCommande").val(dP.rowid);
            $("#idCita").val(dP.events[0].id);
            //inyeccion de datos
            $("#nombre").val(dP.soc[0].nom);
            $("#direccion").val(direccion);
            $("#dni").val(dP.soc[0].tva_intra);
            //trabajos
            $("#notaParte").html(dP.note_private);
            //contacto
            $.each(dP.contacts, function (key2, value2) {
                if (value2.fk_c_type_contact == 25) {
                    $("#nombreContacto").val(value2.firstname + " " + value2.lastname);
                    $("#telefonoContacto").val(value2.phone);
                    $("#emailContacto").val(value2.email);
                }
            });
            
            //lineas
            $.each(dP.lines, function (key2, value2) {
                if (value2.fk_c_type_contact == 25) {
                    importes.addRow({ desLinea: value2.desc, qtyLinea: value2.qty, pu: value2.subprice, percentLinea: value2.total_tva, totalLinea: value2.total_ttc }, true);
                }
            });
        });
        eliminaspam();
    }, 250);

}


function listadoPartes(div) {
    var proyectos = "";
    $.ajax({
        url: "back/servidor.php",
        method: "POST",
        async: false,
        data: {
            listadoPartes: "ok",
        },
        method: "POST",
        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = JSON.parse(respuesta);
            console.log(respuesta);
        },
        complete: function () {
            // salida = resString;
            contactos = [];
            $.each(resString, function (key, value) {
                //direccion principal o la de la ficha o la de contactos 25 (el primero)
                direccion = value.soc[0].address + " " + value.soc[0].zip + ", " + value.soc[0].town;
                contactos.push({ 'contacto': value.soc[0].nom, 'tel': value.soc[0].phone });
                $.each(value.contacts, function (key2, value2) {
                    if (value2.fk_c_type_contact == 25) {
                        if (existe(value2.address)) {
                            direccion = value2.address + " " + value2.zip + ", " + value2.town;
                        }
                        contactos.push({ 'contacto': value2.firstname + " " + value2.lastname, 'tel': value2.phone });
                    }
                });
                //fecha Cita
                fechaCita = fechaFormat(value.events[0].datep);
                button = "<div class='commande' class='m-1' id='" + key + "'Commande>";
                button += "<b><span class='fas fa-clock'></span> " + fechaCita.dateEUR + " </b>/ ";
                button += fechaCita.hora;
                button += "<div class='btn btn-primary w-100' onClick='openParte(" + value.rowid + ",\"" + direccion + "\")'>" + value.soc[0].nom + "<br>";
                button += value.ref_client + "<br>";
                button += direccion + "<br></div>";
                button += "</div>";
                button += "<div class='row w-100 p-1 ml-1'>";
                button += "<div class='col text-center'><span class='badge badge-success w-100' style='font-size:20px;height:38px' onClick='mapa(\"" + direccion + "\")'><i class='fa-solid fa-location-dot'></i></span></div>";
                button += "<div class='col text-center'><span class='badge badge-secondary w-100' style='font-size:20px;height:38px' onClick='contactsList(\"" + JSON.stringify(contactos).replace(/"/g, "|") + "\")'><i class='fa-solid fa-phone'></i></span></div>";
                button += "<div class='col- text-center'><span class='badge badge-danger w-100' style='font-size:20px;height:38px'><i class='fa-solid fa-arrow-right-arrow-left'></i></span></div>";
                button += "</div></div>";

                //inyecta al listado
                $(div).append(button);
            });
            // $(div).select2();

        }
    });
}

function volver(){
    $("#main").load("inc/loginIndex.html");
}