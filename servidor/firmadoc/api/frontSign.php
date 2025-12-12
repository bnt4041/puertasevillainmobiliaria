<?php
//VISTA PREVIA FIRMA

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="https://puertasevillainmobiliaria.online/servidor/firmadoc/api/api/img/icon.png">
    <title>FIRMA DOCUMENTO</title>
    <!-- REPOSITORIOS CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous" />
    <link rel="stylesheet" href="css/css.css" />
    <link href="https://unpkg.com/tabulator-tables@4.9.3/dist/css/tabulator.min.css" rel="stylesheet" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>


    <!-- REPOSITORIOS JS -->

    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <!-- FONTAWAREASOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- JSIGNATURE -->
    <script type='text/javascript' src='js/jSignature/jSignature.min.noconflict.js'></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- MATERIAL.IO -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <!-- PDFJS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
    <script src="js/pdfjs-viewer.js"></script>
    <link rel="stylesheet" href="css/pdfjs-viewer.css">
    <script>
        // Let's initialize the PDFjs library
        var pdfjsLib = window['pdfjs-dist/build/pdf'];
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';
    </script> 

    <script src="js/funciones.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat&display=swap');
    </style>

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #2e5170;
        }

        .CssSelect {
            height: 2em;
            width: 22em;
            border-radius: 5px;
        }

        .p-2 {
            border: 2px solid black
        }

        .show {
            background-color: whitesmoke
        }

        .pdfjs-toolbar,
        .pdfjs-toolbar i {
            font-size: 14px;
        }

        .pdfjs-toolbar span {
            margin-right: 0.5em;
            margin-left: 0.5em;
            width: 4em !important;
            font-size: 12px;
        }

        .pdfjs-toolbar .btn-sm {
            padding: 0.12rem 0.25rem;

        }

        .pdfjs-toolbar {
            width: 100%;
            height: auto;
            background: #ddd;
            z-index: 100;
        }

    .h5{
        color:whitesmoke;
    }
    label,input{
        color: '#ec8e9e';
    }

    </style>
</head>

<body>
    <div id="formDiv" class="container text-center">
        <img src="<?php 
            $sql = "select logo from cliente left join firma on firma.clienteId = cliente.id where firma.id=".$datosDoc[0];
            $logo = ($baseAR->query($sql))[0][0];
            if(empty($logo)){
                echo 'img/logo.png';
            }else{
                echo $logo;
            }
        ?>" alt="" width="250px">
        <h5 class='text-white'>HOLA, NECESITAMOS UNA FIRMA!</h5>
        <a href="<?php echo $url.'/index.php?link=' .encrypt($datosDoc[0] . '/' . $datosDoc[0] . '.pdf',$key) ?>" target="_blank" class="m-1 w-100">Descargar documento</a>
        <div class="row pdfviewer ml-1 row w-100 h-50">
            <div class="pdfjs-toolbar text-center row m-0 p-0">
                <div class="col-12 col-lg-6 my-1">
                    <button class="btn btn-secondary btn-sm" onclick="pdfViewer.setZoom('out')"><i class="material-icons-outlined">zoom_out</i></button>
                    <button class="btn btn-secondary btn-sm" onclick="pdfViewer.setZoom('in')"><i class="material-icons-outlined">zoom_in</i></button>
                    <button class="btn btn-secondary btn-sm" onclick="pdfViewer.setZoom('fit')"><i class="material-icons-outlined">fit_screen</i></button>
                </div>
            </div>
            <div class="pdfjs-viewer h-25" pdf-document="<?php echo  $prov ?>" initial-zoom="fit" on-document-ready="pdfViewer = this.pdfViewer;" height='400px'>
            </div>
        </div>
        <br>
        <form name='firmarDoc' id="firmarDoc">
            <input type="text" id="firmanteId" hidden />
            <input type="text" id="firmaId" hidden />
            <div class="form-floating mb-3">
                <input class="form-control" id="nombre" name="nombre" type="text" placeholder="Nombre" data-sb-validations="required" />
                <label for="nombre">Nombre</label>
                <div class="invalid-feedback" data-sb-feedback="nombre:required">Nombre es necesario</div>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="apellidos" name="apellidos" type="text" placeholder="apellidos" data-sb-validations="required" />
                <label for="apellidos">apellidos</label>
                <div class="invalid-feedback" data-sb-feedback="apellidos:required">apellidos es necesario</div>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="dni" name="dni" type="text" placeholder="DNI" data-sb-validations="required" />
                <label for="dni">DNI</label>
                <div class="invalid-feedback" data-sb-feedback="dni:required">DNI es necesario</div>
            </div>
            <div class="card p-1 bg-light">
                <b>Si representa a una empresa:</b>
                <div class="form-floating mb-3">
                    <input class="form-control" id="representa" name="representa" type="text" placeholder="representa" />
                    <label for="representa">REPRESENTA A </label>
                </div>
                <div class="form-floating mb-3">
                    <input class="form-control" id="cif" name="cif" type="text" placeholder="cif" />
                    <label for="cif">CIF</label>
                </div>
            </div>
            <br>
            <div class="form-floating mb-3">
                <input class="form-control" id="telefono" name="telefono" type="text" placeholder="telefono móvil" data-sb-validations="required" />
                <label for="telefono">telefono móvil</label>
                <div class="invalid-feedback" data-sb-feedback="telefono:required">telefono móvil es necesario</div>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="email" name="email" type="email" placeholder="email" data-sb-validations="required,email" />
                <label for="email">email</label>
                <div class="invalid-feedback" data-sb-feedback="email:required">email es necesario</div>
                <div class="invalid-feedback" data-sb-feedback="email:email">email no es válido.</div>
            </div>
            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" id="lopd" type="checkbox" name="lopd" />
                    <label class="form-check-label text-white" for="lopd">Acepta Política de <a href='https://alrescate.com/politica-de-privacidad/' target='_blank'>protección de datos</a></label>
                </div>
            </div>
            <div id="inicioForm" class='card'>
                <p>Firme manualmente aquí <span class='fas fa-signature'></span></p>
                <div id="firma"></div>
                <div id ="firmaDibu"></div>
                <input type="text" id="firmaInput" name="firmaInput" hidden placeholder='firma'>
                <div class="btn btn-outline-secondary w-80 mb-2 p-1 m-1" id="borraFirma"><span class="fas fa-trash-can"></span>
                    BORRAR FIRMA
                </div>
            </div>
        </form>
        <br>
        <div class="btn btn-success w-100 mb-5" id="verificarFirma" onClick='verificaFirma()'>ENVIAR FIRMA</div>
    </div>
