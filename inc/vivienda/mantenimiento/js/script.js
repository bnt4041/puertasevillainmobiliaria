/*
 ROL ADMINISTRADOR
 */

var respuestaMto = new Array();
var respuestaTexto = "";

esperaAlert(); // CARGA DE PAGINA

/*
 FUNCIÓN PARA CARGAR LA TABLA DE INCIDENCIAS DEL ADMINISTRADOR
 */

$("#titulo-id").html("<h5>" + consultaID("vivienda", vivienda_id, "ref") + " - " + consultaID("vivienda", vivienda_id, "direccion") + "</h5>");

function getDataTablaMantenimiento() {  //Antigua función "cargarTablaAdmin"
        esperaAlert();
        if (vivienda_id != "") {
            var mant = queryMYSQL("SELECT *, mantenimiento.id as 'RMA', (SELECT vivienda.direccion FROM vivienda WHERE vivienda.id = mantenimiento.idVivienda) AS 'direccion',mantenimiento.estado as 'tramite', mantenimiento.id as 'RMA' FROM mantenimiento where mantenimiento.idVivienda ='" + vivienda_id + "' order by id DESC", 1);
            //console.log(mant);
        } else {
            var mant = queryMYSQL("SELECT *, mantenimiento.id as 'RMA', (SELECT vivienda.direccion FROM vivienda WHERE vivienda.id = mantenimiento.idVivienda) AS 'direccion',mantenimiento.estado as 'tramite', mantenimiento.id as 'RMA' FROM mantenimiento order by id DESC", 1);
            //console.log(mant);
        }
        eliminaspam();
        return mant;
};

function refreshTablaMantenimiento(){
    var data=getDataTablaMantenimiento();
    tableMantenimiento.setData(data);
}



// Filtro Fechas
var minMaxFilterEditor = function (cell, onRendered, success, cancel, editorParams) {

    var end;
    var hoy = new Date();
    var fecha = hoy.getFullYear() + '-' + (hoy.getMonth() + 1) + '-' + hoy.getDate();
    var container = document.createElement("span");

    //create and style inputs
    var start = document.createElement("input");
    start.setAttribute("type", "date");
    start.setAttribute("placeholder", "Min");
    start.setAttribute("min", "1990-01-01");
    start.setAttribute("max", fecha);
    start.style.padding = "4px";
    start.style.width = "50%";
    start.style.boxSizing = "border-box";

    start.value = cell.getValue();

    function buildValues() {
        success({
            start: start.value,
            end: end.value,
        });
    }

    function keypress(e) {
        if (e.keyCode == 13) {
            buildValues();
        }

        if (e.keyCode == 27) {
            cancel();
        }
    }

    end = start.cloneNode();
    end.setAttribute("placeholder", "Max");

    start.addEventListener("change", buildValues);
    start.addEventListener("blur", buildValues);
    start.addEventListener("keydown", keypress);

    end.addEventListener("change", buildValues);
    end.addEventListener("blur", buildValues);
    end.addEventListener("keydown", keypress);


    container.appendChild(start);
    container.appendChild(end);

    return container;
}

//custom max min filter function
function minMaxFilterFunction(headerValue, rowValue, rowData, filterParams) {
    //headerValue - the value of the header filter element
    //rowValue - the value of the column in this row
    //rowData - the data for the row being filtered
    //filterParams - params object passed to the headerFilterFuncParams property

    if (rowValue) {
        if (headerValue.start != "") {
            if (headerValue.end != "") {
                return rowValue >= headerValue.start && rowValue <= headerValue.end;
            } else {
                return rowValue >= headerValue.start;
            }
        } else {
            if (headerValue.end != "") {
                return rowValue <= headerValue.end;
            }
        }
    }

    return true; //must return a boolean, true if it passes the filter.
}

