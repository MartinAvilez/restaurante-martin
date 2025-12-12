<?php
// Conexión a la BD
$conexion = new mysqli("localhost", "root", "", "restaurante");

// Verifica conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Validar que los datos vengan del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre_cliente'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $fecha = $_POST['fecha_reserva'];
    $hora = $_POST['hora_reserva'];
    $personas = $_POST['numero_personas'];
    $ocasion = isset($_POST['ocasion_especial']) ? $_POST['ocasion_especial'] : NULL;
    $solicitudes = isset($_POST['solicitudes_especiales']) ? $_POST['solicitudes_especiales'] : NULL;

    // No asignamos mesa desde el cliente → se elige después en admin
    $id_mesa = "NULL";  

    // Estatus inicial por defecto
    $status = "Pendiente";

    // Query para insertar datos
    $sql = "INSERT INTO reservas (
                nombre_cliente, telefono, email, numero_personas,
                fecha_reserva, hora_reserva, id_mesa,
                ocasion_especial, solicitudes_especiales, status
            ) VALUES (
                '$nombre', '$telefono', '$email', '$personas',
                '$fecha', '$hora', $id_mesa,
                '$ocasion', '$solicitudes', '$status'
            )";

    if ($conexion->query($sql) === TRUE) {
        echo "<script>
                alert('¡Reservación enviada con éxito! Nos pondremos en contacto para confirmar.');
                window.location.href='reservar.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al registrar reserva: " . $conexion->error . "');
                window.location.href='reservar.php';
              </script>";
    }

    $conexion->close();
} else {
    echo "Acceso no válido.";
}
?>
