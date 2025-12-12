<?php
$host = "localhost";
$user = "root";     // Cambiar si tu MySQL tiene contraseña
$password = "";
$dbname = "restaurante";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
