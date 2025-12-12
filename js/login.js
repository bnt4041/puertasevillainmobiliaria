/* 
 * @author: Voluta Estudio
 * 
 */
//VARIABLES LOCALES
var nuevoUsuario = "";
var nuevaVivienda = 0;
var vivienda_id = "";
var propietario_id = "";
var tercero_id = "";
var listadoVivienda = new Array();
var pestana = "";
var rol = "";
var ventanaActual = new Array; //url de la ventana actual
ventanaActual['url'] = "";
ventanaActual['contenedor'] = "";
var urlMain = "";
var mantenimiento_id = "";

// mod. Contratos Propietarios
var nuevoContrato = 0;
var renovarContrato = 0;
var modificarContrato = 0;
var nuevoContratoInquilino = 0;
var modificarContratoInquilino = 0;
var renovarContratoInquilino = 0;
var viviendaTitulo = "";
var contratoId = "";
var nuevaFactura = "";
var facturaId = "";
var rmaId = "";
var contaId = "";
// Alarmas
var alarmaInquilino = 0;
var alarmaFactura = 0;
var alarmaContabilidad = 0;
var alarmaRma = 0;
var modificarFactura = 0;
var filtro = "";


//FUNCIONES

/////////////////////////////////////////DISPLAY
function cargarmenu() {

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
            if (resString == "public" || resString == "") {
                avisoindex("Usted no tiene permiso para acceder en esta zona");
            } else if (resString == "administrador") {
                rol = resString;
                //$("#contenido").children().remove();
                $("#buscador").load("inc/buscador/front/buscador.html");
                $("#main").load("inc/cm.html");
                $("#menu-login-ppal").load("inc/cabeceraadmin.html");
                //$("#menu-alarma").load("inc/alarmas.html");
                $("#menu-opciones").load("inc/opciones.html");
                eliminaspam();
            } else if (resString == "propietario") {
                rol = resString;
                tercero_id = usuarioID();
                $("#buscador").load("inc/rolPropietario/buscador/front/buscador.html");
                $("#main").load("https://www.google.es");
                $("#menu-login-ppal").load("inc/cabeceraPropietario.html");
            }
        }
    });
}

function linkLogin(opciones, menu, contenido) {
    //Borramos lienzo
    $("#menu-opciones").children().remove();
    $("#contenido").children().remove();
    $("#contenido").append("<div id='menu-2'></div>");
    $("#contenido").append("<div id='main'></div>");
    //Opciones
    $("#menu-opciones").load(opciones);
    //menu-2
    $("#menu-2").load(menu);
    //Cuerpo
    $("#main").load(contenido);
}

function emergenteForm(url) {
    $("#aviso").show();
    $("#contenidoEmergente").show();
    $("#contenidoEmergenteCuerpo").load(url);
}

