<?php
    session_start();
if (isset($_REQUEST['usuario']) && isset($_REQUEST['contrasenia'])) {
    if ($_REQUEST['usuario'] != "" && $_REQUEST['contrasenia'] != "") {
        $usuarioInsertado = $_REQUEST['usuario']; 
        $password = $_REQUEST['contrasenia']; 
        
        include("../conexion/conexion.inc.php");

        $con= mysqli_connect($servidor, $usuario, $contraseña, $basededatos);$con->set_charset("utf8");

        if (!$con) {
            die('Error de Conexión (' . $con->connect_errno . ') '. $con->connect_error);
        } else {
            $password = md5($password);
            $sqlUsuario = "SELECT email FROM usuarios WHERE email = '$usuarioInsertado'";
            $sqlContrasenia = "SELECT pass FROM usuarios WHERE pass = '$password'";
            $resultadoUsuario = $con->query($sqlUsuario);
            $resultadoPass = $con->query($sqlContrasenia);

            if ($resultadoUsuario->num_rows > 0 && $resultadoPass->num_rows > 0) {
                
                $sqlRol = "SELECT rol FROM usuarios WHERE email = '$usuarioInsertado'";
                $resultadoRol = $con->query($sqlRol);

                if ($resultadoRol->num_rows > 0) {
                    while ($row = $resultadoRol->fetch_assoc()){
                        if ($row['rol'] == "Inquilino"){
                            $sqlEmail = "SELECT id FROM usuarios WHERE email = '".$usuarioInsertado."'";
                            $resultadoEmail = $con->query($sqlEmail);

                            if ($resultadoEmail->num_rows > 0) {
                                while ($row = $resultadoEmail->fetch_assoc()) {
                                    $idUsuario = $row['id'];
                                    $sqlInquilino = "SELECT id FROM inquilinos WHERE idUsuario = '" .$idUsuario. "'";
                                    $resultadoInquilino = $con->query($sqlInquilino);
                                    if ($resultadoInquilino->num_rows > 0) {
                                        while ($row = $resultadoInquilino->fetch_assoc()) {
                                            $_SESSION['inquilinoIntroducido'] = $row['id'];
                                            header('Location: ../front/rolInquilino/index.html');
                                        }
                                    }
                                }
                            }
                        } else if ($row['rol'] == "Propietario") {
                            $sqlIdUsuario = "SELECT id FROM usuarios WHERE email = '".$usuarioInsertado."'";
                            $resultadoIdUsuario = $con->query($sqlIdUsuario);

                            if ($resultadoIdUsuario->num_rows > 0) {
                                while ($row = $resultadoIdUsuario->fetch_assoc()) {
                                    $idUsuario = $row['id'];
                                    $sqlPropietario = "SELECT id FROM propietarios WHERE idUsuario = '" .$idUsuario. "'";
                                    $resultadoPropietario = $con->query($sqlPropietario);
                                    if ($resultadoPropietario->num_rows > 0) {
                                        while ($row = $resultadoPropietario->fetch_assoc()) {
                                            $_SESSION['propietarioIntroducido'] = $row['id'];
                                            header('Location: ../front/rolPropietario/index.html');
                                        }
                                    }
                                }
                            }
                        } else {
                            $_SESSION['adminIntroducido'] = $usuarioInsertado;
                            header('Location: ../front/rolAdministrador/index.html');
                        }
                    }
                }
            } else {
                if ($resultadoUsuario->num_rows <= 0) {
                    echo "El usuario no existe<br>";
                } else if ($resultadoPass->num_rows <= 0) {
                    echo "La contraseña no es correcta<br>";
                }
                echo "<a href = '../index.html'>Inicio</a>";
                mysqli_close($con);
            }
        }
    } else {
        if ($_REQUEST['usuario'] == "") {
            echo "No se ha introducido ningún usuario<br>";
        } else if ($_REQUEST['contrasenia'] == "") {
            echo "No se ha introducido ninguna contraseña<br>";
        }
        echo "<a href='../index.php'>Volver al inicio</a>";
    }
}