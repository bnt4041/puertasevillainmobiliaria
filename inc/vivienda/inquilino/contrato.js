/* 
 * @author: Benito Barrios
 * Voluta Estudio
 */

var tablaFirmantes; 
var firmantesArray = new Array;

function descargarDocumento(link,contratoId) {
    // URL del archivo DOC en tu servidor
    var url = link;
  
    // Crear un elemento a (hipervínculo) para descargar el archivo
    var a = document.createElement('a');
    a.href = url;
    a.download = 'contratoInquilino-' + contratoId + '.docx'; // Nombre del archivo a descargar
  
    // Agregar el elemento a al cuerpo del documento
    document.body.appendChild(a);
  
    // Simular un clic en el enlace para iniciar la descarga
    a.click();
  
    // Eliminar el elemento a después de la descarga
    document.body.removeChild(a);
  }

function listadoContratoInquilino(div, vivienda_id, propietario_id) {
      console.log("SELECT contratoUsuario.*, concat(nombre,' ', apellido1,' ',apellido2) as 'propietario', (SELECT concat(nombre,' ', apellido1,' ',apellido2) FROM tercero where tercero.id = contratoUsuario.inquilino_id) AS 'inquilino', vivienda.direccion FROM contratoUsuario LEFT JOIN tercero ON contratoUsuario.propietario_id = tercero. id LEFT JOIN vivienda ON contratoUsuario.vivienda_id = vivienda.id WHERE contratoUsuario.vivienda_id =" + vivienda_id);
    var listadoContrInq = queryMYSQL("SELECT contratoUsuario.*, concat(nombre,' ', apellido1,' ',apellido2) as 'propietario', (SELECT concat(nombre,' ', apellido1,' ',apellido2) FROM tercero where tercero.id = contratoUsuario.inquilino_id) AS 'inquilino', vivienda.direccion FROM contratoUsuario LEFT JOIN tercero ON contratoUsuario.propietario_id = tercero. id LEFT JOIN vivienda ON contratoUsuario.vivienda_id = vivienda.id WHERE contratoUsuario.vivienda_id =" + vivienda_id, 1);

    var tablaContratoInquilino = new Tabulator(div, {
        data: listadoContrInq, //load row data from array
        layout: "fitColumns", //fit columns to width of table

        initialSort: [//set the initial sort order of the data
            { column: "vigente", dir: "desc" }
        ],
        //Los contratos que no estén vigentes se marcan de fondo rojo
        rowFormatter: function (row) {
            var data = row.getData();
            if (data.vigente == 0) {
                row.getElement().style.backgroundColor = "#F8B5A7";
            }
        },
        columns: [//define the table columns
            {
                title: "contrato", field: "id", hozAlign: "left", width: 50
            },
            {
                title: "Vivienda", field: "direccion", hozAlign: "left", width: 250
            },
            {
                title: "Propietario", field: "propietario", hozAlign: "left"
            },
            {
                title: "Inquilino", field: "inquilino", hozAlign: "left"
            },
            {
                title: "Vigencia", field: "vigente", width: 100,
                formatter: function (cell, formatterParams) {
                    var valor = cell.getValue() //asi se obtiene datos de un row/celda
                    if (valor == 0) {
                        return "No";
                    } else {
                        return "Si";
                    }
                }
            },
            {
                title: "fecha Inicio", field: "finicio", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var finicio = cell.getValue(); //asi se obtiene datos de un row/celda
                    return fechaEUR(finicio);
                }
            },
            {
                title: "fecha fin", field: "ffin", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var fecha = cell.getValue(); //asi se obtiene datos de un row/celda
                    return fechaEUR(fecha);
                }
            },
            {
                title: "Importe", field: "importe", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var valor = cell.getValue(); //asi se obtiene datos de un row/celda
                    return EURO(valor);
                }
            },
            {
                title: "Word", hozAlign: "center", width: 50, formatter: function () {
                    return "<img src='img/word.png' width=20 alt='Word'>";
                },
                cellClick: function (e, cell) {
                    var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    nuevoContratoInquilino = 0;
                    contratoId = valorid;
                    
                    link = "files/contratoInquilino/contratoInquilino-" + contratoId + ".docx";
                    descargarDocumento(link,contratoId);
                }
            },
            {
                title: "Editar", hozAlign: "center", width: 50, formatter: function () {
                    return "<img src='img/documento.png' width=20 alt='editar'>";
                },
                cellClick: function (e, cell) {
                    var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    nuevoContratoInquilino = 0;
                    contratoId = valorid;
                    modificarContratoInquilino = 1;
                    emergenteForm("inc/vivienda/inquilino/contrato-principal.html");
                }
            }
        ],
    });


    $("#expExcelListadoContratos").click(function () {
        tablaContratoInquilino.download("xlsx", "lista.xlsx", { sheetName: "Contratos" });
    });

    $("#expPDFListadoContratos").click(function () {
        tablaContratoInquilino.download("pdf", "data.pdf", {
            orientation: "portrait",
            title: "Listado Contratos de " + consultaID("vivienda", vivienda_id, "direccion")
        })
    });

}

