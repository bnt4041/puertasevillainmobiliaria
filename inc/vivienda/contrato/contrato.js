/* 
 * @author: Benito Barrios
 * Voluta Estudio
 */


function listadoContratoPropietario(div, vivienda_id, propietario_id) {
    var listadoContrProp = new Array;
    if (vivienda_id !=""){
        listadoContrProp = queryMYSQL("SELECT contratoPropietario.id, vivienda.direccion, CONCAT(nombre,' ',apellido1,' ',apellido2) AS 'propietario', contratoPropietario.vigente, finicio, ffin, importe FROM contratoPropietario LEFT JOIN vivienda ON contratoPropietario.vivienda_id = vivienda.id LEFT JOIN tercero ON contratoPropietario.propietario_id = tercero.id WHERE vivienda.id = "+vivienda_id,1);
    }else{
        listadoContrProp = queryMYSQL("SELECT contratoPropietario.id, vivienda.direccion, CONCAT(nombre,' ',apellido1,' ',apellido2) AS 'propietario', contratoPropietario.vigente, finicio, ffin, importe FROM contratoPropietario LEFT JOIN vivienda ON contratoPropietario.vivienda_id = vivienda.id LEFT JOIN tercero ON contratoPropietario.propietario_id = tercero.id WHERE vivienda.id = "+tercero_id,1);
    }

    
    var tablaPropietario = new Tabulator(div, {
        data: listadoContrProp, //load row data from array
        layout: "fitColumns", //fit columns to width of table


        initialSort: [//set the initial sort order of the data
            {column: "vigente", dir: "desc"},
        ], //Los contratos que no estén vigentes se marcan de fondo rojo
        rowFormatter:
                function (row) {
                    var data = row.getData();
                    if (data.vigente == 0) {
                        row.getElement().style.backgroundColor = "#F8B5A7";
                    }
                },
        columns: [
            //define the table columns
            {title: "Vivienda", field: "direccion", hozAlign: "left", width: 350,
                
            },
            {title: "Propietario", field: "propietario",
                
            },
            {title: "Vigencia", field: "vigente", width: 100,
                formatter: function (cell, formatterParams) {
                    var valor = cell.getValue() //asi se obtiene datos de un row/celda
                    if (valor == 0) {
                        return "<span>No</span>";
                    } else {
                        return "<span>Si</span>";
                    }
                }},
            {title: "fecha Inicio", field: "finicio", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var finicio = cell.getValue() //asi se obtiene datos de un row/celda
                    return "<span>"+fechaEUR(finicio)+"</span>";
                }
            },
            {title: "fecha fin", field: "ffin", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var fecha = cell.getValue() //asi se obtiene datos de un row/celda
                    return "<span>"+fechaEUR(fecha)+"</span>";
                }
            },
            {title: "Importe", field: "importe", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var valor = cell.getValue() //asi se obtiene datos de un row/celda
                    return "<span>"+EURO(valor)+"</span>";
                }
            },
            {title: "Word",  field:"word", hozAlign: "center", width: 50, formatter: function () {
                    return "<img src='img/wordMini.png' width=20 alt='Word'>";
                },
                cellClick: function (e, cell) {
                    var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    nuevoContrato = 0;
                    contratoId = valorid;
                    window.open("files/contratosPropietarios/contrato-" + contratoId + ".docx");
                }
            },
            {title: "Editar",field:"editar", hozAlign: "center", width: 50, formatter: function () {
                    return "<img src='img/documento.png' width=20 alt='Word'>";
                },
                cellClick: function (e, cell) {
                    var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    nuevoContrato = 0;
                    contratoId = valorid;
                    modificarContrato = 1;
                    emergenteForm("inc/vivienda/contrato/contrato-principal.html");
                }
            }
        ],
    });

    if (tercero_id != ""){
        tablaPropietario.hideColumn("word");
        tablaPropietario.hideColumn("editar");
    }

    $("#expExcelListadoContratos").click(function () {
        tablaPropietario.download("xlsx", "lista.xlsx", {sheetName: "Contratos"});
    });

    $("#expPDFListadoContratos").click(function () {
        tablaPropietario.download("pdf", "data.pdf", {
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
            listadoFactura: "ok",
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
            {title: "Ref", field: "referencia", hozAlign: "left", width: 150},
            {title: "Fecha", field: "fecha", hozAlign: "left", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var fecha = cell.getValue() //asi se obtiene datos de un row/celda
                    return "<span>"+fechaEUR(fecha)+"</span>";
                }},
            {title: "Descripción", field: "descripcion",
                formatter: function (cell, formatterParams) {
                    var valor = cell.getValue(); //asi se obtiene datos de un row/celda
                    if (valor.length > 80) {
                        return "<span>"+valor.substr(0, 80) + "...</span>";
                    } else {
                        return "<span>"+valor+"</span>";
                    }
                }
            },
            {title: "Importe", field: "importe", hozAlign: "right", width: 150,
                formatter: function (cell, formatterParams) { //celda calculada
                    var valor = cell.getValue() //asi se obtiene datos de un row/celda
                    return "<span>"+EURO(valor)+"</span>";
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
                            pdfFactura: "ok",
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
                            window.open("files/facturaPropietario/" + salida, "ventana1", "width=500,height=700,scrollbars=NO")
                        }
                    });
                }
            },
            {title: "Editar", hozAlign: "center", width: 50, formatter: function () {
                    return "<img src='img/documento.png' width=20 alt='editar'>";
                },
                cellClick: function (e, cell) {
                    var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                    nuevoFactura = 0;
                    facturaId = valorid;
                    modificarFactura = 1;
                    esperaAlert();
                    emergenteForm("inc/vivienda/contrato/factura-principal.html");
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



