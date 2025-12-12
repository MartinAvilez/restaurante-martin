<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "restaurante");

if ($conexion->connect_error) {
    die("Error: " . $conexion->connect_error);
}

$nombre = $_POST["nombre"];
$telefono = $_POST["telefono"];
$hora = $_POST["hora"];
$notas = $_POST["notas"] ?? "";

// Guarda pedido principal
$sql = "INSERT INTO pedidos (nombre_cliente, telefono, hora_recoleccion, notas, fecha) 
        VALUES ('$nombre', '$telefono', '$hora', '$notas', NOW())";
$conexion->query($sql);

$id_pedido = $conexion->insert_id;

// Guarda cada producto del carrito
foreach ($_SESSION["carrito"] as $item) {
    $id_producto = $item["id"];
    $cantidad = $item["cantidad"];

    $conexion->query("INSERT INTO pedidos_detalle (id_pedido, id_producto, cantidad)
                      VALUES ($id_pedido, $id_producto, $cantidad)");
}

// Limpia el carrito
unset($_SESSION["carrito"]);

echo "OK";
?>