////////////////////////////////////////VIVIENDA
function ingresarVivienda() {
    // Datos control
    var datosOk = true;
    var errores = "";
    // Datos recogidos
    var direccionVivienda = $("#direccion-vivienda");
    var superficieVivienda = $("#superficie-vivienda");
    var bagnosVivienda = $("#bagnos-vivienda");
    var fotosVivienda = $("#vivienda-fotos");
    var propietarioVivienda = $("#lista-propietario");
    var habitacionesVivienda = $("#habitaciones-vivienda");
    var suministrosVivienda = $("#suministros");
    var colorVivienda = $("#color");
    var catastroVivienda = $("#catastro-vivienda");
    var certificadoVivienda = $("#certificado-vivienda");
    var compañiaVivienda = $("#compañia-vivienda")
    var nombreCompañia = $("#nombre-suministros");
    var nContratoVivienda = $("#nContrato-vivienda");
    //ARCHIVOS
    //    var archivos = new FormData();
    //    var ficheros = fotosVivienda.files;
    //    for(i=0; i<ficheros.length; i++){
    //        archivos.append('archivo'+i,ficheros[i]); //Añadimos cada archivo al array con un indice direfente
    //    } 

    //Comprobación de datos

    //TEXTOS
    if (vacio(direccionVivienda.val()) == true || revisaTexto(direccionVivienda.val()) == false) {
        datosOk = false;
        direccionVivienda.addClass('error');
        direccionVivienda.val("Revise la dirección por favor");
        errores += "Revise la dirección, por favor. <br>";
    }
    
    //SELECCIONES
    if (vacio(propietarioVivienda.val()) == true) {
        datosOk = false;
        propietarioVivienda.addClass('error');
        errores += "Revise el propietario, no puede esta vacío, por favor. <br>";
    }
    ;

    if (vacio(colorVivienda.val()) == true) {
        datosOk = false;
        colorVivienda.addClass('error');
        errores += "Revise el color, no puede esta vacío, por favor. <br>";
    }

    //NUMEROS

    if (revisaNumero(superficieVivienda.val()) == false) {
        datosOk = false;
        superficieVivienda.addClass('error');
        superficieVivienda.val("");
        errores += "Revise la superficie, sólo números. <br>";
    }
    ;

    if (revisaNumero(bagnosVivienda.val()) == false) {
        datosOk = false;
        bagnosVivienda.addClass('error');
        bagnosVivienda.val("");
        errores += "Revise la baños, sólo números. <br>";
    }
    ;

    if (revisaNumero(habitacionesVivienda.val()) == false) {
        datosOk = false;
        habitacionesVivienda.addClass('error');
        habitacionesVivienda.val("");
        errores += "Revise las habitaciones, sólo números. <br>";
    }
    ;

    // FICHEROS



    // REVISAR ERRORES

    if (datosOk == false) {
        $("#errores-vivienda").children().remove();
        $("#errores-vivienda").addClass("alert alert-danger");
        $("#errores-vivienda").append("<p>" + errores + "</p>");
        $("input").blur(function () {
            $(this).removeClass('error');
            $(this).addClass('rellenado');
        });
        $("select").blur(function () {
            $(this).removeClass('error');
            $(this).addClass('rellenado');
        });
    } else {
        $("#errores-vivienda").children().remove();
        //alert("todo-correcto"); //Ingresar Vivienda y fotos
        ////////SUBIDA A SERVIDOR
        $.ajax({
            url: "servidor/servidor.php",
            method: "POST",
            data: {
                ingresaVivienda: "ok",
                ref: $("#ref").html(),
                direccionVivienda: direccionVivienda.val(),
                superficieVivienda: superficieVivienda.val(),
                bagnosVivienda: bagnosVivienda.val(),
                propietarioVivienda: propietarioVivienda.val(),
                habitacionesVivienda: habitacionesVivienda.val(),
                suministrosVivienda: suministrosVivienda.val(),
                colorVivienda: colorVivienda.val(),
                certificadoVivienda: certificadoVivienda.val(),
                catastroVivienda: catastroVivienda.val(),
                nContratoVivienda:nContratoVivienda.val(),
                compañiaVivienda:compañiaVivienda.val(),
                nombreCompañia:nombreCompañia.val()



            },

            beforeSend: function () {
                resString = "";
                esperaAlert();
            },

            error: function () {
                // avisoindex("No se puede conectar al Servidor");
            },

            success: function (respuesta) {
                resString = "";
                resString = respuesta;
                console.log(respuesta);

            },
            complete: function () {
                aviso("Vivienda nº " + resString + " Creada correctamente");
                //linkLogin("inc/opciones.html", "", "listado-vivienda.html")
                $("input").attr("disabled", true);
                $("#text").attr("disabled", false);
                $("select").attr("disabled", true);
                $("botones-aciones").hide();
            }
        })
    }
}