<div id="firmaDibu"></div>

    <!-- EMERGENTES -->
    <div id="aviso"></div>
    <div id="contenidoEmergente">
        <div id="contenidoEmergenteCerrar">
            <h1 style="text-align: right; color: red">
                <i class="fas fa-window-close"></i>
            </h1>
        </div>
        <div id="contenidoEmergenteCuerpo"></div>
    </div>
    <div id="mensaje"></div>


</body>

</html>

<script>
    eliminaspam();
    var pdfViewer;
    var firma = $("#firma");
    //Asignación de firma Id
    $("#firmaId").val(<?php echo $firmaId ?>);
    firmaId = $("#firmaId").val();
    //Asignación de firmante Id
    $("#firmanteId").val(<?php echo $firmanteId ?>);
    firmanteId = $("#firmanteId").val();

    //DATOS FIRMANTE
    const browserInfo = {
        appName: navigator.appName,
        appVersion: navigator.appVersion,
        userAgent: navigator.userAgent,
    };

    console.log(browserInfo.userAgent);
    let userLocation = {
        latitude: '',
        longitude: '',
    };
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition((position) => {
            userLocation = {
                latitude: position.coords.latitude,
                longitude: position.coords.longitude,
            };
            console.log(userLocation);
        }, (error) => {
            console.error(error.message);
        });
    } else {
        console.error('La geolocalización no está disponible en este navegador.');

    }

    ///////
    eliminaspam();
    var firma = $("#firma");
    var videoFace = $("#videoFace");

    //FIRMA
    firma.jSignature({
        color: 'blue',
        width: '100%',
        height: '250px',
        'background-color': "yellow"
    });
    $("#borraFirma").click(function() {
        firma.jSignature("reset");
    });
    $("#firma").change(function() {
        var baseFirma = firma.jSignature("getData");
        $("#firmaInput").val(baseFirma);
    });

    //FUNCIONES
    function verificaFirma(){
        //Revisión de datos
        errores = "";
        $("input[data-sb-validations='required']").each(function() {
            if (!existe($(this).val())) {
                errores += "no puede estar vacío el campo de " + $(this).attr('placeholder') + "\r\n";
            }
        });
        
        if (!$("#lopd").prop("checked")) {
            errores += "No ha aceptado nuestra política de datos.\r\n";
        }

        if (errores != "") {
            alert(errores);
        } else {
            $("#borraFirma").hide();
            console.log("ID: " + firmaId)
            espera();
            var $formulario = $('#firmarDoc');
            var formData = new FormData($formulario[0]);
            formData.append('addVerificacion','ok');
            formData.append('firmaId', firmaId);
            formData.append('firmanteId', firmanteId);
            formData.append('agente', browserInfo.userAgent);
            formData.append('geo', userLocation.latitude + "," + userLocation.longitude);
            $.ajax({
                type: 'POST',
                url: 'index.php',
                data: formData ,
                processData: false,
                contentType: false,
                success: function(response) {
                    datos = JSON.parse(response);
                    $("#firmanteId").val(datos.firmanteId);
                    firmanteId = $("#firmanteId").val();
                    if (datos.mensaje == "El mensaje se ha enviado correctamente") {
                        info("Se ha enviado un código de verificación a su correo.<br>Introduzca el código aquí:<br><input type='text'  id='codigo' name='codigo' size='6' pattern='\d{6}' placeholder='123456'<br></input><br><button id=enviarFirma name=enviarFirma class='btn btn-success m-2 p-2 w-50'>Verificar</button><br><button id='verificarFirma' onClick='verificaFirma()' class='btn btn-danger  m-2 p-2 w-50'>Solicitar de nuevo</button>");
                    }
                    else {
                        aviso("No se ha podido enviar la firma: " + datos.mensaje)
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }
    }

    // function enviaFirma() {
        //Revisión de datos

            // $("#enviarFirma").click(function() {
            //     var codigo = $("#codigo").val();
            //     espera();
            //     //envia
            //     var $formulario = $('#firmarDoc');
            //     // Crea un nuevo objeto FormData y añade el valor "ok" con la clave "addParte".
            //     var formData = new FormData($formulario[0]);
            //     formData.append('verifyVerification', 'ok');
            //     formData.append('firmaId', firmaId);
            //     formData.append('firmanteDoc', firmanteId);
            //     formData.append('codigo', codigo);
            //     $.ajax({
            //         url: 'index.php',
            //         type: 'POST',
            //         data: formData,
            //         processData: false, // Evita que jQuery procese los datos automáticamente.
            //         contentType: false, // Evita que jQuery configure automáticamente el tipo de contenido.
            //         success: function(response) {
            //             // Maneja la respuesta del servidor si es necesario.
            //             datos = JSON.parse(response);
            //             if (datos.mensaje == "Firma realizada correctamente.") {
            //                 aviso("<h3>FIRMA REALIZADA CORRECTAMENTE</h3><p>Puede descargarlo aquí:<br><a href='"+datos.link+"'><b><span class='fas fa-file-pdf' style='font-size:40px'></span></b></a></p>");
            //             } else if (datos.mensaje == "Código incorrecto. ") {
            //                 aviso("Código incorrecto. Introdúzcalo de nuevo:<br><input type='text' style='background-color: lightcoral;' onfocus='this.style.backgroundColor=\"\";' id='codigo' name='codigo' size='6' pattern='\d{6}' placeholder='123456'<br></input><br><button id=enviarFirma name=enviarFirma class='btn btn-success'>Verificar</button>");
            //             } else if (datos.mensaje =="Han pasado más de 5 minutos desde la solicitud de verificación. ") {
            //                 verificaFirma();
            //                 aviso(datos.mensaje + "<br>Se ha enviado un nuevo código a su correo.<br>Introduzca el nuevo código:<br><input type='text' style='background-color: lightcoral;' onfocus='this.style.backgroundColor=\"\";' id='codigo' name='codigo' size='6' pattern='\d{6}' placeholder='123456'<br></input><br><button id=enviarFirma name=enviarFirma class='btn btn-success'>Verificar</button>");
            //             } else {
            //                 aviso("Error al enviar la firma: "+datos.mensaje);
            //             }
            //         },
            //         error: function(xhr, status, error) {
            //             // Maneja errores de la solicitud AJAX si es necesario.
            //             console.error(error);
            //         }
            //     });
            // });
        // }
    // }


    //DISPLAY
    $(document).ready(function() {
        if (window.location.href.includes('verificacionEmail') || window.location.href.includes('firmante')) {
            $.ajax({
                url: 'index.php',
                type: 'POST',
                data: { addFirmante: firmanteId },
                dataType: 'json',
                success: function(data) {
                    $("#firmaId").val(data.firmaId);
                    firmaId = $("#firmaId").val();
                    if (data.nombre) {
                        $('#nombre').val(data.nombre).prop('readonly', true);
                    }
                    if (data.apellidos) {
                        $('#apellidos').val(data.apellidos).prop('readonly', true);
                    }
                    if (data.nif) {
                        $('#dni').val(data.nif).prop('readonly', true);
                    }
                    if (data.representa) {
                        $('#representa').val(data.representa).prop('readonly', true);
                    }
                    if (data.cif) {
                        $('#cif').val(data.cif).prop('readonly', true);
                    }
                    $('#telefono').val(data.telefono);
                    if (data.email) {
                        $('#email').val(data.email).prop('readonly', true);
                    }
                    if (data.firmaB64) {
                        $('#firma').empty();
                        $('#borraFirma').empty();
                        $('#firmaInput').val(data.firmaB64);
                        $("#firmaDibu").append("<img src='<?php echo $datosFirm['firmaB64'] ?>'>");
                    }
                    if (data.LOPD === 1) {
                        $('#lopd').prop('checked', true).click(function(e) {
                            e.preventDefault();
                        });
                    }
                    if (data.firmaEmail) {
                        setTimeout(function() {
                            info("Introduzca el código de verificación aquí:<br><input type='text'  id='codigo' name='codigo' size='6' pattern='\d{6}' placeholder='123456'<br></input><br><button id=enviarFirma name=enviarFirma class='btn btn-success m-2 p-2 w-50'>Verificar</button><button id='verificarFirma' onClick='verificaFirma()' class='btn btn-danger m-2 p-2 w-50'>Solicitar de nuevo</button>");
                        }, 500);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }
        
        $("form").submit(function(e) {
            e.preventDefault();
        });

        //Al hacer clic en el botón Verificar, enviar firma
        $(document).on('click', '#enviarFirma', function() {
            errores = "";
            $("input[data-sb-validations='required']").each(function() {
                if (!existe($(this).val())) {
                    errores += "no puede estar vacío el campo de " + $(this).attr('placeholder') + "\r\n";
                }
            });
            if (!$("#lopd").prop("checked")) {
                errores += "No ha aceptado nuestra política de datos.\r\n";
            }

            if (errores != "") {
                alert(errores);
            } else {
                var codigo = $("#codigo").val();
                espera();
                //envia
                var $formulario = $('#firmarDoc');
                // Crea un nuevo objeto FormData y añade el valor "ok" con la clave "addParte".
                var formData = new FormData($formulario[0]);
                formData.append('verifyVerification', 'ok');
                formData.append('firmaId', firmaId);
                formData.append('firmanteDoc', firmanteId);
                formData.append('codigo', codigo);
                $.ajax({
                    url: 'index.php',
                    type: 'POST',
                    data: formData,
                    processData: false, // Evita que jQuery procese los datos automáticamente.
                    contentType: false, // Evita que jQuery configure automáticamente el tipo de contenido.
                    success: function(response) {
                        // Maneja la respuesta del servidor si es necesario.
                        datos = JSON.parse(response);
                        if (datos.mensaje == "Firma realizada correctamente.") {
                            aviso("<h3>FIRMA REALIZADA CORRECTAMENTE</h3><p>Puede descargarlo aquí:<br><a href='"+datos.link+"'><b><span class='fas fa-file-pdf' style='font-size:40px'></span></b></a></p>");
                        } else if (datos.mensaje == "Código incorrecto. ") {
                            info("Código incorrecto. Introdúzcalo de nuevo:<br><input type='text' style='background-color: lightcoral;' onfocus='this.style.backgroundColor=\"\";' id='codigo' name='codigo' size='6' pattern='\d{6}' placeholder='123456'<br></input><br><button id=enviarFirma name=enviarFirma class='btn btn-success m-2 p-2 w-50'>Verificar</button><button id='verificarFirma' onClick='verificaFirma()' class='btn btn-danger  m-2 p-2 w-50'>Solicitar de nuevo</button>");
                        } else if (datos.mensaje =="Han pasado más de 5 minutos desde la solicitud de verificación. ") {
                            verificaFirma();
                            info(datos.mensaje + "<br>Se ha enviado un nuevo código a su correo.<br>Introduzca el nuevo código:<br><input type='text' style='background-color: lightcoral;' onfocus='this.style.backgroundColor=\"\";' id='codigo' name='codigo' size='6' pattern='\d{6}' placeholder='123456'<br></input><br><button id=enviarFirma name=enviarFirma class='btn btn-success'>Verificar</button>");
                        } else {
                            aviso("Error al enviar la firma: "+datos.mensaje);
                        }
                    },
                    error: function(xhr, status, error) {
                        // Maneja errores de la solicitud AJAX si es necesario.
                        console.error(error);
                    }
                });
            }
        });
    });
</script>