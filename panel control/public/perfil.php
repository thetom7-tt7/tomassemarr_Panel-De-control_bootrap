<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$titulo = 'Perfil';
$vista = 'perfil';

require '../html/plantilla.html.php';