function modificarVivienda() {
    // Datos control
    var datosOk = true;
    var errores = "";
    // Datos recogidos
    var direccionVivienda = $("#direccion-vivienda");
    var superficieVivienda = $("#superficie-vivienda");
    var bagnosVivienda = $("#bagnos-vivienda");
    var fotosVivienda = $("#vivienda-fotos");
    var propietarioVivienda = $("#lista-propietario");
    var habitacionesVivienda = $("#habitaciones-vivienda");
    var suministrosVivienda = $("#suministros");
    var colorVivienda = $("#color");


    //Comprobación de datos

    //TEXTOS
    if (vacio(direccionVivienda.val()) == true || revisaTexto(direccionVivienda.val()) == false) {
        datosOk = false;
        direccionVivienda.addClass('error');
        direccionVivienda.val("Revise la dirección por favor");
        errores += "Revise la dirección, por favor. <br>";
    }
    //SELECCIONES
    if (vacio(propietarioVivienda.val()) == true) {
        datosOk = false;
        propietarioVivienda.addClass('error');
        errores += "Revise el propietario, no puede esta vacío, por favor. <br>";
    }
    ;

    //NUMEROS

    if (revisaNumero(superficieVivienda.val()) == false) {
        datosOk = false;
        superficieVivienda.addClass('error');
        superficieVivienda.val("");
        errores += "Revise la superficie, sólo números. <br>";
    }
    ;

    if (revisaNumero(bagnosVivienda.val()) == false) {
        datosOk = false;
        bagnosVivienda.addClass('error');
        bagnosVivienda.val("");
        errores += "Revise la baños, sólo números. <br>";
    }
    ;

    if (revisaNumero(habitacionesVivienda.val()) == false) {
        datosOk = false;
        habitacionesVivienda.addClass('error');
        habitacionesVivienda.val("");
        errores += "Revise las habitaciones, sólo números. <br>";
    }
    ;

    // FICHEROS



    // REVISAR ERRORES

    if (datosOk == false) {
        $("#errores-vivienda").children().remove();
        $("#errores-vivienda").addClass("alert alert-danger");
        $("#errores-vivienda").append("<p>" + errores + "</p>");
        $("input").blur(function () {
            $(this).removeClass('error');
            $(this).addClass('rellenado');
        });
        $("select").blur(function () {
            $(this).removeClass('error');
            $(this).addClass('rellenado');
        });
    } else {
        $("#errores-vivienda").children().remove();

        $.ajax({
            url: "servidor/servidor.php",
            method: "POST",
            data: {
                modificaVivienda: "ok",
                viviendaId: vivienda_id,
                direccionVivienda: direccionVivienda.val(),
                superficieVivienda: superficieVivienda.val(),
                bagnosVivienda: bagnosVivienda.val(),
                propietarioVivienda: propietarioVivienda.val(),
                habitacionesVivienda: habitacionesVivienda.val(),
                suministrosVivienda: suministrosVivienda.val(),
                colorVivienda: colorVivienda.val(),
                obs: $("#obs").val(),
                ref: $("#ref").html(),
                catastroVivienda: $("#catastro-vivienda").val(),
                certificadoVivienda: $("#certificado-vivienda").val(),

            },

            beforeSend: function () {
                resString = "";
                esperaAlert();
            },

            error: function () {
                avisoindex("No se puede conectar al Servidor");
            },

            success: function (respuesta) {
                resString = "";
                resString = respuesta;
                console.log(respuesta);

            },
            complete: function () {
                eliminaspam();
                aviso("Vivienda nº " + resString + " Modificada correctamente");
                $("#main").empty();
                $("#main").load(urlMain);
            }
        })
    }
}
////////////////////////////////////////USUARIO

