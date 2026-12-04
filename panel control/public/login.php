<?php
session_start();

if ($_POST['usuario'] == 'pepe' && $_POST['password'] == '1234') {
    // Guardamos el usuario en la sesión
    $_SESSION['usuario'] = $_POST['usuario'];
    // Guardamos la hora actual en la sesión
    date_default_timezone_set('Europe/Madrid');
    $_SESSION['ultimo_login'] = date('H:i');
    // Reenviamos a principal.php
    header('Location: principal.php');
} else {
    $_SESSION['mensaje'] = 'El usuario y/o la contraseña no son correctos';
    header('Location: index.php');
}
