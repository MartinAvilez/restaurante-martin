<?php
session_start();

$id = $_POST["id"];
$nombre = $_POST["nombre"];
$precio = floatval($_POST["precio"]);
$imagen = $_POST["imagen"];

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

if (!isset($_SESSION["carrito"][$id])) {
    $_SESSION["carrito"][$id] = [
        "id" => $id,
        "nombre" => $nombre,
        "precio" => $precio,
        "imagen" => $imagen,
        "cantidad" => 1
    ];
} else {
    $_SESSION["carrito"][$id]["cantidad"]++;
}

echo json_encode([
    "ok" => true,
    "total_items" => count($_SESSION["carrito"])
]);
?>
