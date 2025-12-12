<?php
session_start();

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

echo json_encode([
    "items" => array_values($_SESSION["carrito"])
]);
?>