function ingresarUsuario() {
    // Datos control
    var datosOk = true;
    var errores = "";
    // Datos recogidos
    var nombre = $("#nombre");
    var apellido1 = $("#apellido1");
    var apellido2 = $("#apellido2");
    var iban = $("#iban");
    var iban2 = $("#iban2");
    var direccion = $("#direccion");
    var formaPago = $("#forma-pago");
    var email = $("#email");
    var telefono = $("#telefono");
    var localidad = $("#localidad");
    var entidad = $("#entidad");
    var nacionalidad = $("#nacionalidad");
    var nif = $("#nif");
    //Comprobación de datos
    //TEXTOS
    if (vacio(nombre.val()) == true || revisaTexto(nombre.val()) == false) {
        datosOk = false;
        nombre.addClass('error');
        nombre.val("Revise el nombre por favor");
        errores += "Revise el nombre, por favor. <br>";
    }
    if (revisaTexto($("#apellido1").val()) == false) {
        datosOk = false;
        apellido1.addClass('error');
        apellido1.val("Revise el primer apellido por favor");
        errores += "Revise el primer apellido, por favor. <br>";
    }
    if (revisaTexto(apellido2.val()) == false) {
        datosOk = false;
        apellido2.addClass('error');
        apellido2.val("Revise el segundo apellido por favor");
        errores += "Revise el segundo apellido, por favor. <br>";
    }
    if (revisaTexto(direccion.val()) == false) {
        datosOk = false;
        direccion.addClass('error');
        direccion.val("Revise la dirección por favor");
        errores += "Revise la dirección, por favor. <br>";
    }
    // IBAN

    // IBAN1
    if (revisaIBAN(iban.val()) == false) {
        datosOk = false;
        iban.addClass('error');
        iban.val("Revise la cuenta bancaria por favor");
        errores += "Revise la cuenta, por favor. <br>";
    }

/*      // SEGUNDO CAMPO IBAN
    if (revisaIBAN(iban2.val()) == false) { 
        datosOk = false;
        iban.addClass('error');
        iban.val("Revise la ssegunda cuenta bancaria por favor");
        errores += "Revise la cuenta, por favor. <br>";
    } */

    //email
    if (vacio(email.val()) == true || revisaEmail(email.val()) == false) {
        datosOk = false;
        email.addClass('error');
        email.val("Revise el email por favor");
        errores += "Revise el email, por favor. <br>";
    }

    // DOCUMENTOS
    if (validarDNI(nif.val()) == false && validarCIF(nif.val()) == false) {
        datosOk = false;
        nif.addClass('error');
        nif.val("Revise el nif/nie/CIF por favor");
        errores += "Revise el nif/nie/CIF, por favor. <br>"
    }
    // TELEFONO
    if (validarTelefono(telefono.val()) == false) {
        datosOk = false;
        telefono.addClass('error');
        telefono.val("Revise el Telefono por favor");
        errores += "Revise el Telefono, por favor. <br>"
    }



    // COMPROBAR DATOS

    if (datosOk == false) {
        $("#errores").children().remove();
        $("#errores").addClass("alert alert-danger");
        $("#errores").append("<p>" + errores + "</p>");
        $("input").blur(function () {
            $(this).removeClass('error');
            $(this).addClass('rellenado');
        });
    } else {
        $("#errores").children().remove();
        $("#errores").removeClass("alert alert-danger");

        //INGRESAMOS DATOS EN SERVIDOR
        $.ajax({
            url: "servidor/servidor.php",
            method: "POST",
            data: {
                ingresaUsuario: "ok",
                nombre: nombre.val(),
                apellido1: apellido1.val(),
                apellido2: apellido2.val(),
                iban: iban.val(),
                iban2: iban2.val(),
                direccion: direccion.val(),
                formaPago: formaPago.val(),
                email: email.val(),
                telefono: telefono.val(),
                nif: nif.val(),
                tipo: nuevoUsuario,
                localidad: localidad.val(),
                entidad: entidad.val(),
                nacionalidad: nacionalidad.val()

            },

            beforeSend: function () {
                resString = "";
                esperaAlert();
            },

            error: function () {
                avisoindex("No se puede conectar al Servidor");
            },

            success: function (respuesta) {
                resString = "";
                resString = respuesta;
                console.log(respuesta);

            },
            complete: function () {
                aviso("Usuario nº " + resString + " Creado correctamente. El usuario debe confirmar email");
                $("#main").load(urlMain);

            }
        });
    }
}

