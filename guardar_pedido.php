<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ================== CONEXIÓN A LA BASE DE DATOS ==================
$conexion = new mysqli("localhost", "root", "", "restaurante");
if ($conexion->connect_error) {
    echo json_encode(["success" => false, "error" => "Error de conexión: " . $conexion->connect_error]);
    exit;
}
$conexion->set_charset("utf8mb4"); // soporte completo para emojis y caracteres especiales

// ================== FUNCIÓN DE RESPUESTA RÁPIDA ==================
function respuesta($success, $msg = "", $id = null, $total = null) {
    echo json_encode(["success" => $success, "error" => $msg, "id" => $id, "total" => $total]);
    exit;
}

// ================== DATOS DEL FORMULARIO ==================
$nombre_cliente   = trim($_POST['nombre_cliente'] ?? '');
$telefono_cliente = trim($_POST['telefono_cliente'] ?? '');
$tipo_servicio    = $_POST['tipo_servicio'] ?? '';
$direccion        = trim($_POST['direccion_entrega'] ?? '');
$propina          = $_POST['propina'] ?? 0;
$metodo_pago      = $_POST['metodo_pago'] ?? '';
$carrito_json     = $_POST['carrito'] ?? '';

// ================== VALIDACIÓN ==================
if (!$nombre_cliente || !$telefono_cliente || !$tipo_servicio || !$metodo_pago) {
    respuesta(false, "Faltan datos obligatorios");
}

if (!preg_match('/^\d+$/', $telefono_cliente)) {
    respuesta(false, "Teléfono debe contener solo números");
}

if ($tipo_servicio === "Domicilio" && !$direccion) {
    respuesta(false, "Debe proporcionar una dirección para domicilio");
}

if (!is_numeric($propina) || floatval($propina) < 0) {
    respuesta(false, "La propina debe ser un número positivo");
}
$propina = floatval($propina);

// Sanitización de inputs
$nombre_cliente = htmlspecialchars($nombre_cliente, ENT_QUOTES, 'UTF-8');
$direccion = htmlspecialchars($direccion, ENT_QUOTES, 'UTF-8');

// ================== VALIDAR Y DECODE DEL CARRITO ==================
$carrito = json_decode($carrito_json, true);
if (json_last_error() !== JSON_ERROR_NONE || !is_array($carrito) || count($carrito) === 0) {
    respuesta(false, "Carrito vacío o JSON inválido");
}

// ================== CÁLCULO TOTAL ==================
$total = 0;
foreach ($carrito as $item) {
    if (!isset($item['id'], $item['nombre'], $item['precio'], $item['cantidad'])) {
        respuesta(false, "Producto incompleto en el carrito");
    }

    $id_producto = intval($item['id']);
    $nombre_producto = htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8');

    if (!is_numeric($item['precio']) || floatval($item['precio']) <= 0) {
        respuesta(false, "Precio inválido en producto: $nombre_producto");
    }
    if (!is_numeric($item['cantidad']) || intval($item['cantidad']) <= 0) {
        respuesta(false, "Cantidad inválida en producto: $nombre_producto");
    }

    $precio = floatval($item['precio']);
    $cantidad = intval($item['cantidad']);

    $total += $precio * $cantidad;
}
$total += $propina;

// ================== GUARDAR PEDIDO ==================
// Usamos valor por defecto de MySQL para fecha_pedido
$conexion->begin_transaction();

try {
    $stmt = $conexion->prepare("
        INSERT INTO pedidos (nombre_cliente, telefono_cliente, tipo_servicio, direccion_entrega, propina, metodo_pago, total)
        VALUES (?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "sssdss",
        $nombre_cliente,
        $telefono_cliente,
        $tipo_servicio,
        $direccion,
        $propina,
        $metodo_pago,
        $total
    );

    if (!$stmt->execute()) {
        throw new Exception("Error al guardar pedido: " . $stmt->error);
    }

    $id_pedido = $stmt->insert_id;

    // ================== GUARDAR DETALLE ==================
    $detalle_stmt = $conexion->prepare("
        INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio_unitario, subtotal)
        VALUES (?,?,?,?,?)
    ");

    foreach ($carrito as $item) {
        $id_producto = intval($item['id']);
        $nombre_producto = htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8');
        $precio = floatval($item['precio']);
        $cantidad = intval($item['cantidad']);
        $subtotal = $precio * $cantidad;

        $detalle_stmt->bind_param("iiddd", $id_pedido, $id_producto, $cantidad, $precio, $subtotal);

        if (!$detalle_stmt->execute()) {
            throw new Exception("Error al guardar detalle: " . $detalle_stmt->error);
        }
    }

    $conexion->commit();
    error_log("Pedido guardado exitosamente: ID $id_pedido, Total $total");

    respuesta(true, "", $id_pedido, $total);

} catch (Exception $e) {
    $conexion->rollback();
    respuesta(false, $e->getMessage());
}
?>