// LISTADO DE FIRMANTES
// '#tablaFirmas'
function listadoFirmas(div, vivienda_id){
    console.log("ESTA ES LA CONSULTA:"+getListadoFirmas(div, vivienda_id));
    listadoTabFirmantes = new Tabulator('#tablaFirmas', {
        data: getListadoFirmas(div, vivienda_id),
        layout: "fitColumns", //fit columns to width of table
        editor: false,
        dataLoaderLoading: "Un momento!",
        formatter: function (cell, formatterParams, onRendered) {
        return "<i class='fas fa-trash text-danger'></i>";
        //return "Borrar"
        },
    
        columns: [//define the table columns
            {
                title: "Nombre", field: "nombre", hozAlign: "left", width: 230,
                editorParams: {
                    step: 0.01
                },
                
            },
            {
                title: "Email", field: "email", width: 170,
                editorParams: {
                    step: 0.01
                },
                
            },
            {
                title: "telefono", field: "telefono", width: 100,
                editorParams: {
                    step: 0.01
                },
                
            },
            {
                title: "nif", field: "nif", width: 100,
                editorParams: {
                    step: 0.01
                },
                
            },
            {
                title: "cargo", field: "cargo", width: 110,
                editorParams: {
                    step: 0.01
                },
                
            },
            {
                title: "Eliminar", hozAlign: "center", width: 60, formatter: function () {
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
                        cell.getRow().delete();
                        eliminaspam();

                    });
                }
            }

        ]
    });
}

function getListadoFirmas(div, vivienda_id) {  //Antiguo "listadoFirmas"
    //Definicion tabla
    return queryMYSQL("SELECT CONCAT(tercero.nombre, ' ', tercero.apellido1, ' ', tercero.apellido2) AS nombre, tercero.email, tercero.telefono,tercero.nif, 'inquilino' AS cargo FROM contratoUsuario LEFT JOIN tercero ON tercero.id = contratoUsuario.inquilino_id  WHERE  contratoUsuario.vigente = 1 AND contratoUsuario.vivienda_id ="+vivienda_id+" UNION ALL SELECT CONCAT(tercero.nombre, ' ', tercero.apellido1, ' ', tercero.apellido2) AS Nombre,  tercero.email, tercero.telefono,tercero.nif, 'inquilino 2' AS cargo  FROM contratoUsuario LEFT JOIN tercero ON tercero.id = contratoUsuario.inquilino2 WHERE contratoUsuario.vigente = 1 AND contratoUsuario.vivienda_id = "+vivienda_id+" UNION ALL SELECT CONCAT(tercero.nombre, ' ', tercero.apellido1, ' ', tercero.apellido2) AS Nombre, tercero.email,  tercero.telefono,tercero.nif,  'propietario' AS cargo  FROM contratoUsuario  LEFT JOIN  tercero ON tercero.id = contratoUsuario.propietario_id WHERE contratoUsuario.vigente = 1 AND contratoUsuario.vivienda_id = "+vivienda_id+" UNION ALL SELECT contratoUsuario.avalista AS Nombre, '' AS email, '' AS telefono,'' AS nif, 'avalista' AS cargo FROM contratoUsuario WHERE contratoUsuario.vigente = 1 AND contratoUsuario.vivienda_id = "+vivienda_id+";", 1);
    //    var firmas = queryMYSQL("SELECT contratoUsuario.propietario_id,contratoUsuario.vivienda_id,contratoUsuario.avalista,contratoUsuario.representante, concat(nombre,' ', apellido1,' ',apellido2) as 'propietario', (SELECT concat(nombre,' ', apellido1,' ',apellido2) FROM tercero where tercero.id = contratoUsuario.inquilino_id) AS 'inquilino', vivienda.direccion FROM contratoUsuario LEFT JOIN tercero ON contratoUsuario.propietario_id = tercero. id LEFT JOIN vivienda ON contratoUsuario.vivienda_id = vivienda.id WHERE contratoUsuario.vivienda_id ="+ vivienda_id +" AND contratoUsuario.vigente = 1",1);
    // firmas = queryMYSQL("SELECT contratoUsuario.*, concat(tercero.nombre,' ', tercero.apellido1,' ',tercero.apellido2) as 'propietario', (SELECT concat(tercero.nombre,' ', tercero.apellido1,' ',tercero.apellido2) FROM tercero where tercero.id = contratoUsuario.inquilino_id) AS 'inquilino', vivienda.direccion FROM contratoUsuario LEFT JOIN tercero ON contratoUsuario.propietario_id = tercero. id  LEFT JOIN vivienda ON contratoUsuario.vivienda_id = vivienda.id WHERE contratoUsuario.vivienda_id ="+vivienda_id, 1);
    //firmas['firmantePropietario'] = queryMYSQL("SELECT (SELECT concat(tercero.nombre,' ',tercero.apellido1) FROM tercero WHERE tercero.id = contratoUsuario.propietario_id) AS Nombre FROM contratoUsuario WHERE contratoUsuario.vivienda_id ="+ vivienda_id+" AND vigente=1", 1);
};

