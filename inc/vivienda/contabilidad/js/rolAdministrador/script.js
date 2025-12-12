/* 
 * @Voluta Estudio
 * Benito Barrios && Cris Herrojo
 */

// DISPLAY
$("#titulo-id").html("<h5>"+consultaID("vivienda",vivienda_id,"ref")+" - "+consultaID("vivienda",vivienda_id,"direccion")+"</h5>"); 
$("#newApunte").click(function(){
    $("#nuevaFactura").modal("show");
    $("#modificaContabilidad").hide();
    $("#crearContabilidad").show();
})  

$("form").submit(function(e){
    e.preventDefault(); //Evitamos que se mande del formulario de forma convencional 
});

if (contaId !== ""){
    $("#crearContabilidad").hide();
}else{
    $("#modificaContabilidad").hide();
}

$("input").focus(function () {
    $("input").removeClass("bg-danger");
});

$("#crearContabilidad").click(function () {
    
    $("#erroresConta").empty();
    $("input").removeClass("bg-danger");
    //revisar Datos
    var datosOk = true;
    var errores = "";
    if (!revisaNumero($("#importe").val())) {
        $("#importe").addClass("bg-danger");
        errores += " Revisa el importe, los decimales marcalos con punto y sin simbolo de Euro. <br>";
        datosOk = false;
    }
    ;

    // if (datosOk == false) {
    //     $("#erroresConta").append("<div class='alert alert-danger'><p>" + errores + "</p></div>")
    // } else {
        var formulario = document.getElementById('formCrearcontabilidad');
        var data = new FormData(formulario);
        // data.append("documentoSubir", "ok"); //Creamos los datos a enviar con el formulario
        $.ajax({
            url: 'inc/vivienda/contabilidad/php/rolAdministrador/crearContabilidad.php', //URL destino
            data: data,
            processData: false, //Evitamos que JQuery procese los datos, daría error
            contentType: false, //No especificamos ningún tipo de dato
            type: 'POST',
            async: false,
           
            success: function (resultado) {
                var respuestaTexto = resultado;
                console.log(respuestaTexto);
                if (respuestaTexto =="ko"){
                    info("Revise el formulario");
                }else{
                     aviso("Apunte creado nº " + respuestaTexto + " <br><button class='btn btn-success' id='addDocConta'>Añadir Documento</button>");
                    // $("#addDocConta").click(function () {
                    //     rmaId = "";
                    //     contaId = respuestaTexto;
                    //     vivienda_id = "";
                    //     tercero_id = "";
                    //     contratoId = "";
                    //     facturaId = "";
                    //     emergenteForm("inc/documentos.html");
                    // });
                    //enrutamos a lo actual
                    $(".modal").modal('hide');
                    cargarConta();
                }
               

            }
        });
    // }
})
        ;
        
 $("#modificaContabilidad").click(function () {
    $("#erroresConta").empty();
    $("input").removeClass("bg-danger");
    //revisar Datos
    var datosOk = true;
    var errores = "";
    if (!revisaNumero($("#importe").val())) {
        $("#importe").addClass("bg-danger");
        errores += " Revisa el importe, los decimales marcalos con punto y sin simbolo de Euro. <br>";
        datosOk = false;
    }
    ;

    if (datosOk == false) {
        $("#erroresConta").append("<div class='alert alert-danger'><p>" + errores + "</p></div>")
    } else {
        var formulario = document.getElementById('formCrearcontabilidad');
        var data = new FormData(formulario);
        data.append("id", contaId); //Creamos los datos a enviar con el formulario
        $.ajax({
            url: 'servidor/vivienda/contabilidad/php/rolAdministrador/modificarContabilidad.php', //URL destino
            data: data,
            processData: false, //Evitamos que JQuery procese los datos, daría error
            contentType: false, //No especificamos ningún tipo de dato
            type: 'POST',
            async: true,
            error: function () {
                alert("No se puede conectarr al Servidor");
            },
            success: function (resultado) {
                var respuestaTexto = resultado;
                console.log("resultado");
                aviso("Apunte nº " + respuestaTexto + " Modificado <br><button class='btn btn-success' id='addDocConta'>Añadir Documento</button>");
                $("#addDocConta").click(function () {
                    eliminaspam();
                    rmaId = "";
                    contaId = respuestaTexto;
                    vivienda_id = "";
                    tercero_id = "";
                    contratoId = "";
                    facturaId = "";
                    emergenteForm("inc/documentos.html");
                });
                //enrutamos a lo actual
                $(".modal").modal('hide');
                cargarConta();

            }
        });
    }
})
        ;

//DISPLAY


