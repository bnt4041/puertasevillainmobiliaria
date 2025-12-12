var respuestaArray = new Array();
var respuestaBorrar = new Array();

/*
    CARGAR LAS INCIDENCIAS EN UN SELECT DESPLEGABLE PARA EL ROL DE ADMINISTRADOR Y PODER 
    AÑADIR OBSERVACIONES
*/
function cargarIncidencias(){
    $.ajax({
        url: 'servidor/vivienda/mantenimiento/php/cargarIncidencias/index.php',
        data: {preguntaServidorAjax: "ok", vivienda: vivienda_id},
        method: "POST",
        async: false,
        error: function () {
                alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaArray = JSON.parse(respuesta);
            console.log(respuestaArray);
        },
        complete: function () {      	
            var options = respuestaArray; 
            var modelList = document.getElementById("incidencias");

            for (var i in options) { 
                var opt = document.createElement("option");
                /*
                    SERÁ EL VALOR QUE SE PASE CUANDO COJAMOS LA VARIABLE PARA
                    CREAR LA OBSERVACIÓN
                */
                opt.value = options[i].id;
                /*
                    PARTE QUE SE MUESTRA EN EL SELECT
                */
                opt.textContent = options[i].fecha + " --> " + options[i].concepto + ", Vivienda: " + options[i].idVivienda;
                modelList.options.add(opt);
            }
        }
    })
}

cargarIncidencias();

/*
    FUNCIÓN PARA CARGAR EN UN SELECT DESPLEGABLE LAS INCIDENCIAS EN EL ROL DE ADMINISTRADOR
    Y PODER BORRARLAS
*/
function cargarIncidenciasBorrar(){
    $.ajax({
        url: 'servidor/vivienda/mantenimiento/php/cargarIncidencias/index.php',
        data: {preguntaBorrar: "ok"},
        method: "POST",
        async: false,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaBorrar = JSON.parse(respuesta);
            console.log(respuestaBorrar);
        },
        complete: function () {      	
            var options = respuestaBorrar; 
            var modelList = document.getElementById("incidenciasB");

            for (var i in options) { 
                var opt = document.createElement("option");
                opt.value = options[i].id;
                opt.textContent = options[i].fecha + " --> " + options[i].concepto + ", Vivienda: " + options[i].idVivienda;
                modelList.options.add(opt);
            }
        }
    })
}

cargarIncidenciasBorrar();