function updateListadoFirmas(div, vivienda_id){
    listadoTabFirmantes.setData(getListadoFirmas(div, vivienda_id));
}

$("#nuevaFila").click(function () {
     //Comentado temporalmente porque se envia documento aleatorio.
    if(listadoTabFirmantes.getDataCount() >= 6){
        aviso("No se pueden añadir mas de 6 firmantes");
    }else{
        emergenteForm("inc/vivienda/inquilino/añadirfila-firmafy.html");
    }
});

function listadoFacturaPropietario(div, vivienda_id, propietario_id) {
    var listadoFactProp = new Array();
    $.ajax({
        url: "servidor/servidor.php",
        async: false,
        method: "POST",
        data: {
            listadoFacturaInq: "ok",
            vivienda_id: vivienda_id,
            propietario_id: propietario_id,
        },
        method: "POST",
        beforesend: function () {
            esperaAlert();
        },
        error: function () {
            alert("No se puede conectar al Servidor");
        },
        success: function (respuesta) {
            listadoFactProp = JSON.parse(respuesta);
            //console.log(listadoFactProp);
        },
        complete: function () {
            eliminaspam();
        }
    });

    var tablaFactura = new Tabulator(div, {
        data: listadoFactProp, //load row data from array
        layout: "fitColumns", //fit columns to width of table

        initialSort: [//set the initial sort order of the data
            { column: "fecha", dir: "asc" },
        ],
        columns: [//define the table columns
            { title: "Ref", field: "id", hozAlign: "left", width: 150 },
            {
                title: "Fecha", field: "fecha", hozAlign: "left", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var fecha = cell.getValue() //asi se obtiene datos de un row/celda
                    return fechaEUR(fecha);
                }
            },
            {
                title: "Descripción", field: "descripcion",
                formatter: function (cell, formatterParams) {
                    var valor = cell.getValue(); //asi se obtiene datos de un row/celda
                    if (valor.length > 80) {
                        return valor.substr(0, 80) + "...";
                    } else {
                        return valor;
                    }
                }
            },
            {
                title: "Importe", field: "importe", hozAlign: "right", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var valor = cell.getValue() //asi se obtiene datos de un row/celda
                    return EURO(valor);
                }
            },
            {
                title: "PDF", hozAlign: "center", width: 50, formatter: function () {
                    return "<img src='img/pdf.png' width=20 alt='pdf'>";
                },
                cellClick: function (e, cell) {
                    var valor = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    var salida = "";
                    // Llamada al Servidor
                    
                    $.ajax({
                        url: "./servidor/servidor.php",
                        async: false,
                        method: "POST",
                        data: {
                            pdfFacturaInq: "ok",
                            factura_id: valor,
                            total:" "
                        },
                        method: "POST",

                        beforesend: function () {
                            esperaAlert();
                        },
                        error: function () {
                            alert("No se puede conectar al Servidor");
                        },
                        success: function (respuesta) {
                            console.log(respuesta);
                            salida = respuesta;
                        },
                        complete: function () {
                            eliminaspam();
                            window.open("files/reciboInquilino/" + salida, "ventana1", "width=500,height=700,scrollbars=NO")
                        }
                    });
                }
            },
            {
                title: "Editar", hozAlign: "center", width: 50, formatter: function () {
                    return "<img src='img/documento.png' width=20 alt='editar'>";
                },
                cellClick: function (e, cell) {
                    var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    nuevaFactura = 0;
                    facturaId = valorid;
                    modificarFactura = 1;
                    console.log(valorid);
                    esperaAlert();
                    emergenteForm("inc/vivienda/inquilino/factura-principal.html");
                }
            }
        ],
    });

    $("#expExcelListadoFacturas").click(function () {
        tablaFactura.download("xlsx", "lista.xlsx", { sheetName: "Facturas" });
    });

    $("#expPDFListadoFacturas").click(function () {
        tablaFactura.download("pdf", "data.pdf", {
            orientation: "portrait",
            title: "Listado Facturas de " + consultaID("vivienda", vivienda_id, "direccion")
        })
    });


}

