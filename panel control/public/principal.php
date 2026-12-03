<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$titulo = 'Principal';
$vista = 'principal';

require '../html/plantilla.html.php';