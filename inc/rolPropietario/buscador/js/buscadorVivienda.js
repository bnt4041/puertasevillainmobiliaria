var respuestaArray = new Array();


/*
 CUANDO ESCRIBAMOS EN EL INPUT
 */

$("#text").keyup(function(){
var direccion = $("#text").val();
        $.ajax({
                url: 'inc/rolPropietario/buscador/php/buscador/buscarViviendas.php',
                data: {preguntaServidorAjax: "ok",
                        tercero: tercero_id,
                        direccion: direccion},
                method: "POST",
                async: true,
                beforeSend: function(){
                $("#tituloViviendas").empty();
                        $("#tituloViviendas").append("<br>");
                        $("#listaViviendas").append(esperaSmall);
                },
                error: function () {
                alert("No se encuentra el servidor");
                },
                success: function (respuesta) {
                respuestaArray = JSON.parse(respuesta);
                        console.log(respuestaArray);
                },
                complete: function () {
                $("#listaViviendas").empty();
                        var table = new Tabulator("#listaViviendas", {
                        data: respuestaArray,
                                layout:"fitColumns",
                                responsiveLayout:"hide",
                                tooltips:true,
                                addRowPos:"top",
                                columns:[
                                {title:"Dirección", field:"direccion", hozAlign: "left",
                                        cellClick:function(e, cell){
                                        $("#text").empty();
                                                var valor = cell.getRow().getData().id;
                                                vivienda_id = valor;
                                                nuevaVivienda = 0;
                                                urlMain = "inc/vivienda/vivienda-principal.html";
                                                pestana = "pestana-principal-vivienda";
                                                linkLogin("inc/vivienda/opciones-vivienda.html", "inc/vivienda/menu-vivienda.html", "inc/vivienda/vivienda-principal.html");
                                        }},
                                {title:"Estado", field:"estado", hozAlign: "center", width: 50, formatter: function(cell){
                                        var valor = cell.getValue();
                                        if (valor == "1"){
                                            return "<i style ='color: green; font-size: 18px;' class='fas fa-check-square'></i>";
                                        }else{
                                            return "<i style ='color: red; font-size: 18px;' class='fas fa-calendar-times'></i>";
                                        }
                                    }
                                    }
                                ]
                        })
                },
        })
    });