var tableMantenimiento = new Tabulator("#tablaMantenimiento", {
    data: getDataTablaMantenimiento(),
    locale: "es",
    layout: "fitColumns",
    responsiveLayout: "hide",
    tooltips: true,
    addRowPos: "top",
    history: true,
    paginationSize: 10,
    movableColumns: true,
    headerFilterPlaceholder: "Filtrado...", //set column header placeholder text
    resizableRows: true,
    debugInvalidOptions:false,
    initialSort: [
        { column: "fecha", dir: "desc" },
    ],
    rowFormatter: function (row) {
        var data = row.getData();
        if (data.tramite === "0") {
            row.getElement().style.backgroundColor = "#eecaca";
        }
    },
    pagination: "local",
    columns: [
        { title: "Fecha", field: "fecha", hozAlign: "left", width: 90,
            headerFilter: minMaxFilterEditor, headerFilterFunc: minMaxFilterFunction, headerFilterLiveFilter: false,
            formatter: function (cell, formatterParams) { //celda calculada
                var fecha = new Date(cell.getValue()); //asi se obtiene datos de un row/celda
                return fecha.toLocaleDateString();
            },
            cellClick: function (e, cell) {
                var valorid = cell.getRow().getData(); //asi se obtiene datos de un row/celda
                rmaId = valorid.RMA;
                fechaCelda = valorid.fecha;
                info("<label for='observaciones' class='form-label'>Fecha a modificar</label>\n\
                                   <input name='fechaMod' id='fechaMod' class='form-control' type='date' value='"+fechaCelda.split(' ')[0]+"'>\n\
                                   <br>\n\
                                   <button class='btn btn-primary btn-lg btn-block' id='moFec'>Aceptar</button>");
                //var observaciones = consultaID("mantenimiento", rmaId, "observaciones");
                
                $("#moFec").click(function () {
                    modificaID("mantenimiento", rmaId, 'fecha', $("#fechaMod").val());
                    refreshTablaMantenimiento();
                    eliminaspam();
                });
            }
        },
        { title: "Ref.", field: "ref", hozAlign: "left", width: 80, headerFilter: "input",
            cellClick: function (e, cell) {
                var valorid = cell.getRow().getData(); //asi se obtiene datos de un row/celda
                rmaId = valorid.RMA;
                console.table(valorid);
                refCelda = valorid.ref;
                info("<label for='refCelda' class='form-label'>referencia a modificar</label>\n\
                                   <input name='refMod' id='refMod' class='form-control' value='"+refCelda+"'>\n\
                                   <br>\n\
                                   <button class='btn btn-primary btn-lg btn-block' id='moRef'>Aceptar</button>");
                //var observaciones = consultaID("mantenimiento", rmaId, "observaciones");
                
                $("#moRef").click(function () {
                    modificaID("mantenimiento", rmaId, 'ref', $("#refMod").val());
                    refreshTablaMantenimiento();
                    eliminaspam();
                });} },
        { title: "Concepto", field: "concepto", hozAlign: "left", widthGrow:1, headerFilter: "input" },
        { title: "Tipo", field: "tipo", hozAlign: "left", width: 110, headerFilter: "input" },
        { title: "Forma", field: "forma", hozAlign: "left",widthGrow:1, headerFilter: "input" },
        { title: "Descripción", field: "descripcion", hozAlign: "left",widthGrow:1, headerFilter: "input", formatter: "html", cellClick: function (e,cell) {
            rmaId = cell.getData().RMA;
            info("<label for='descripcion' class='form-label'>Descripción</label>\n\
                <textarea name='descripcionBox' id='descripcionBox' class='form-control' style='background-color: white'></textarea>\n\
                <br>\n\
                <button class='btn btn-primary btn-lg btn-block' id='cambia'>Aceptar</button>");

            $("#descripcionBox").val(cell.getValue());
            /* ->El editor de texto rico no funciona(Los iconos son demasiado grande. Puede que tenga que ver con estar metido en un modal)
            $("#descripcionBox").trumbowyg({
                lang: 'es'
            });
            $(".trumbowyg-editor").attr("style", "background-color: white");
            */
            $("#cambia").click(function () {
                modificaID("mantenimiento", rmaId, 'descripcion', $("#descripcionBox").val());
                refreshTablaMantenimiento();
                eliminaspam();
            });
        } },
        { title: "Observaciones", field: "observaciones",width: 110, hozAlign: "left", headerFilter: "input",function () {
            return "<button class='btn btn-outline-success btn-sm'>Nueva Observación</button>";
        },
        cellClick: function (e, cell) {
            var valorid = cell.getData().RMA; //asi se obtiene datos de un row/celda
            rmaId = valorid;
            console.log(rmaId);
            info("<label for='observaciones' class='form-label'>Observaciones</label>\n\
                               <textarea name='observaciones' id='observaciones' class='form-control'></textarea>\n\
                               <br>\n\
                               <button class='btn btn-primary btn-lg btn-block' id='creaObs'>Aceptar</button>");
            var observaciones = consultaID("mantenimiento", rmaId, "observaciones");
            $("#observaciones").val(observaciones);
            $("#creaObs").click(function () {
                modificaID("mantenimiento", rmaId, 'observaciones', $("#observaciones").val());
                refreshTablaMantenimiento();
                eliminaspam();
            });
        } },
        { title: "Estado", field: "tramite", hozAlign: "left", width: 120, editor:"list", headerFilter: true,
            headerFilterParams: { values: { "0": "Pendiente", "1": "Cerrado", "3": "Terminado", "4": "Valorado"} },
            formatter: function (cell, formatterParams) { //celda calculada
                var tramite = cell.getValue(); //asi se obtiene datos de un row/celda
                if(tramite == "0"){
                    return '<span class="badge badge-warning w-100" style="font-size:12px">Pendiente</span>';
                } else if (tramite == "1"){
                    return '<span class="badge badge-success w-100" style="font-size:12px">Cerrado</span>';
                } else if(tramite == "3"){
                    return '<span class="badge badge-primary w-100" style="font-size:12px">Terminado</span>';
                }else if(tramite == "4"){
                    return '<span class="badge badge-secondary w-100" style="font-size:12px">Valorado</span>';
                } else {
                    return tramite;
                };           
            }
        },
        { title: "Vivienda", field: "direccion", hozAlign: "left", widthGrow:1, headerFilter: "input"},
        { title: "Docs", hozAlign: "center", width: 60,vertAlign:"middle", headerSort:false, formatter: function () {
                return "<i class='fas fa-folder-open' style='color: red;font-size: 38px'></i>";
            },
            cellClick: function (e, cell) {
                var valorid = cell.getRow().getData().RMA; //asi se obtiene datos de un row/celda
                tercero_id = "";
                contratoId = "";
                facturaId = "";
                rmaId = valorid;
                vivienda_id=cell.getRow().getData().idVivienda;             
                pestana = "pestana-mantenimiento-vivienda";
                emergenteForm("inc/documentos.html");
            }
        },
        { title: "Parte", hozAlign: "center", width: 50,vertAlign:"middle", headerSort:false, formatter: function () {
                return "<i style='color: red; font-size: 38px' class='fas fa-file-pdf'></i>";
            },
            cellClick: function (e, cell) {
                var valorid = cell.getData().RMA; //asi se obtiene datos de un row/celda
                var salida = "";
                // Llamada al Servidor
                $.ajax({
                    url: "servidor/servidor.php",
                    method: "POST",
                    data: {
                        pdfParte: "ok",
                        mantenimiento: valorid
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
                        window.open("files/partes/" + salida, "ventana1", "width=500,height=700,scrollbars=NO");
                    }

                });
            }
        },
        { title: "Cerrar", vertAlign:"middle", hozAlign: "center", headerHozAlign:"center", width: 70, headerSort:false,
            formatter: function (cell) {
                consultaEstado = cell.getRow().getData().tramite;
                if (consultaEstado == "1" || rol != "administrador") {
                    return "";
                } else {
                    return "<button class='btn btn-outline-danger btn-sm'>Cerrar</button>";
                }

            },
            cellClick: function (e, cell) {
                consultaEstado = cell.getRow().getData().estado;
                console.log(consultaEstado);
                if (consultaEstado == "1" || rol != "administrador") {

                } else {
                    var valorid = cell.getRow().getData().RMA; //asi se obtiene datos de un row/celda
                    rmaId = valorid;
                    console.log("rmaId");
                    info("<p><b>¿Seguro que quieres cerrar la incidencia?<br> No se podrá aperturar</b></p>\n\
                                   <div class='btn-group btn-group-lg' role='group' aria-label='grupo'>\n\
                                   <button type='button' class='btn btn-warning' id='cierraRMA'>Si,cerrar</button>\n\
                                   <button type='button' class='btn btn-secondary' id='closeRMA'>No, Volver</button>\n\
                                   </div>");
                    $("#closeRMA").click(function () {

                        eliminaspam();
                    });
                    $("#cierraRMA").click(function () {
                        $.ajax({
                            url: 'servidor/vivienda/mantenimiento/php/cierraRMA/index.php',
                            data: {
                                cierraRMA: "ok",
                                incidencias: rmaId
                            },
                            method: "POST",
                            async: false,
                            error: function () {
                                alert("No se encuentra el servidor");
                            },
                            success: function (respuesta) {
                                respuestaTexto = respuesta
                                console.log(respuestaTexto);
                            },
                            complete: function () {
                                eliminaspam();
                                aviso(respuestaTexto);
                                $(".modal").hide();
                                refreshTablaMantenimiento();
                            }
                        })
                    });
                }
            }
        },
        { title: "Borrar", vertAlign:"middle", hozAlign: "center", headerHozAlign:"center", width: 80, headerSort:false,
            formatter: function (cell) {
                consultaEstado = cell.getRow().getData().tramite;
                if (consultaEstado == "1" || rol != "administrador") {
                    return "";
                } else {
                    return "<button class='btn btn-danger btn-sm'>Borrar</button>";
                }

            },
            cellClick: function (e, cell) {
                consultaEstado = cell.getRow().getData().estado;
                console.log(consultaEstado);
                if (consultaEstado == "1" || rol != "administrador") {

                } else {
                    var valorid = cell.getRow().getData().RMA; //asi se obtiene datos de un row/celda
                    rmaId = valorid;
                    console.log("rmaId");
                    //Advertimos antes de borrar
                    info("<p><b>¿Seguro que quieres BORRAR la incidencia?<br> No se podrá abrir</b></p>\n\
                                   <div class='btn-group btn-group-lg' role='group' aria-label='grupo'>\n\
                                   <button type='button' class='btn btn-warning' id='cierraRMA'>Si,Borrar</button>\n\
                                   <button type='button' class='btn btn-secondary' id='closeRMA'>No, Volver</button>\n\
                                   </div>");
                    $("#closeRMA").click(function () {
                        //Cancelamos el borrado
                        eliminaspam();
                    });
                    $("#cierraRMA").click(function () {
                        //Procedemos a borrar
                        $.ajax({
                            url: 'servidor/vivienda/mantenimiento/php/cierraRMA/index.php',
                            data: {
                                borrarRMA: "ok",
                                incidencias: rmaId
                            },
                            method: "POST",
                            async: false,
                            error: function () {
                                alert("No se encuentra el servidor");
                            },
                            success: function (respuesta) {
                                respuestaTexto = respuesta
                                console.log(respuestaTexto);
                            },
                            complete: function () {
                                eliminaspam();
                                aviso(respuestaTexto);
                                $(".modal").hide();
                                refreshTablaMantenimiento();
                            }
                        })
                    });
                }
            }
        }
    ],
});
$("#expExcelListado").click(function () {
    tableMantenimiento.download("xlsx", "lista.xlsx", { sheetName: "Contratos" });
});

