function ListaMantenimiento() {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            ListaMantenimiento: "ok",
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

function ListaValorar() {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            ListaValorar: "ok",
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


function listaVivienda(div,viv) {
    var salida = "";
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            ListaVivienda: "ok",
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = JSON.parse(respuesta);
            console.log(resString);
        },
        complete: function () {
            $.each(resString,function(key,value){
                salida = "";
                salida ="<option value='"+value['id']+"' ";
                if(viv == value['id']){
                    salida +="selected ";
                }
                salida +=">"+value['ref']+" - "+value['direccion']+"</option>";
                //console.log(salida);
                $(div).append(salida);
            })
            $(div).select2();
        }
    });

    return salida;

}

//  Filtros de Fecha Tabulator

var minMaxFilterEditor = function (cell, onRendered, success, cancel, editorParams) {

    var end;
    var hoy = new Date();
    var fecha = hoy.getFullYear() + '-' + (hoy.getMonth() + 1) + '-' + hoy.getDate();
    var container = document.createElement("span");

    //create and style inputs
    var start = document.createElement("input");
    start.setAttribute("type", "date");
    start.setAttribute("placeholder", "Min");
    start.setAttribute("min", "1990-01-01");
    start.setAttribute("max", fecha);
    start.style.padding = "4px";
    start.style.width = "50%";
    start.style.boxSizing = "border-box";

    start.value = cell.getValue();

    function buildValues() {
        success({
            start: start.value,
            end: end.value,
        });
    }

    function keypress(e) {
        if (e.keyCode == 13) {
            buildValues();
        }

        if (e.keyCode == 27) {
            cancel();
        }
    }

    end = start.cloneNode();
    end.setAttribute("placeholder", "Max");

    start.addEventListener("change", buildValues);
    start.addEventListener("blur", buildValues);
    start.addEventListener("keydown", keypress);

    end.addEventListener("change", buildValues);
    end.addEventListener("blur", buildValues);
    end.addEventListener("keydown", keypress);


    container.appendChild(start);
    container.appendChild(end);

    return container;
}

//custom max min filter function
function minMaxFilterFunction(headerValue, rowValue, rowData, filterParams) {
    //headerValue - the value of the header filter element
    //rowValue - the value of the column in this row
    //rowData - the data for the row being filtered
    //filterParams - params object passed to the headerFilterFuncParams property

    if (rowValue) {
        if (headerValue.start != "") {
            if (headerValue.end != "") {
                return rowValue >= headerValue.start && rowValue <= headerValue.end;
            } else {
                return rowValue >= headerValue.start;
            }
        } else {
            if (headerValue.end != "") {
                return rowValue <= headerValue.end;
            }
        }
    }

    return true; //must return a boolean, true if it passes the filter.
}

function Logado() {
    var salida = "";
    $.ajax({
        url: "../servidor/servidor.php",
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
            resString = respuesta;
            console.log(respuesta);
        },
        complete: function () {
           if (existe(resString)){
            salida =  true;
           }else{
            salida =  false;
           }
        }
    });

    return salida;

}

//ACCIONES COMUNES

function deslogar() {
    $.ajax({
        url: "../servidor/servidor.php",
        method: "POST",
        data: {
            deslogue: "ok",
        },
        method: "POST",
                beforeSend: function () {
                    $("#espera").show();
                },
        error: function () {
            modalShow("No se puede conectar al Servidor");
        },
        success: function (respuesta) {
            resString = respuesta;
        },
        complete: function () {
            modalHide();
            if (resString == "ok") {
                modalShow("Hasta pronto!");
                window.location.href = 'index.html';
            }
        }
    });
}

function nuevoParte(){
    //CARGAMOS FORMULARIO EN BLANCO
    $("#main").load("formularioAdmin.html", function () {
        //CARGAMOS VIVIENDA
        listaVivienda("#vivSelect", "");
        $("#fecha").val(hoy.substring(0, 10));
        $("#formaMto").load("inc/mantenimiento.html");
        $("#valoracion").hide();
      });
}

function galeria(contenedor,id){

    if(existe(id)){
            $.ajax({
                url: "../servidor/servidor.php",
                method: "POST",
                async: false,
                data: {
                    listaPictures: "ok",
                    mtoId: id
                },
                method: "POST",

                error: function () {
                    alert("No se puede conectar al Servidor");
                },

                success: function (respuesta) {
                    console.log("FOTOS: "+respuesta);
                    link = JSON.parse(respuesta);
                    
                },
                complete: function () {
                    $.each(link,function(key,value){
                        $(contenedor).append("<div class='card p-1 m-1 text-center'><a href='https://appmorrina.voluta.es/files/"+value['link']+"' target='_blank'><img height='220px' alt='foto' src='https://appmorrina.voluta.es/files/"+value['link']+"'></a></div");
                     })
                }
            });   
    }
    
}

function cargarLineas(mtoId) {
    console.log("cargaLineas");
    var salida = new Array;
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            cargarLineas: "ok",
            mtoId: mtoId
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = respuesta;
            salida = JSON.parse(respuesta);
            console.log(respuesta);
        },
        complete: function () {
            
        }
    });

    return salida;

}

function cargarHoras(mtoId) {
    console.log("cargarHoras");
    var salida = new Array;
    $.ajax({
        url: "servidor/servidor.php",
        method: "POST",
        async: false,
        data: {
            cargarHoras: "ok",
            mtoId: mtoId
        },
        method: "POST",

        error: function () {
            alert("No se puede conectar al Servidor");
        },

        success: function (respuesta) {
            resString = respuesta;
            salida = JSON.parse(respuesta);
            console.log(respuesta);
        },
        complete: function () {
            
        }
    });

    return salida;

}