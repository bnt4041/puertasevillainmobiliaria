var respuestaArray = new Array();

/*
    FUNCIÓN PARA CARGAR LAS FACTURAS DE CONTABILIDAD EN EL MENÚ DESPLEGABLE
    DE BORRADO DE FACTURAS
*/
function cargarFactContabilidad(){
    $.ajax({
        url: 'inc/vivienda/contabilidad/php/rolAdministrador/cargarViviendas.php',
        data: {preguntaFacturas: "ok"},
        method: "POST",
        async: true,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaArray = JSON.parse(respuesta);
            console.log(respuestaArray);
        },
        complete: function () {      	
            var options = respuestaArray; 
            
            var modelList = document.getElementById("facturasContabilidad");

            for (var i in options) { 
                var opt = document.createElement("option");
                opt.value = options[i].id;
                opt.textContent = options[i].id + " , Fecha --> " + options[i].fecha 
                    + ", Nombre: " + options[i].nombre + ", Vivienda: " + options[i].idVivienda
                    + ", Propietario: " + options[i].idPropietario;
                modelList.options.add(opt);
            }
        }
    })
}

cargarFactContabilidad();

/*
    FUNCIÓN PARA CARGAR LOS DATOS DE LAS FACTURAS DE CONTABILIDAD EN EL MENÚ
    DESPLEGABLE DE AÑADIR UNA CANTIDAD PAGADA
*/
var respuestaContabilidad = new Array();

function cargarFactCantidad(){
    $.ajax({
        url: 'inc/vivienda/contabilidad/php/rolAdministrador/cargarViviendas.php',
        data: {preguntaFacturas: "ok"},
        method: "POST",
        async: true,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaContabilidad = JSON.parse(respuesta);
            console.log(respuestaContabilidad);
        },
        complete: function () {      	
            var options = respuestaContabilidad; 
            
            var modelList = document.getElementById("fact");

            for (var i in options) { 
                var opt = document.createElement("option");
                opt.value = options[i].id;
                opt.textContent = options[i].id + " , Fecha --> " + options[i].fecha 
                    + ", Nombre: " + options[i].nombre + ", Vivienda: " + options[i].idVivienda
                    + ", Propietario: " + options[i].idPropietario;
                modelList.options.add(opt);
            }
        }
    })
}

cargarFactCantidad();

/*
    FUNCIÓN PARA CARGAR LAS FACTURAS DE CONTABILIDAD QUE SE VOLCARÁN EN EL MENÚ
    DESPLEGABLE DE AÑADIR OBSERVACIONES
*/
var respuestaObservaciones = new Array();

function cargarCont(){
    $.ajax({
        url: 'inc/vivienda/contabilidad/php/rolAdministrador/cargarViviendas.php',
        data: {respuestaObser: "ok"},
        method: "POST",
        async: true,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaObservaciones = JSON.parse(respuesta);
            console.log(respuestaObservaciones);
        },
        complete: function () {      	
            var options = respuestaObservaciones; 
            var modelList = document.getElementById("facturasOb");

            for (var i in options) { 
                var opt = document.createElement("option");
                opt.value = options[i].id;
                opt.textContent = options[i].id + " , Fecha --> " + options[i].fecha 
                    + ", Nombre: " + options[i].nombre + ", Vivienda: " + options[i].idVivienda
                    + ", Propietario: " + options[i].idPropietario;
                modelList.options.add(opt);
            }
        }
    })
}

cargarCont();