$("#expPDFListado").click(function () {
    console.log("crearPDF");
    cuerpo = tableMantenimiento.getHtml();
    cabecera = "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><meta http-equiv='X-UA-Compatible' content='IE=edge'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Listado</title>" +
      "</head><style>.tabulator-print-table{width: 100%;border-style: solid;}.tabulator-print-table-row{border-style: solid;text-align: center;}</style><body>";
    pie = "</body></html>";
    salidaHtml = cabecera + cuerpo + pie;
    var x = window.open();
    x.document.open();
    x.document.write(salidaHtml);
    x.print()
    x.document.close();
  });
refreshTablaMantenimiento();
eliminaspam();

if (filtro != "") {
    table.setFilter("tramite", "=", "0");
}



filtro = "";

/*
 TABLA DEFINIDA DONDE SE VUELCAN LOS DATOS DE LAS INCIDENCIAS
 */


//DISPARADORES DE FRONT


$("#formNuevaIncidencia").submit(function (e) {
    e.preventDefault(); //Cancela el evento. En este caso previene al "submit" ejecutarse y recargar la página
    
    //envio por ajax
    var data = new FormData(this);  //"This" incluye los datos del formulario.
    data.append("cargarIncidencia", "ok");
    $.ajax({
        url: 'servidor/vivienda/mantenimiento/php/crearIncidencia/crearIncidenciaAdmin.php',
        data: data,
        processData: false, //Evitamos que JQuery procese los datos, daría error
        contentType: false, //No especificamos ningún tipo de dato
        method: "POST",
        async: false,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaTexto = respuesta
            console.log(respuestaTexto);
        },
        complete: function () {
            $("#nuevaIncidencia").modal('hide');  //"hide()"" no funciona. Usar: "modal('hide')"

            info("Incidencia creada nº " + respuestaTexto + " <br><div class='btn-group btn-group-sm' role='group' aria-label='Basic example'><button class='btn btn-success' id='addDocRMA'>Añadir Fotos</button><br><button class='btn btn-secondary' id='cerrar'>He finalizado</button></div>");

            $("#addDocRMA").click(function () {
                eliminaspam();

                rmaId = queryMYSQL("SELECT id from mantenimiento where ref = '" + respuestaTexto + "'", 0);
                vivienda_id = "";
                tercero_id = "";
                contratoId = "";
                facturaId = "";
                emergenteForm("inc/documentos.html");
            });
            $("#cerrar").click(function () {
                eliminaspam();

                $("#main").load(urlMain);
            });
        }
    })

    e.preventDefault(); //No hacer nada de naturaleza HTML en el envio
});


