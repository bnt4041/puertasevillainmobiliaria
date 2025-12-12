var respuestaArray = new Array();

/*
    FUNCIÓN QUE CARGAR EN UN SELECT DESPLEGABLE LAS VIVIENDAS ACTIVAS PARA PODER
    ADJUDICARLES UNA INCIDENCIA (ROL ADMINISTRADOR)
*/
function cargarViviendas(){
    if (vivienda_id !=""){
        var modelList = document.getElementById("viviendas");
        var opt = document.createElement("option");
        opt.value = vivienda_id;
        opt.textContent = vivienda_id + " - " + datosVivienda[0].direccion;
        modelList.options.add(opt);
    }else{
      $.ajax({
        url: 'servidor/vivienda/mantenimiento/php/cargarViviendas/index.php',
        data: {preguntaServidorAjax: "ok"},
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
            var modelList = document.getElementById("viviendas");

            for (var i in options) { 
                var opt = document.createElement("option");
                opt.value = options[i].id;
                opt.textContent = options[i].ref + " - " + options[i].direccion;
                modelList.options.add(opt);
            }
        }
    });  
    }
    
}

cargarViviendas();