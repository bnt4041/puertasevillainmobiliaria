var respuestaArray = new Array();
var respuestaContabilidad = new Array();

/*
  FUNCIÓN QUE CARGA LAS FACTURAS DEL INQUILINO LOGUEADO
*/
function cargarTablaInquilino(){
  $.ajax({
    url: '../../php/rolInquilino/index.php',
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

    }
  })
}

cargarTablaInquilino();

var table = new Tabulator("#tablaFacturasInquilinos", {
    data: respuestaArray,
    layout:"fitColumns",      
    responsiveLayout:"hide",  
    tooltips:true,           
    addRowPos:"top",          
    history:true,
    paginationSize:7,        
    movableColumns:true,      
    resizableRows:true,       
    initialSort:[             
        {column:"fecha", dir:"desc"},
    ],
    pagination:"local",
    columns:[  
      {title:"Fecha", field:"fecha", hozAlign: "left", editor: false, headerFilter: "input"},
      {title:"Emisor", field: "emisor", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Descripción", field: "descripcion", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Importe", field: "importe", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"IVA", field: "iva", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Pagada", field: "pagada", hozAlign:"left", editor: false, headerFilter: "input"},
    ],
});

/*
  FUNCIÓN QUE CARGAR LAS FACTURAS DE CONTABILIDAD DEL INQUILINO LOGUEADO
*/
function cargarTablaContabilidad(){
  $.ajax({
    url: '../../php/rolInquilino/index.php',
    data: {preguntaContabilidad: "ok"},
    method: "POST",
    async: false,
    error: function () {
      alert("No se encuentra el servidor");
    },
    success: function (respuesta) {
      respuestaContabilidad = JSON.parse(respuesta);
      console.log(respuestaContabilidad);
    },
      complete: function () {      
            
      }
  })
}

cargarTablaContabilidad();

var tableContabilidad = new Tabulator("#tablaContabilidadInquilinos", {
    data: respuestaContabilidad,
    layout:"fitColumns",      
    responsiveLayout:"hide", 
    tooltips:true,            
    addRowPos:"top",          
    history:true,
    paginationSize:7,        
    movableColumns:true,      
    resizableRows:true,       
    initialSort:[             
        {column:"fecha", dir:"desc"},
    ],
    pagination:"local",
    columns:[  
      {title:"Fecha", field:"fecha", hozAlign: "left", editor: false, headerFilter: "input"},
      {title:"Nombre", field: "nombre", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Descripción", field: "descripcion", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Categoría", field: "categoria", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Importe", field: "importe", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Cantidad pagada", field: "cantidadPagada", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Forma", field: "forma", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Observación", field: "observacion", hozAlign:"left", editor: false, headerFilter: "input"},
      {title:"Pagada", field: "estado", hozAlign:"left", editor: false, headerFilter: "input"},
    ],
});