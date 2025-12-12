/* 
 * @author: Benito Barrios
 * Voluta Estudio
 */


function listadoContratoInquilino(div, vivienda_id, propietario_id) {
    var listadoContrInq = new Array();
    $.ajax({
        url: "servidor/servidor.php",
        async: false,
        method: "POST",
        data: {
            listadoContratoInquilino: "ok",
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
            listadoContrInq = JSON.parse(respuesta);
            console.log(listadoContrInq);
        },
        complete: function () {
            eliminaspam();
        }
    });

    var tablaContratoInquilino = new Tabulator(div, {
        data: listadoContrInq, //load row data from array
        layout: "fitColumns", //fit columns to width of table

        initialSort: [//set the initial sort order of the data
            {column: "vigente", dir: "desc"}
        ],
        //Los contratos que no estén vigentes se marcan de fondo rojo
        rowFormatter: function (row) {
            var data = row.getData();
            if (data.vigente == 0) {
                row.getElement().style.backgroundColor = "#F8B5A7";
            }
        },
        columns: [//define the table columns
            {title: "Vivienda", hozAlign: "left", width: 250, field: "vivienda_id",
                formatter: function (cell, formatterParams) { //celda calculada
                    var vivienda_id = cell.getRow().getData().vivienda_id;
                    var direccion = consultaID("vivienda", vivienda_id, "direccion");
                    return direccion;
                }
            },
            {title: "Propietario",field: "propietario_id",
                formatter: function (cell, formatterParams) { //celda calculada
                    var propietario_id = cell.getValue();
                    var propietario = consultaID("tercero", propietario_id, "nombre");
                    propietario += " ";
                    propietario += consultaID("tercero", propietario_id, "apellido1");
                    propietario += " ";
                    propietario += consultaID("tercero", propietario_id, "apellido2");
                    return propietario;
                }
            },
            {title: "Inquilino", field: "inquilino_id",
                formatter: function (cell, formatterParams) { //celda calculada
                    var inquilino_id = cell.getValue();
                    var inquilino = consultaID("tercero", inquilino_id, "nombre");
                    inquilino += " ";
                    inquilino += consultaID("tercero", inquilino_id, "apellido1");
                    inquilino += " ";
                    inquilino += consultaID("tercero", inquilino_id, "apellido2");
                    return inquilino;
                }
            },
            {title: "Vigencia", field: "vigente", width: 100,
                formatter: function (cell, formatterParams) {
                    var valor = cell.getValue() //asi se obtiene datos de un row/celda
                    if (valor == 0) {
                        return "No";
                    } else {
                        return "Si";
                    }
                },
                cellClick: function (e, cell) {
                    var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    nuevoContrato = 0;
                    contratoId = valorid;
                    console.log(contratoId);
                    emergenteForm("inc/vivienda/contrato/contrato-principal.html");
                }},
            {title: "fecha Inicio", field: "finicio", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var finicio = cell.getValue(); //asi se obtiene datos de un row/celda
                    return fechaEUR(finicio);
                }
            },
            {title: "fecha fin", field: "ffin", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var fecha = cell.getValue(); //asi se obtiene datos de un row/celda
                    return fechaEUR(fecha);
                }
            },
            {title: "Importe", field: "importe", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var valor = cell.getValue(); //asi se obtiene datos de un row/celda
                    return EURO(valor);
                }
            },
            {title: "Word", hozAlign: "center", width: 50, formatter: function () {
                    return "<img src='img/wordMini.png' width=20 alt='Word'>";
                },
                cellClick: function (e, cell) {
                    var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    nuevoContratoInquilino = 0;
                    contratoId = valorid;
                    window.open("files/contratoInquilino/contratoInquilino-" + contratoId + ".docx");
                }
            },
           
            {title: "Editar", hozAlign: "center", width: 50, formatter: function () {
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
        tablaContratoInquilino.download("xlsx", "lista.xlsx", {sheetName: "Contratos"});
    });

    $("#expPDFListadoContratos").click(function () {
        tablaContratoInquilino.download("pdf", "data.pdf", {
            orientation: "portrait",
            title: "Listado Contratos de " + consultaID("vivienda", vivienda_id, "direccion")})
    });

}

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
            {column: "fecha", dir: "asc"},
        ],
        columns: [//define the table columns
            {title: "Ref", field: "id", hozAlign: "left", width: 150},
            {title: "Fecha", field: "fecha", hozAlign: "left", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var fecha = cell.getValue() //asi se obtiene datos de un row/celda
                    return fechaEUR(fecha);
                }},
            {title: "Descripción", field: "descripcion",
                formatter: function (cell, formatterParams) {
                    var valor = cell.getValue(); //asi se obtiene datos de un row/celda
                    if (valor.length > 80) {
                        return valor.substr(0, 80) + "...";
                    } else {
                        return valor;
                    }
                }
            },
            {title: "Importe", field: "importe", hozAlign: "right", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var valor = cell.getValue() //asi se obtiene datos de un row/celda
                    return EURO(valor);
                }
            },
            {title: "PDF", hozAlign: "center", width: 50, formatter: function () {
                    return "<img src='img/pdf.png' width=20 alt='pdf'>";
                },
                cellClick: function (e, cell) {
                    var valor = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    var salida = "";
                    // Llamada al Servidor
                    $.ajax({
                        url: "servidor/servidor.php",
                        method: "POST",
                        data: {
                            pdfFacturaInq: "ok",
                            factura_id: valor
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
            {title: "Editar", hozAlign: "center", width: 50, formatter: function () {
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
        tablaFactura.download("xlsx", "lista.xlsx", {sheetName: "Facturas"});
    });

    $("#expPDFListadoFacturas").click(function () {
        tablaFactura.download("pdf", "data.pdf", {
            orientation: "portrait",
            title: "Listado Facturas de " + consultaID("vivienda", vivienda_id, "direccion")})
    });


}



