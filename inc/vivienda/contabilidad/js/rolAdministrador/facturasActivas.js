var respuestaArray = new Array();

/*
    FUNCIÓN QUE CARGA EN UN MENÚ DESPLEGABLE TODAS LAS FACTURAS CON EL ESTADO EN FALSE
    PARA PODER CERRARLAS
*/
function cargarFactContabilidad(){
    $.ajax({
        url: 'inc/vivienda/contabilidad/php/rolAdministrador/cerrarContabilidad.php',
        data: {facturasAct: "ok"},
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
            
            var modelList = document.getElementById("facturasActivas");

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