function listadoFirma(div, vivienda_id) {
    // var listadoFirma = queryMYSQL("SELECT * from firma where vivienda_id =" + vivienda_id," AND fk_doc_firma = 1 AND fk_doc_certificado = 1", 1);
    var listadoFirma = queryMYSQL("SELECT *, firmaId AS firmaId from firma where vivienda_id =" + vivienda_id," AND fk_doc_firma = 1 AND fk_doc_certificado = 1", 1);

    tablaFirmantes = new Tabulator("#tablaFirmantes", {
        layout: "fitColumns",
        columns: [
            { title: "Nombre", field: "nombre" },
            { title: "Cargo", field: "cargo" },
            { 
                title: "Enlace", field: "enlace", width: 90, hozAlign: "center",
                formatter: function (cell, formatterParams) {
                    var enlace = cell.getRow().getData().enlace;
                    if (!vacio(cell.getValue())) {
                        return "<a href='" + enlace + "' target='_blank' class='text-primary'>Abrir enlace</a>";
                    } else {
                        return "<span class='text-secondary'>Sin enlace</span>";
                    }
                }  
            },
            { title: "Código", field: "firmaEmail", width: 85, hozAlign: "center" },
            { 
                title: "Estado", field: "fechaFirma", width: 50, hozAlign: "center",
                formatter: function (cell, formatterParams) {
                    if (vacio(cell.getValue())) {
                        return "<i class='fas fa-signature text-danger'></i>";
                    } else {
                        return "<i class='fas fa-signature text-success'></i>";
                    }
                }
            },
            {
                title: "Compartir", width: 50, hozAlign: "center",
                formatter: function (cell, formatterParams) {
                    return "<i class='fas fa-copy' style='margin-right: 10px;'></i><i class='fab fa-whatsapp'></i>";
                },
                cellClick: function(e, cell) {
                    var clickedIcon = $(e.target);
                    var rowData = cell.getRow().getData();
                    var enlace = cell.getRow().getData().enlace;
                    
                    if (clickedIcon.hasClass('fa-copy')) {
                        copiarAlPortapapeles(enlace);
                    } else if (clickedIcon.hasClass('fab fa-whatsapp')) {
                        compartirPorWhatsApp(enlace);
                    }
                }
            }
        ],
    });

    var tablaFirmas = new Tabulator(div, {
        data: listadoFirma, //load row data from array
        layout: "fitColumns", //fit columns to width of table


        columns: [//define the table columns
            ,
            {
                title: "fecha", field: "fecha", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var finicio = cell.getValue(); //asi se obtiene datos de un row/celda
                    return fechaEUR(finicio);
                }
            },
            
            {
                title: "Descripcion", field: 'descripcion', hozAlign: "left"
            },

            {
                title: "pdf", field: "fk_doc", width: 50, hozAlign: "center",
                formatter: function (cell, formatterParams) {
                    return "<i class='fas fa-file-pdf text-danger'></i>";
                },
                cellClick: function (e, cell) {
                    var valorid = cell.getValue(); //asi se obtiene datos de un row/celda
                    window.open("files/" + valorid + ".pdf");
                }

            },

            {
                title: "firma", field: "fk_doc", width: 50, hozAlign: "center",
                formatter: function (cell, formatterParams) {
                    var cellElement = cell.getElement();
                    var valorid = cell.getValue();
            
                    if (valorid) {            
                        // Verificar archivo FIRMADO
                        $.ajax({
                            url: 'servidor/servidor.php',
                            type: 'POST',
                            data: { verifyFirma: valorid + "_FIRMADO" },
                            success: function(response) {
                                if (response === "ok") {
                                    $(cellElement).html("<i class='fas fa-file-contract text-success'></i>");
                                } else {
                                    // Si FIRMADO no existe, verificar PARCIAL
                                    $.ajax({
                                        url: 'servidor/servidor.php',
                                        type: 'POST',
                                        data: { verifyFirma: valorid + "_PARCIAL" },
                                        success: function(response) {
                                            if (response === "ok") {
                                                $(cellElement).html("<i class='fas fa-file-contract text-warning'></i>");
                                            } else {
                                                $(cellElement).html("");
                                            }
                                        }
                                    });
                                }
                            }
                        });
                    } else {
                        $(cellElement).html("<i class='fas fa-x text-danger'></i>");
                    }
                },
                cellClick: function (e, cell) {
                    var cellElement = cell.getElement();
                    var iconElement = $(cellElement).find('.fa-file-contract');
                    if (iconElement.length > 0) {
                        var link = cell.getRow().getData();
                        var valorid = link.fk_doc;
                        var fileType = iconElement.hasClass('text-success') ? 'FIRMADO' : 'PARCIAL';
                        window.open("files/contratoInquilino/" + valorid + "_" + fileType + ".pdf");
                    }
                }
            },

            {
                title: "estado", field: "estado", width: 50, hozAlign: "center",
                formatter: function (cell, formatterParams) {
                    return "<i class='fas fa-info-circle text-info'></i>";
                },
                cellClick: function (e, cell) {
                    var firmaId = cell.getRow().getData().firmaId;
                    $.ajax({
                        url: "https://firmardoc.digital/api/index.php?estado=" + firmaId,
                        type: "POST",
                        data: { token: "XTEyUP0Is4rOO74CkGjXmFFYQXZxK1BHeWZVY2l1VEN1SGVuWEE9PQ" },
                        success: function(response) {
                            var datos = JSON.parse(response);
                            for (var i = 0; i < datos.firmantes.length; i++) {
                                datos.firmantes[i].enlace = datos.linkFirmantes[i];
                            }
                            var estado = datos.firma ? datos.firma.estado : "Desconocido";
                            $('#estadoFirma').empty();
                            var estadoTexto = "";
                            var estadoColor = "";
                            if (estado === "Enviado") {
                                estadoTexto = "Documento enviado";
                                estadoColor = "'badge badge-primary'";
                            } else if (estado === "Parcial") {
                                estadoTexto = "Firmado parcialmente";
                                estadoColor = "'badge badge-warning'";
                            } else if (estado === "Firmado") {
                                estadoTexto = "Firmado";
                                estadoColor = "'badge badge-success'";
                            } else {
                                estadoTexto = "Desconocido";
                                estadoColor = "'badge badge-secondary'";
                            }
                            $('#estadoFirma').html("<span class=" + estadoColor + "style='font-size: 14px; padding: 5px;'>" + estadoTexto + "</span>");
                            $('#firmaNumero').html("Firma número: " + datos.firma.id);
                            $('#linkFirma').html("<a href='" + datos.link + "' target='_blank' class='text-primary' style='font-size: 14px;'>" + datos.link + "</a>");
                            $('#compartirFirma').html("<i class='fas fa-copy fa-2x col-2' onclick='copiarAlPortapapeles(\"" + datos.link + "\")'></i><i class='fab fa-whatsapp fa-2x col-3' onclick='compartirPorWhatsApp(\"" + datos.link + "\");'></i>");
                            $('#estadoModal').modal('show');
                            firmantesArray = Object.values(datos.firmantes);
                            setTimeout(function(){
                                tablaFirmantes.setData(firmantesArray);
                            },200)
                        },
                        error: function(xhr, status, error) {
                            console.error("Error en la solicitud API: ", error);
                        }
                    });
                }
            }

        ],
    });
}

function copiarAlPortapapeles(enlace) {
    // Intentar usar el nuevo método (compatible con navegadores modernos)
    if (navigator.clipboard) {
        navigator.clipboard.writeText(enlace)
        .then(() => {
            alert('Enlace copiado al portapapeles');
        })
        .catch((err) => {
            console.error('No se pudo copiar al portapapeles: ', err);
        });
    }
}

function compartirPorWhatsApp(enlace) {
    var mensaje = encodeURIComponent('¡Un documento para la firma! ' + enlace);
    var whatsappURL = 'https://api.whatsapp.com/send?text=' + mensaje;
    window.open(whatsappURL, '_blank');
}