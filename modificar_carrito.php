modificar_carrito.php<?php
session_start();

$id = $_GET['id'];
$accion = $_GET['action'];

if (!isset($_SESSION['carrito'][$id])) {
    header("Location: carrito.php");
    exit;
}

switch ($accion) {
    case "mas":
        $_SESSION['carrito'][$id]['cantidad']++;
        break;

    case "menos":
        $_SESSION['carrito'][$id]['cantidad']--;
        if ($_SESSION['carrito'][$id]['cantidad'] <= 0) {
            unset($_SESSION['carrito'][$id]);
        }
        break;

    case "eliminar":
        unset($_SESSION['carrito'][$id]);
        break;
}

header("Location: carrito.php");
