/*
    ROL INQUILINO
*/
var respuestaArray = new Array();

/*
    FUNCIÓN QUE CARGA LA TABLA DE INCIDENCIAS DEL INQUILINO QUE SE LOGUEA
*/
function cargarTablaAdmin(dato_envio){
    $.ajax({
        url: 'servidor/vivienda/mantenimiento/php/mostrarMantenimiento/indexInquilino.php',
        data: {preguntaServidorAjax: "ok",
                dato: dato_envio},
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

        }
    })
}

cargarTablaAdmin();

/*
    VARIABLE DONDE DEFINIMOS LA TABLA QUE SE VA A MOSTRAR
*/
var table = new Tabulator("#tablaMantenimientoInq", {
    data: respuestaArray,
    layout: "fitColumns",      
    responsiveLayout: "hide", 
    tooltips: true,            
    addRowPos: "top",          
    history: true,
    paginationSize: 7,         
    movableColumns: true,     
    resizableRows: true,       
    initialSort: [             
        {column:"fecha", dir:"desc"},
    ],
    pagination: "local",
    columns:[  
      {title:"Fecha", field:"fecha", hozAlign: "left", editor: false, headerFilter: "input"},
      {title:"Concepto", field: "concepto", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Descripción", field: "descripcion", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Observaciones", field: "observaciones", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Estado", field: "estado", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Inquilino", field: "idInquilino", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Vivienda", field: "idVivienda", hozAlign:"left", editor: false, headerFilter: "input"},
    ],
});


/*
  ROL INQUILINO
*/
var respuestaIncidencias = new Array();

/*
    FUNCIÓN PARA CARGAR LAS INCIDENCIAS DEL INQUILINO QUE SE LOGUEA EN UN SELECT DESPLEGABLE
    (ACCIÓN DE BORRADO)
*/
function cargarIncidencias(){
    $.ajax({
        url: 'servidor/vivienda/mantenimiento/php/cargarIncidencias/cargarIncidenciasInquilino.php',
        data: {preguntaIncidencia: "ok"},
        method: "POST",
        async: false,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaIncidencias = JSON.parse(respuesta);
            console.log(respuestaIncidencias);
        },
        complete: function () {      	
            var options = respuestaIncidencias; 
            
            var modelList = document.getElementById("incidencias");

            for (var i in options) { 
                var opt = document.createElement("option");
                opt.value = options[i].id;
                opt.textContent = options[i].fecha + " --> " + options[i].concepto + ", Vivienda: " + options[i].idVivienda;
                modelList.options.add(opt);
            }
        }
    })
}

cargarIncidencias();