function modificarUsuario() {
    // Datos control
    var datosOk = true;
    var errores = "";
    // Datos recogidos
    var nombre = $("#nombre");
    var apellido1 = $("#apellido1");
    var apellido2 = $("#apellido2");
    var iban = $("#iban");
    var iban2 = $("#iban2");
    var direccion = $("#direccion");
    var formaPago = $("#forma-pago");
    var email = $("#email");
    var telefono = $("#telefono")
    var nif = $("#nif");
    var localidad = $("#localidad");
    var entidad = $("#entidad");
    var nacionalidad = $("#nacionalidad");
    //Comprobación de datos
    //TEXTOS
    if (vacio(nombre.val()) == true || revisaTexto(nombre.val()) == false) {
        datosOk = false;
        nombre.addClass('error');
        nombre.val("Revise el nombre por favor");
        errores += "Revise el nombre, por favor. <br>";
    }
    if (revisaTexto($("#apellido1").val()) == false) {
        datosOk = false;
        apellido1.addClass('error');
        apellido1.val("Revise el primer apellido por favor");
        errores += "Revise el primer apellido, por favor. <br>";
    }
    if (revisaTexto(apellido2.val()) == false) {
        datosOk = false;
        apellido2.addClass('error');
        apellido2.val("Revise el segundo apellido por favor");
        errores += "Revise el segundo apellido, por favor. <br>";
    }
    if (revisaTexto(direccion.val()) == false) {
        datosOk = false;
        direccion.addClass('error');
        direccion.val("Revise la dirección por favor");
        errores += "Revise la dirección, por favor. <br>";
    }
    // IBAN
    if (revisaIBAN(iban.val()) == false) {
        datosOk = false;
        iban.addClass('error');
        iban.val("Revise la cuenta bancaria por favor");
        errores += "Revise la cuenta, por favor. <br>";
    }
    //email
    if (vacio(email.val()) == true || revisaEmail(email.val()) == false) {
        datosOk = false;
        email.addClass('error');
        email.val("Revise el email por favor");
        errores += "Revise el email, por favor. <br>";
    }

    // DOCUMENTOS
    if (validarDNI(nif.val()) == false && validarCIF(nif.val()) == false) {
        datosOk = false;
        nif.addClass('error');
        nif.val("Revise el nif/nie/CIF por favor");
        errores += "Revise el nif/nie/CIF, por favor. <br>"
    }
    // TELEFONO
    if (validarTelefono(telefono.val()) == false) {
        datosOk = false;
        telefono.addClass('error');
        telefono.val("Revise el Telefono por favor");
        errores += "Revise el Telefono, por favor. <br>"
    }



    // COMPROBAR DATOS

    if (datosOk == false) {
        $("#errores").children().remove();
        $("#errores").addClass("alert alert-danger");
        $("#errores").append("<p>" + errores + "</p>");
        $("input").blur(function () {
            $(this).removeClass('error');
            $(this).addClass('rellenado');
        });
    } else {
        $("#errores").children().remove();
        $("#errores").removeClass("alert alert-danger");

        //INGRESAMOS DATOS EN SERVIDOR
        $.ajax({
            url: "servidor/servidor.php",
            method: "POST",
            data: {
                modificaUsuario: "ok",
                nombre: nombre.val(),
                apellido1: apellido1.val(),
                apellido2: apellido2.val(),
                iban: iban.val(),
                iban2: iban2.val(),
                direccion: direccion.val(),
                formaPago: formaPago.val(),
                email: email.val(),
                telefono: telefono.val(),
                nif: nif.val(),
                tercero: tercero_id,
                localidad: localidad.val(),
                entidad: entidad.val(),
                nacionalidad: nacionalidad.val()


            },

            beforeSend: function () {
                resString = "";
                esperaAlert();
            },

            error: function () {
                avisoindex("No se puede conectar al Servidor");
            },

            success: function (respuesta) {
                resString = "";
                resString = respuesta;
                console.log(respuesta);

            },
            complete: function () {
                aviso("Usuario Modificado Correctamente");
                $("#main").load(urlMain);
            }
        });
    }
}

/////////////////////////////////////////COMPROBACIONES
function existeCorreo(emailenvio, elemento) {
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        data: {
            existeEmail: "ok",
            email: emailenvio,
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = respuesta;

        },
        complete: function () {
            if (resString == "ok") {

            } else {
                datosOk = false;
                elemento.removeClass('revisado');
                elemento.addClass('error');
                elemento.val("dato Registrado");
                elemento += "El dato está registrado. <br>";
            }
        }
    });
}

function existeNif(nif, elemento) {
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        data: {
            existeNif: "ok",
            nif: nif,
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = respuesta;
        },
        complete: function () {
            if (resString == "ok") {

            } else {
                datosOk = false;
                elemento.addClass('error');
                elemento.val("dato Registrado");
                elemento += "El dato está registrado. <br>";
            }
        }
    })
}

function existeTelefono(telefono, elemento) {
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        data: {
            existeTelefono: "ok",
            telefono: telefono,
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = respuesta;
            console.log(resString);
        },
        complete: function () {
            if (resString == "ok") {
                return true;
            } else {
                datosOk = false;
                elemento.addClass('error');
                elemento.val("dato Registrado");
                elemento += "El dato está registrado. <br>";
            }
        }
    });
}

///////////////////////////////////////CONSULTA DATOS DE TABLAS

function consultaID(tabla, id, campo) {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            consultaID: "ok",
            id: id,
            tabla: tabla,
            campo: campo
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = respuesta;
        },
        complete: function () {
            salida = resString;
        }
    });

    return salida;

}

function selectMYSQL(select, tabla, where, esArray) {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            selectMYSQL: "ok",
            select: select,
            tabla: tabla,
            where: where,
            esArray: (esArray) ? 1 : 0
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            (esArray) ? resString = JSON.parse(respuesta) : resString = respuesta;
        },
        complete: function () {
            salida = resString;
        }
    });

    return salida;

}


