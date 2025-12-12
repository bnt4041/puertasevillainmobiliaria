<?php
//VISTA PREVIA FIRMA

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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


    <!-- PDF.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js" integrity="sha512-Z8CqofpIcnJN80feS2uccz+pXWgZzeKxDsDNMD/dJ6997/LSRY+W4NmEt9acwR+Gt9OHN0kkI1CTianCwoqcjQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.entry.min.js" integrity="sha512-NJEHr6hlBM4MkVxJu+7FBk+pn7r+KD8rh+50DPglV/8T8I9ETqHJH0bO7NRPHaPszzYTxBWQztDfL6iJV6CQTw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js" integrity="sha512-lHibs5XrZL9hXP3Dhr/d2xJgPy91f2mhVAasrSbMkbmoTSm2Kz8DuSWszBLUg31v+BM6tSiHSqT72xwjaNvl0g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf_viewer.min.css" integrity="sha512-5cOE2Zw/F4SlIUHR/xLTyFLSAR0ezXsra+8azx47gJyQCilATjazEE2hLQmMY7xeAv/RxxZhs8w8zEL7dTsvnA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- FACEJS -->
    <script src="js/face-api.js"></script>

    <script src="js/funciones.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat&display=swap');
    </style>

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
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
    </style>
</head>

<body>

    <div id="formDiv" class="container">
        <h5>HOLA, NECESITAMOS UNA FIRMA!</h5>
        <a href="<?php echo 'https://vs78.alrescate.com/firmar/api/docs/' . $datosDoc[0] . '/' . $datosDoc[0] . '.pdf' ?>" target="_blank" class="m-1 w-100">Descargar documento</a>
        <div class="accordion-body">
            <iframe src="<?php echo 'https://vs78.alrescate.com/firmar/api/docs/' . $datosDoc[0] . '/' . $datosDoc[0] . '.pdf' ?>" width="100%" height="400px"></iframe>
        </div>

        <form name='firmarDoc' id="firmarDoc">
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
                    <label class="form-check-label" for="lopd">Acepta Política de <a href='https://alrescate.com/politica-de-privacidad/' target='_blank'>protección de datos</a></label>
                </div>
            </div>
            <div id="inicioForm" class='card'>
                <p>Firme manualmente aquí <span class='fas fa-signature'></span></p>
                <div id="firma"></div>
                <input type="text" id="firmaInput" name="firmaInput" hidden placeholder='firma'>
                <div class="btn btn-outline-secondary w-80 mb-2 p-1 m-1" id="borraFirma"><span class="fas fa-trash-can"></span>
                    BORRAR FIRMA
                </div>
            </div>
        </form>
        <br>
      
        <div class="btn btn-success w-100 mb-2" id="enviarFirma" onClick='enviaFirma()'>ENVIAR FIRMA</div>
    </div>





    </div>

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
    var firma = $("#firma");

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
    //FACE
    const elVideo = document.getElementById('video')

    navigator.getMedia = (navigator.getUserMedia || navigator.webkitGetUserMedia || navigator.mozGetUserMedia)

    const cargarCamera = () => {
        navigator.getMedia({
                video: true,
                audio: false
            },
            stream => elVideo.srcObject = stream,
            console.error
        )
    }

    // Cargar Modelos
    Promise.all([
        faceapi.nets.ssdMobilenetv1.loadFromUri('js/models'),
        faceapi.nets.ageGenderNet.loadFromUri('js/models'),
        faceapi.nets.faceExpressionNet.loadFromUri('js/models'),
        faceapi.nets.faceLandmark68Net.loadFromUri('js/models'),
        faceapi.nets.faceLandmark68TinyNet.loadFromUri('js/models'),
        faceapi.nets.faceRecognitionNet.loadFromUri('js/models'),
        faceapi.nets.ssdMobilenetv1.loadFromUri('js/models'),
        faceapi.nets.tinyFaceDetector.loadFromUri('js/models'),
    ]).then(cargarCamera)

    elVideo.addEventListener('play', async () => {
        // creamos el canvas con los elementos de la face api
        const canvas = faceapi.createCanvasFromMedia(elVideo)
        // lo añadimos al body
        document.body.append(canvas)

        // tamaño del canvas
        const displaySize = {
            width: elVideo.width,
            height: elVideo.height
        }
        faceapi.matchDimensions(canvas, displaySize)

        setInterval(async () => {
            // hacer las detecciones de cara
            const detections = await faceapi.detectAllFaces(elVideo)
                .withFaceLandmarks()
                .withFaceExpressions()
                .withAgeAndGender()
                .withFaceDescriptors()

            // ponerlas en su sitio
            const resizedDetections = faceapi.resizeResults(detections, displaySize)

            // limpiar el canvas
            canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height)

            // dibujar las líneas
            faceapi.draw.drawDetections(canvas, resizedDetections)
            faceapi.draw.drawFaceLandmarks(canvas, resizedDetections)
            faceapi.draw.drawFaceExpressions(canvas, resizedDetections)

            resizedDetections.forEach(detection => {
                const box = detection.detection.box
                new faceapi.draw.DrawBox(box, {
                    label: Math.round(detection.age) + ' años ' + detection.gender
                }).draw(canvas)
            })
        })
    })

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
    function enviaFirma() {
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

            espera();
            //envia
            var $formulario = $('#firmarDoc');
            // Crea un nuevo objeto FormData y añade el valor "ok" con la clave "addParte".
            var formData = new FormData($formulario[0]);
            formData.append('agente', browserInfo.userAgent);
            formData.append('sms', 9999);
            formData.append('fechaSMS', '<?php echo $fechaHora ?>');
            formData.append('firmaId', '<?php echo $datosDoc[0] ?>');
            formData.append('firmanteDoc', '<?php echo $datosFirm[0] ?>');
            formData.append('geo', userLocation.latitude + "," + userLocation.longitude)
            // Realiza una petición AJAX para enviar el formulario al servidor.php.
            $.ajax({
                url: 'index.php',
                type: 'POST',
                data: formData,
                processData: false, // Evita que jQuery procese los datos automáticamente.
                contentType: false, // Evita que jQuery configure automáticamente el tipo de contenido.
                success: function(response) {
                    // Maneja la respuesta del servidor si es necesario.
                    console.log(response);

                },
                error: function(xhr, status, error) {
                    // Maneja errores de la solicitud AJAX si es necesario.
                    console.error(error);
                }
            });
        }
    }
    //DISPLAY
    $(document).ready(function() {
        $("form").submit(function(e) {
            e.preventDefault();
        })
    });
</script>