$("#formNuevaObservacion").submit(function (e) {
    //envio por ajax
    $.ajax({
        url: 'servidor/vivienda/mantenimiento/php/crearObservacion/index.php',
        data: {
            nuevaObservacion: "ok",
            incidencias: $('#incidencias').val(),
            inputObservacion: $("#inputObservacion").val(),
        },
        method: "POST",
        async: false,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaTexto = respuesta
            console.log(respuestaTexto);
        },
        complete: function () {
            aviso(respuestaTexto);
            $("#nuevaIncidencia").hide();
            $(".modal-backdrop").hide();
            refreshTablaMantenimiento();
        }
    })

    e.preventDefault(); //No hacer nada de naturaleza HTML en el envio
});

$("#borrarIncidenciaForm").submit(function (e) {
    //envio por ajax
    $.ajax({
        url: 'servidor/vivienda/mantenimiento/php/borrarIncidencia/index.php',
        data: {
            incidenciasB: $("#incidenciasB").val(),
        },
        method: "POST",
        async: false,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaTexto = respuesta
            console.log(respuestaTexto);
        },
        complete: function () {
            aviso(respuestaTexto);
            $("#nuevaIncidencia").hide();
            $(".modal-backdrop").hide();
            cargarTablaInquilino();
            cargarTablaContabilidad();
        }
    })

    e.preventDefault(); //No hacer nada de naturaleza HTML en el envio
});