function queryMYSQL(queryString, esArray) {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            queryMYSQL: "ok",
            queryString: queryString,
            esArray: (esArray) ? 1 : 0
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            (esArray) ? resString = JSON.parse(respuesta) : resString = respuesta;
            console.log(esArray);
        },
        complete: function () {
            salida = resString;
        }
    });

    return salida;

}

//Carga registro completo

function registroID(tabla, id) {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            registroID: "ok",
            id: id,
            tabla: tabla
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
        }
    });

    return salida;
}


function registroBD(tabla, keys, datos) {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            registro: "ok",
            tabla: tabla,
            keys: keys.toString(),
            datos: datos.toString()
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = respuesta;
        },
        complete: function () {
            salida = resString;
        }
    });

    return salida;
}
////////////////////////////////////////// RESTABLECER VALORES

////////////////////////////////////////// MODIFICAR CAMPO-TABLA
function modificaID(tabla, id, campo, valor) {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            modificaID: "ok",
            id: id,
            tabla: tabla,
            campo: campo,
            valor: valor
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = respuesta;
        },
        complete: function () {
            salida = resString;
        }
    });

    return salida;
}

////////////////////////////////////////// BORRAR REGISTRO-TABLA

function borrarID(tabla, id) {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            borrarID: "ok",
            id: id,
            tabla: tabla,
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = respuesta;
        },
        complete: function () {
            salida = resString;
        }
    });

    return salida;

}


function usuarioID() {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            verIdUsuario: "ok",
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = respuesta;
        },
        complete: function () {
            salida = resString;
        }
    });

    return salida;

}



///////////////////////////////////////////// BORRAR DOCUMENTO

function borrarDocumento(id) {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            borrarDocumento: "ok",
            id: id,
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = "";
            resString = respuesta;
        },
        complete: function () {
            salida = resString;
        }
    });
    var todoOk = borrarID("documento", id);

    return todoOk;
}

//////////////////////////////////////// LISTADOS
function listadoviviendas() {
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            listadoVivienda: "ok"

        },
        method: "POST",

        beforesend: function () {
            esperaAlert();
        },

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            listadoVivienda = JSON.parse(respuesta);
        },
        complete: function () {
            //eliminaspam();
        }
    });
}




///////////////////////////////////////  LISTADO DOCUMENTOS

function listadoDocumentos(vivienda, propietario, inquilino, gasto, rma, chat, div) {
    //id_vivienda: id de la vivienda
    //div: contenedor de tabla
    var salida = new Array;
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            listadoDocumentos: "ok",
            vivienda: vivienda,
            propietario: propietario,
            inquilino: inquilino,
            gasto: gasto,
            rma: rma,
            chat: chat,
            rol: rol
        },

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            salida = JSON.parse(respuesta);
            console.log(salida);
        }
        ,
        complete:
            function () {
                var listaDoc = new Tabulator(div, {
                    data: salida,
                    locale: "es",
                    layout: "fitColumns",
                    responsiveLayout: "hide",
                    tooltips: true,
                    addRowPos: "top",
                    history: true,
                    paginationSize: 10,
                    movableColumns: true,
                    movableRows: true, //enable movable rows
                    movableRowsConnectedElements: ".item", //element to receive rows
                    movableRowsElementDrop: function (e, element, row) {
                        idDoc = row.getData().id;
                        item_id = $(element).attr("item_id");
                        tipo = $(element).attr("tipo");
                        alert("idDoc: " + idDoc + " item: " + item_id);
                        modDoc(idDoc, item_id, tipo);
                        //setData actualiza los campos de la tabla con el parametro salida
                        listaDoc.setData(salida);
                        
                        
                    },
                    headerFilterPlaceholder: "Filtrado...", //set column header placeholder text
                    resizableRows: true,
                    initialSort: [{ column: "nombre", dir: "asc" },],
                    columns: [
                        {
                            title: "fecha", field: "fecha", width: 125,
                            formatter: function (cell, formatterParams) { //celda calculada
                                var finicio = cell.getValue() //asi se obtiene datos de un row/celda
                                return fechaEUR(finicio);
                            }
                        },
                        {
                            title: "Vivienda", field: "fk_vivienda", hozAlign: "left", width: 150, headerFilter: "input",
                            formatter: function (cell, formatterParams) { //celda calculada
                                var vivienda_id = cell.getRow().getData().fk_vivienda;
                                var direccion = consultaID("vivienda", vivienda_id, "direccion");
                                return direccion;
                            }
                        },
                        { title: "Nombre", field: "nombre", headerFilter: "input" },
                        { title: "Observaciones", field: "observaciones", headerFilter: "input" },
                        {
                            title: "Link", hozAlign: "center", width: 50, formatter: function () {
                                return "<img src='img/link.jpg' width=20 alt='link'>";
                            },
                            cellClick: function (e, cell) {
                                var valorid = cell.getRow().getData().id + ".";
                                valorid += cell.getRow().getData().extension;//asi se obtiene datos del fichero
                                window.open("../files/" + valorid, "_blank");
                            }
                        },
                        {
                            title: "Eliminar", hozAlign: "center", width: 50, formatter: function () {
                                return "<img src='img/borrar.png' width=20 alt='Word'>";
                            },
                            cellClick: function (e, cell) {
                                var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                                $("#aviso").show();
                                $("#mensaje").show();
                                $("#mensaje").children().remove();
                                $("#mensaje").append("<p>¿Seguro que quieres borrar?</p><button class ='btn btn-danger' name=aceptar>Si</button><button class='btn btn-primary' name=cerrar>No</button>");
                                //evento
                                $("#mensaje button[name=cerrar]").click(function () {
                                    $("#aviso").toggle();
                                    $("#mensaje").toggle();
                                });
                                $("#mensaje button[name=aceptar]").click(function () {
                                    borrarDocumento(valorid);
                                    $("#aviso").toggle();
                                    $("#mensaje").toggle();
                                    listadoDocumentos(vivienda, propietario, inquilino, gasto, rma, chat, div);

                                });
                            }
                        }

                    ]
                });

                $("#expExcel").click(function () {
                    listaDoc.download("xlsx", "lista.xlsx", { sheetName: "table" });
                });

                $("#expPDF").click(function () {
                    listaDoc.download("pdf", "data.pdf", {
                        orientation: "portrait",
                        title: "Listado Documentos"
                    })
                });

            }
    });

    return salida;
}


