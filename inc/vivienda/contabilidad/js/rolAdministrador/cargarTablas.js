var respuestaArray = new Array();
var respuestaContabilidad = new Array();


/*
 CARGAR TABLAS DE DE CONTABILIDAD
 */

esperaAlert();

//modificar pago
function addPago(id, cantidad) {
    var salida = "";
    if (!revisaNumero(cantidad)) {
        salida = "no"; f

    } else {
        var respuestaAjax = "";
        $.ajax({
            url: 'inc/vivienda/contabilidad/php/rolAdministrador/cantidadPagada.php',
            data: {
                anadirPago: "ok",
                id: id,
                cantidad: cantidad
            },
            method: "POST",
            async: false,
            error: function () {
                alert("No se encuentra el servidor");
            },
            success: function (respuesta) {
                respuestaAjax = respuesta;
                console.log(respuestaAjax);

            },
            complete: function () {
                if (respuestaAjax == 2) {
                    salida = 2;
                } else if (respuestaAjax == 1) {
                    salida = 1;
                } else {
                    salida = 0;
                }
                console.log(salida);
            }


        });

        return salida;
    }
}


function update_color_row(tabla, id, color) {

    $.ajax({
        url: 'inc/vivienda/contabilidad/php/rolAdministrador/cargarTablas.php',
        data: {
            update_color_row: "ok",
            tabla: tabla,
            id: id,
            color: color
        },
        method: "POST",
        async: false,
        error: function () {
            alert("No se encuentra el servidor");
        },
        success: function (respuesta) {
            salida = respuesta;
            console.log(salida);
        },
        complete: function () {
            if (salida == 'ok') {
                cargarConta();
            }
        }
    });
}

/*
 CARGAR TABLAS DE LAS FACTURAS DE CONTABILIDAD
 */



