var respuestaArray = new Array();

/*
    CARGAR EN EL SELECT DE CREAR UNA FACTURA LAS VIVIENDAS
*/
function cargarViviendas(){
    if(vivienda_id == "")
    $.ajax({
        url: 'inc/vivienda/contabilidad/php/rolAdministrador/cargarViviendas.php',
        data: {preguntaServidorAjax: "ok"},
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
            var modelList = document.getElementById("viviendas");

            for (var i in options) { 
                var opt = document.createElement("option");
                opt.value = options[i].id;
                opt.textContent = options[i].id + " , Dirección --> " + options[i].direccion + ", Propietario: " + options[i].idPropietario;
                modelList.options.add(opt);
            }
        }
    })
    else{
        var options = registroID("vivienda",vivienda_id);
        var modelList = document.getElementById("viviendas");
                var opt = document.createElement("option");
                opt.value = options.id;
                opt.textContent = options.id + " , Dirección --> " + options.direccion + ", Propietario: " + options.propietario_id;
                modelList.options.add(opt);    
        
    }
}

cargarViviendas();