///// Función para enviar los id a la BD Realizado por ALR

function modDoc(idDoc, item_id, tipo) {
    //enviamos datos a Servidor

    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            modDoc: "ok",
            idDoc: idDoc,
            item_id: item_id,
            tipo: tipo

        },
        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            salida = (respuesta);
            console.log(salida);
        }
        ,
        complete:
            function () {
                

            }})
};


/// ALARMAS

function alarmaAdministrador() {
    var hoy = new Date;
    hoy = Date.now();
    var antesHoy = new Date(hoy - (15 * 24 * 60 * 60 * 1000));
    //DATOS
    antesHoy = antesHoy.getFullYear() + "-" + (parseInt(antesHoy.getMonth()) + 1) + "-" + antesHoy.getDate();
    alarmaInquilino = selectMYSQL("COUNT(id)", "contratoPropietario", "ffin > " + antesHoy, 0);
    alarmaFactura = selectMYSQL("COUNT(id)", "facturaProp", "pagada = 0");
    alarmaContabilidad = selectMYSQL("COUNT(id)", "contabilidad", "importe != cantidadPagada");
    alarmaRma = selectMYSQL("COUNT(id)", "mantenimiento", "estado = 0");
    //ACTUALIZA


}

function fechaISO(date) {
    var year = date.getFullYear();

    var month = (1 + date.getMonth()).toString();
    month = month.length > 1 ? month : '0' + month;

    var day = date.getDate().toString();
    day = day.length > 1 ? day : '0' + day;

    return year + '-' + month + '-' + day;
}

//ACCION INICIO
$(document).ready(function () {
    // PREPARAR DISPLAY
    $("#mensaje").hide();
    $("#aviso").hide();
    //Contenido rápido
    $("#contenidoEmergente").hide();
    $("#contenidoEmergenteCerrar").click(function () {
        eliminaspam();
    });
    $("#credenciales").hide();
    $("form").submit(function () {
        event.preventDefault();
    });
    //Ocultar menus
    $(".menu-flotante").hide();

    //PREPARAR DISPLAY POR ROL
    cargarmenu();


    //disparadores
    $("#acceder").click(function () {
        var mensaje = "<p>email</p><p><input type='email'></p><p>pass</p><p><input type='password'></p>";
        var link = "/login.html";
        avisoLink(mensaje, link);
    });


});


