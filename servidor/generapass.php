<!DOCTYPE html>
<!--
@author Benito Barrios
Voluta
-->
<html lang="es">
    <head>
        <title>Morriña Real State</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!--REPOSICIONES CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
        <link rel="stylesheet" href="../css/css.css">
        <!-- Reposición js -->
        <script src="https://code.jquery.com/jquery-3.5.1.js" integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
        <link href="inc/dist/css/tabulator.min.css" rel="stylesheet">
        <script type="text/javascript" src="inc/dist/js/tabulator.min.js"></script>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBfLlLtyUAh396hfJc9ZBYscXa_VUsTi6M&libraries=places&callback=initAutocomplete"
        async defer></script>
        <script src="../js/js.js"></script>
    </head>
    <body>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <img alt="Bootstrap Image Preview" src="../img/firma-correo.png" />
                    <h2>
                        Bienvenidos a Morriña
                    </h2>
                    <p>
                        Por favor, indica tu email
                    </p>

                    <form role="form">
                        <input id="email-hash" hidden value="<?php 
                            if(isset($_GET['email'])){
                                $valor = $_GET['email'];
                            }else{
                                $valor = "vacio";  
                            }
                            echo $valor;
                            ?>">
                        <div class="form-group">
                            <label for="email">
                                Email
                            </label>
                            <input type="email" class="form-control" id="email" />
                        </div>
                        <div class="form-group">

                            <label for="pass1">
                                Contraseña
                            </label>
                            <input type="password" class="form-control" id="pass1" />
                        </div>
                        <div class="form-group">

                            <label for="pass2">
                                Confirma la contraseña
                            </label>
                            <input type="password" class="form-control" id="pass2" />
                        </div>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary" id="boton-confirmarPass">
                        Aceptar
                    </button>
                </div>
                </form>
            </div>
        </div>
        <!-- EMERGENTES -->
        <div id="aviso"></div>
        <div id="mensaje"></div>
        <!-- PIE -->
        <div id="pie">
            <footer class="navbar navbar-expand-md navbar-dark fixed-bottom" style="background-color: #0099cc; font-family: 'Cabin', sans-serif; color: #ffffff;">
                <img src ="../img/LOGO.png" alt="Voluta" width="75">
            </footer>
        </div>
        <!-- SCRIPTs -->
        <script src="../js/generapass.js"></script>
    </body>
</html>