function cargarConta() {
    esperaAlert();
    contaId = "";
    //VARIABLES
    // if (vivienda_id == ""){
    //     var conta = queryMYSQL("SELECT contabilidad.*,(SELECT direccion FROM vivienda WHERE vivienda.id = contabilidad.idVivienda) AS 'direccion',(SELECT CONCAT(nombre,' ',apellido1,' ',apellido2) FROM tercero WHERE tercero.id = contabilidad.idPropietario) AS 'propietario',(SELECT CONCAT(nombre,' ',apellido1,' ',apellido2)"+
    //     " FROM tercero WHERE tercero.id = contabilidad.idInquilino) AS 'inquilino' FROM contabilidad",1);
    // }else{
    //     var conta = queryMYSQL("SELECT contabilidad.*,(SELECT direccion FROM vivienda WHERE vivienda.id = contabilidad.idVivienda) AS 'direccion',(SELECT CONCAT(nombre,' ',apellido1,' ',apellido2) FROM tercero WHERE tercero.id = contabilidad.idPropietario) AS 'propietario',(SELECT CONCAT(nombre,' ',apellido1,' ',apellido2)"+
    //     " FROM tercero WHERE tercero.id = contabilidad.idInquilino) AS 'inquilino' FROM contabilidad WHERE idVivienda = "+vivienda_id,1);
    // }
    // var salida = new Array;
    // for(var nFila in conta){
    // var contenido = new Array;
    // var ingGas = 0;
    // for(var clave in conta[nFila]){
    // switch (clave){
    // case "tipo":
    // if (conta[nFila][clave] == "1"){
    // ingGas = "1";
    // }
    // contenido[clave] = conta[nFila][clave];
    // break; 

    // case "importe":
    // if (ingGas == "1"){
    // contenido['ingreso'] = conta[nFila][clave];
    // contenido['gasto'] = "0";
    // }else{
    // contenido['gasto'] = conta[nFila][clave];
    // contenido['ingreso'] = "0";
    //  }
    // break;
    // case "estado":
    // if (conta[nFila][clave] == "1"){
    // contenido['pagada'] = "Pagada";
    // }else{
    // contenido['pagada'] = "Sin pagar";
    // }
    // break;

    // default:
    // contenido[clave] = conta[nFila][clave];
    // break;   
    // }

    // };
    // salida.push(contenido);
    // };

    // filters = tableContabilidad.getFilters();

    var filtros = [];

    // Buscar todas las instancias de la clase "tabulator-header-filter"
    $(".tabulator-header-filter").each(function () {
        var columna = $(this).closest(".tabulator-col").attr("tabulator-field");
        if (columna === "fecha") {
            var input1 = $(this).find("input:first");
            var input2 = $(this).find("input:last");

            var filtro = input1.val();
            var filtro2 = input2.val();

            // filtro+="/"+filtro2;

            //Recogemos los datos del filtro de fecha
            filtros.push({
                columna: columna,
                filtro: filtro
            });
            filtros.push({
                columna: columna,
                filtro: filtro2
            });
        }

    });

    // console.log(filters);

    

    // $("#tablaContabilidad").empty();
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
        layout: "fitColumns",
        persistence: { //Guardar filtros del tabulator cuando se recargue
            filter: true, //persist filters
            headerFilter: true,
        },
        placeholder: "Un momento, por favor",
        // data: salida,
        locale: "es",
        // responsiveLayout: "hide",
        tooltips: true,
        //addRowPos: "top",
        history: true,
        paginationSize: 25,
        movableColumns: true,
        headerFilterPlaceholder: "Filtrado...", //set column header placeholder text
        initialSort: [
            { column: "fecha", dir: "desc" },
        ],
        //pagination: "local",
        //virtualDomHoz:true,
        height: "600px",
        // FORMATO DE FILAS
        rowFormatter: function (row) {
            data = row.getData();
            // console.log("Esta es la cantidadPagada en rowFormatter:"+data['cantidadPagada']+"\n");
            if (data.color == "amarillo") {
                row.getElement().style.backgroundColor = "#ddddae";
            } else if (data.color == "azul") {
                row.getElement().style.backgroundColor = "#aeb1dd";
            } else if (data.color == "naranja") {
                row.getElement().style.backgroundColor = "#ddc2ae";
            } else if (data.color == "negro") {
                row.getElement().style.backgroundColor = "#999";
            } else if (data.color == "morado") {
                row.getElement().style.backgroundColor = "#d4aedd";
            } else if (data.color == "verde") {
                row.getElement().style.backgroundColor = "#b3ddae";
            } 
            else if (data.cantidadPagada >= data.importe) {
                row.getElement().style.backgroundColor = "#FFFFFF";
            } else  {
                row.getElement().style.backgroundColor = "#ddaeae";
            };
        },
        columns: [
            {
                title: "Color", field: "color", hozAlign: "left", width: 25, editor: "list", headerFilter: true,
                headerFilterParams: {
                    values: {
                        "negro": "<button type='button' class='btn btn-dark'></button>",
                        "blanco": "<button type='button' class='btn btn-light'></button>",
                        "amarillo": "<button type='button' class='btn btn-warning'></button>",
                        "azul": "<button type='button' class='btn btn-primary'></button>",
                        "rojo": "<button type='button' class='btn btn-danger'></button>",
                        "verde": "<button type='button' class='btn btn-success'></button>"
                    }
                },

            },
            {
                title: "Ref Vivienda", field: "idVivienda", hozAlign: "left", width: 25, editor: "input", headerFilter: true,

            },
            {
                title: "Categoría", field: "categoria", hozAlign: "center", width: 100, editor: false, headerFilter: "input",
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
                },
            },
            {
                title: "Fecha", field: "fecha", hozAlign: "center", editor: "input", width: 100,
                headerFilter: minMaxFilterEditor, headerFilterFunc: minMaxFilterFunction, headerFilterLiveFilter: false,
                formatter: function (cell, formatterParams) { //celda calculada
                    var fecha = new Date(cell.getValue());
                    return fecha.toLocaleDateString();
                }
            },
            { title: "Descripción", field: "descripcion", hozAlign: "left", editor: false, headerFilter: "input" },
            { title: "Vivienda", field: "direccion", hozAlign: "left", width: 250, editor: false, headerFilter: "input" },
            { title: "Propietario", field: "propietario", hozAlign: "left", editor: false, width: 250, headerFilter: "input" },
            { title: "Inquilino", field: "inquilino", hozAlign: "left", editor: false, width: 200, headerFilter: "input" },
            {
                title: "Ingresos", field: "ingreso", hozAlign: "right", editor: false, width: 80, headerFilter: "input",
                formatter: function (cell) {
                    var valor = cell.getValue();
                    if (valor == "0" || valor == null) {
                        return "";
                    } else {
                        return EURO(valor);
                    }
                },
                bottomCalc: "sum", bottomCalcParams: { precision: 2 }
            },
            {
                title: "Gastos", field: "gasto", hozAlign: "right", editor: false, width: 80, headerFilter: "input",
                formatter: function (cell) {
                    var valor = cell.getValue();
                    if (valor == "0" || valor == null) {
                        return "";
                    } else {
                        return EURO(valor);
                    }
                },
                bottomCalc: "sum", bottomCalcParams: { precision: 2 }
            },
            {
                title: "Cantidad pagada", field:"cantidadPagada", hozAlign: "right", editor: false, width: 80, headerFilter: "input",
                formatter: function (cell) {
                    var valor = cell.getValue();
                    if (valor == "0" || valor == null) {
                        return "";
                    } else {
                        return EURO(valor);
                    }
                },

            },
            { title: "Estado", field: "pagada", hozAlign: "center", width: 100, editor: false, headerFilter: "input" },
            {
                title: "Añadir Pago", field: "id", hozAlign: "center", width: 50, editor: false,
                formatter: function (cell) {
                    return "<button class='btn btn-outline-success' id='anadirPago'><i class='fas fa-wallet'></i></button>";

                },
                cellClick: function (e, cell) {
                    var valorId = cell.getValue(); //asi se obtiene datos de un row/celda
                    var cantidadPagada = consultaID("contabilidad", valorId, "cantidadPagada");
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
                        var pagoOk = addPago(valorId, $("#importeAPagar").val());
                        console.log(pagoOk);
                        if (pagoOk == "2") {
                            aviso("El importe es mayor al del apunte");
                        } else if (pagoOk == "1") {
                            aviso("Pago apuntado!");
                        } else {
                            aviso("Ups! algo ha pasado");
                        }
                        cargarConta();
                    });
                },
            },
            {
                title: "Doc", hozAlign: "center", field: "id", width: 50, formatter: function () {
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
            {
                title: "Editar", field: "id", hozAlign: "center", width: 50, formatter: function () {
                    return "<button class='btn btn-outline-info' id='anadirPago'><i class='far fa-edit'></i></button>";
                },
                cellClick: function (e, cell) {
                    contaId = cell.getValue();
                    var apunte = registroID("contabilidad", contaId);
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
                    $("#observacion").val(apunte['observacion']);
                    console.log(apunte);
                    if (apunte['recurrente'] == "1") {
                        $("#recurrente").prop("checked", true);
                    };
                    if (apunte['pagadoDefecto'] == "1") {
                        $("#siemprePagada").prop("checked", true);
                    }

                }
            },
            {
                title: "Color", field: "color", hozAlign: "center", width: 50, formatter: function () {
                    return "<button class='btn btn-outline-info' id=''><i class='fas fa-palette'></i></button>";
                },
                cellClick: function (e, cell) {
                    var row = cell.getRow();
                    var rowData = row.getData();
                    var valorId = rowData['id']; //asi se obtiene datos de un row/celda
                    info("<p><b>Selecciona un color<br />para esta fila</b></p>" +
                        "<div class='' style='padding-bottom: 10px'>" +
                        "<select id='color' name='color'>" +
                        "<option value=''>Elegir color</option>" +
                        "<option value=''>--</option>" +
                        "<option value='amarillo'>Amarillo</option>" +
                        "<option value='azul'>Azul</option>" +
                        //"<option value='blanco'>Blanco</option>" +   
                        "<option value='negro'>Negro</option>" +
                        //"<option value='morado'>Morado</option>" +
                        //"<option value='rojo'>Rojo</option>" +
                        "<option value='verde'>Verde</option>" +
                        "<option value=''>Quitar color</option>" +
                        "</select>" +
                        "</div>" +
                        "<div class='btn-group btn-group-lg' role='group' aria-label='grupo'>" +
                        "<button type='button' class='btn btn-warning' id='updateColorRow'>Cambiar color</button>" +
                        "<button type='button' class='btn btn-secondary' id='cierraColor'>Volver</button>" +
                        "</div>");
                    $("#cierraColor").click(function () {
                        eliminaspam();
                    });
                    $("#updateColorRow").click(function () {
                        eliminaspam();
                        var color = $('#color').val();
                        console.log(color);
                        update_color_row("contabilidad", valorId, color);
                        //cargarConta();
                    });
                }
            },
            {
                title: "Borrar", field: "id", hozAlign: "center", width: 50, formatter: function () {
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
                    });
                }
            },
        ],
    });

        $.ajax({
            url: "inc/vivienda/contabilidad/php/rolAdministrador/cargarTablas.php",
            method: "POST",
            async: true,
            data: {
                listadoTabla: "ok",
                vivienda_id: vivienda_id,
            },
            method: "POST",
            error: function () {
                alert("No se puede conectar al Servidor");
            },

            success: function (respuesta) {
                resString = "";
                resString = JSON.parse(respuesta);
                console.log(resString);
                tableContabilidad.setData(resString);
                console.log(tableContabilidad.getData())
            },
            
        });

        setTimeout(console.log(tableContabilidad.getData()),500);
    $(".tabulator-header-filter").each(function () {
        var columna = $(this).closest(".tabulator-col").attr("tabulator-field");
        if (columna === "fecha") {
            $(".tabulator-header-filter").find('input[placeholder="Min"]').val(filtros[0]['filtro']);
            $(".tabulator-header-filter").find('input[placeholder="Max"]').val(filtros[1]['filtro']);
        }

    });
    setTimeout(function (){
        $(".tabulator-header-filter").find('input[placeholder="Min"]').val(filtros[0]['filtro']);
    $(".tabulator-header-filter").find('input[placeholder="Max"]').val(filtros[1]['filtro']);
    tableContabilidad.refreshFilter();
},2000);
    
    // $(".tabulator-header-filter").each(function () {
    //     var columna = $(this).closest(".tabulator-col").attr("tabulator-field");
    //     if (columna === "fecha") {
    //         $(this).find("input:first").val(filtro);
    //         // $(this).find("input:last").val(filtro2);

    //     }

    // });
    // // Imprimir el array de filtros en la consola
    // tableContabilidad.setFilter("fecha", "=", "2024-01-01");


    // ABRIR MODAL AL HACER CLIC EN UNA FILA de la TABLA
    // function customHeaderFilterList(headerValue, rowValue, rowData, filterParams) {
    //     tableUpdateData();
    //     return;
    // }

    // setTimeout(function () {
    //     $("#tablaContabilidad input[type=search]").keyup(function () {
    //         tableUpdateData();
    //     });
    //     $("#tablaContabilidad input[type=date]").change(function () {
    //         tableUpdateData();
    //     });
    // }, 500);

    // function tableUpdateData() {
    //     const input = [];
    //     input['categoria'] = $('div[tabulator-field=categoria] input').val();
    //     input['fecha1'] = $('div[tabulator-field=fecha] input[placeholder=Min]').val();
    //     input['fecha2'] = $('div[tabulator-field=fecha] input[placeholder=Max]').val();
    //     // input['recurrente'] = $('div[tabulator-field=recurrente] input').val();
    //     // input['descripcion'] = $('div[tabulator-field=descripcion] input').val();
    //     input['direccion'] = $('div[tabulator-field=direccion] input').val();
    //     input['propietario'] = $('div[tabulator-field=propietario] input').val();
    //     input['inquilino'] = $('div[tabulator-field=inquilino] input').val();
    //     // input['ingreso'] = $('div[tabulator-field=ingreso] input').val();

    //     tableContabilidad.setData("inc/vivienda/contabilidad/php/rolAdministrador/cargarTablas.php", {
    //         listadoTabla: "ok",
    //         vivienda_id: vivienda_id,
    //         categoria: input['categoria'],
    //         fecha1: input['fecha1'],
    //         fecha2: input['fecha2'],
    //         direccion: input['direccion'],
    //         propietario: input['propietario'],
    //         inquilino: input['inquilino'],
    //     }, "POST");
    // };





    $("#expExcelListadoConta").click(function () {
        tableContabilidad.download("xlsx", "Contabilidad.xlsx", { sheetName: "Contabilidad" });
    });

    $("#expPDFListadoConta").click(function () {
        tableContabilidad.download("pdf", "contabilidad.pdf", {
            orientation: "portrait",
            title: "Listado Contabilidad",
        });
    });

    if (filtro != "") {
        tableContabilidad.setFilter("pagada", "=", "Sin pagar");
    }
    eliminaspam();
};

cargarConta();
filtro = "";