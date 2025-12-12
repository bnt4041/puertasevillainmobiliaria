var respuestaArray = new Array();
var respuestaContabilidad = new Array();


/*
 CARGAR TABLAS DE DE CONTABILIDAD
 */

 esperaAlert();

//modificar pago
function addPago(id,cantidad){
    var salida = "";
    if (!revisaNumero(cantidad)) {
        salida = "no";
        
    }else{
        var respuestaAjax = "";
        $.ajax({
        url: 'servidor/vivienda/contabilidad/php/rolAdministrador/cantidadPagada.php',
        data: {anadirPago: "ok",
               id: id,
               cantidad: cantidad},
        method: "POST",
        async: true,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            respuestaAjax = respuesta;
            console.log(respuestaAjax);

        },
        complete: function () {
            if (respuestaAjax == 2){
                salida =  2;
            }else if (respuestaAjax == 1) {
                salida =  1;
            } else {
                salida = 0;
            }
        }
        
                
        });
        
        return salida;
    }
}


/*
 CARGAR TABLAS DE LAS FACTURAS DE CONTABILIDAD
 */



function cargarConta() {
    contaId = "";
    $.ajax({
        url: 'servidor/vivienda/contabilidad/php/rolAdministrador/cargarTablas.php',
        data: {preguntaContabilidad: "ok", vivienda: vivienda_id, propietario: tercero_id},
        method: "POST",
        async: true,
        error: function () {
            alert("No se encuentra el servidor");
        },
        beforeSend:function(){
        esperaAlert();
           $("#tablaContabilidad").empty();
           $("#tablaContabilidad").append("<div class='spinner-grow' role='status'>\n\
                   <span class='sr-only'>Loading...</span></div>");
           esperaAlert();        
        },
        success: function (respuesta) {
            respuestaContabilidad = JSON.parse(respuesta);
            console.log(respuestaContabilidad);
        },
        complete: function () {
            $("#tablaContabilidad").empty();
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

            ////// TABLA

            var tableContabilidad = new Tabulator("#tablaContabilidad", {
                data: respuestaContabilidad,
                locale: "es",
                layout: "fitColumns",
                responsiveLayout: "hide",
                tooltips: true,
                //addRowPos: "top",
                //history: true,
                //paginationSize: 25,
                movableColumns: true,
                headerFilterPlaceholder: "Filtrado...", //set column header placeholder text
                resizableRows: true,
                initialSort: [
                    {column: "fecha", dir: "desc"},
                ],
                //pagination: "local",
                //virtualDomHoz:true,
                height: "600px",
                // FORMATO DE FILAS
                rowFormatter: function (row) {
                    var data = row.getData();
                    if (data.pagada == "Sin pagar") {
                        row.getElement().style.backgroundColor = "#eecaca";
                    }
                },
                columns: [
                    {title: "Categoría", field: "categoria", hozAlign: "center", width: 100, editor: false, headerFilter: "input",
                        formatter: function (cell) {
                            var valor = cell.getValue();
                            switch (valor) {
                                case "Electricidad":
                                    return "<h5 style='color:darkblue;'><i class='fas fa-plug'></i></h5><span>" + valor + "</span>";
                                    break;
                                case "Agua":
                                    return "<h5 style='color:blue;'><i class='fas fa-shower'></i></h5><span>" + valor + "</span>";
                                    break;
                                case "Comunidad":
                                    return "<h5 style='color:darkgrey;'><i class='fas fa-building'></i></h5><span>" + valor + "</span>";
                                    break;
                                case "Gas":
                                    return "<h5 style='color:red;'><i class='fas fa-burn'></i></h5><span>" + valor + "</span>";
                                    break;
                                case "Seguro":
                                    return "<h5 style='color:red;'><i class='fas fa-shield-alt'></i></h5><span>" + valor + "</span>";
                                    break;
                                case "Internet":
                                    return "<h5 style='color:darkgreen;'><i class='fas fa-wifi'></i></h5><span>" + valor + "</span>";
                                    break;
                                case "Limpieza":
                                    return "<h5 style='color:purple;'><i class='fas fa-broom'></i></h5><span>" + valor + "</span>";
                                    break;
                                case "Mantenimiento":
                                    return "<h5 style='color:black;'><i class='fas fa-tools'></i></h5><span>" + valor + "</span>";
                                    break;
                                case "Alquiler":
                                    return "<h5 style='color:green;'><i class='fas fa-calendar-week'></i></h5><span>" + valor + "</span>";
                                    break;
                                default:
                                    return "<h5 style='color:black;'><i class='fas fa-money-bill-wave'></i></h5><span>" + valor + "</span>";
                                    break;
                            }
                        }, },
                    {title: "Fecha", field: "fecha", hozAlign: "center", editor: "input", width: 150,
                        headerFilter: minMaxFilterEditor, headerFilterFunc: minMaxFilterFunction, headerFilterLiveFilter: false,
                        formatter: function (cell, formatterParams) { //celda calculada
                            var fecha = new Date(cell.getValue());
                            return fecha.toLocaleDateString();
                        }},
                    {title: "Nombre", field: "idVivienda", hozAlign: "left", width: 100, editor: false, headerFilter: "input",
                    formatter: function (cell, formatterParams) { //celda calculada
                        var vivienda = cell.getValue();
                        var direccion = consultaID("")
                        return 
                    }},
                    {title: "Descripción", field: "descripcion", hozAlign: "left", editor: false, headerFilter: "input"},
                    {title: "Vivienda", field: "vivienda", hozAlign: "left", width: 250, editor: false, headerFilter: "input"},
                    {title: "Propietario", field: "propietario", hozAlign: "left", editor: false, width: 250, headerFilter: "input"},
                    {title: "Inquilino", field: "inquilino", hozAlign: "left", editor: false, width: 250, headerFilter: "input"},
                    {title: "Ingresos", field: "ingreso", hozAlign: "right", editor: false, width: 80, headerFilter: "input",
                        formatter: function (cell) {
                            var valor = cell.getValue();
                            if (valor == 0) {
                                return "";
                            } else {
                                return EURO(valor);
                            }
                        },
                        bottomCalc: "sum", bottomCalcParams: {precision: 2}
                    },
                    {title: "Gastos", field: "gasto", hozAlign: "right", editor: false, width: 80, headerFilter: "input",
                        formatter: function (cell) {
                            var valor = cell.getValue();
                            if (valor == 0) {
                                return "";
                            } else {
                                return EURO(valor);
                            }
                        },
                        bottomCalc: "sum", bottomCalcParams: {precision: 2}
                    },
                    {title: "Cantidad pagada", field: "cantidadPagada", hozAlign: "right", editor: false, width: 80, headerFilter: "input",
                        formatter: function (cell) {
                            var valor = cell.getValue();
                            if (valor == 0) {
                                return "";
                            } else {
                                return EURO(valor);
                            }
                        },
                         
                    },
                    {title: "Estado", field: "pagada", hozAlign: "center", width: 100, editor: false, headerFilter: "input"},
                    {title: "Añadir Pago", field: "id", hozAlign: "center", width: 50, editor: false,
                        formatter: function (cell) {
                                return "<button class='btn btn-outline-success' id='anadirPago'><i class='fas fa-wallet'></i></button>";

                        },
                        cellClick: function (e, cell) {
                            var valorId = cell.getValue(); //asi se obtiene datos de un row/celda
                            var cantidadPagada = consultaID("contabilidad",valorId,"cantidadPagada");
                            info(" <label class='form-control' form='importe'>Introduzca pago</label>\n\
                                    <input style ='text-align:right' class='form-control' id='importeAPagar' name='importeAPagar'>\n\
                                   <div class='btn-group btn-group-lg' role='group' aria-label='grupo'>\n\
                                   <button type='button' class='btn btn-success' id='efectuar'>Añadir Pago</button>\n\
                                   <button type='button' class='btn btn-secondary' id='cierraConta'>Volver</button>\n\
                                   </div>");
                            $("#importeAPagar").val(cantidadPagada);
                            $("#cierraConta").click(function () {
                                eliminaspam();
                            });
                            $("#efectuar").click(function () {
                                eliminaspam();
                                var pagoOk = addPago(valorId,$("#importeAPagar").val());
                                console.log("pagoOk");
                                if (pagoOk == 2){
                                    alert("El importe es mayor al del apunte");
                                }else if (pagoOk == 1 ){
                                     alert("Pago apuntado!");
                                }else{
                                    alert("Ups! algo ha pasado");
                                }
                                cargarConta();
                            });
                        },
                    },
                    {title: "Doc", hozAlign: "center", field:"id", width: 50, formatter: function () {
                            return "<button class='btn btn-outline-info' id='anadirPago'><i class='fas fa-link'></i></button>";
                        },
                        cellClick: function (e, cell) {
                            var valorid = cell.getRow().getData().id; //asi se obtiene datos de un row/celda
                            tercero_id = "";
                            contratoId = "";
                            facturaId = "";
                            contaId = valorid;
                            rmaId = "";
                            console.log("contaId");
                            emergenteForm("inc/documentos.html");
                        }
                    },
                    {title: "Editar", field: "id", hozAlign: "center", width: 50, formatter: function () {
                            return "<button class='btn btn-outline-info' id='anadirPago'><i class='far fa-edit'></i></button>";
                        },
                        cellClick: function (e, cell) {
                           contaId = cell.getValue();
                           var apunte = registroID("contabilidad",contaId);
                           $("#nuevaFactura").modal("show");
                           $("#modificaContabilidad").show();
                           $("#crearContabilidad").hide();
                           var getFecha = apunte['fecha'];
                           var arrayFecha = getFecha.split(" ");
                           $("#fecha").val(arrayFecha[0]);
                           $("#nombre").val(apunte['nombre']);
                           $("#descripcion").val(apunte['descripcion']);
                           $("#tipo").val(apunte['tipo']);
                           $("#categoria").val(apunte['categoria']);
                           $("#importe").val(apunte['importe']);
                           $("#viviendas").val(apunte['idVivienda']);
                           
                        }
                    },
                    {title: "Borrar", field: "id", hozAlign: "center", width: 50, formatter: function () {
                            return "<button class='btn btn-outline-danger' id='anadirPago'><i class='fas fa-trash-alt'></i></button>";
                        },
                        cellClick: function (e, cell) {
                            var valorId = cell.getValue(); //asi se obtiene datos de un row/celda
                            info("<p><b>¿Seguro que quieres borrar el apunte?</b></p>\n\
                                   <div class='btn-group btn-group-lg' role='group' aria-label='grupo'>\n\
                                   <button type='button' class='btn btn-warning' id='borraConta'>Si,Borrar</button>\n\
                                   <button type='button' class='btn btn-secondary' id='cierraConta'>No, Volver</button>\n\
                                   </div>");
                            $("#cierraConta").click(function () {
                                eliminaspam();
                            });
                            $("#borraConta").click(function () {
                                eliminaspam();
                                borrarID("contabilidad", valorId);
                                cargarConta();
                            })
                        }
                    },
                ],
            });
            
            eliminaspam();
            $("#expExcelListadoConta").click(function () {
                tableContabilidad.download("xlsx", "Contabilidad.xlsx", {sheetName: "Contabilidad"});
            });

            $("#expPDFListadoConta").click(function () {
                tableContabilidad.download("pdf", "contabilidad.pdf", {
                    orientation: "portrait",
                    title: "Listado Contabilidad",
                });
            });
         

        },
    })
}
;

cargarConta();
eliminaspam();