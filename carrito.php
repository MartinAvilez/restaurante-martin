<?php
session_start();

$carrito = $_SESSION['carrito'] ?? [];
$total = 0;
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Carrito de Compras</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<header>
  <a href="index.php"><img src="imagenes/logo.png" width="150"></a>
</header>

<div class="container mt-5">

<h2 class="mb-4">🛒 Carrito de Compras</h2>

<?php if (empty($carrito)): ?>

<div class="alert alert-warning">
  Tu carrito está vacío.
</div>

<a href="menu.php" class="btn btn-dark">Ir al menú</a>

<?php else: ?>

<table class="table table-bordered text-center">
  <thead class="table-dark">
    <tr>
      <th>Imagen</th>
      <th>Platillo</th>
      <th>Cantidad</th>
      <th>Precio</th>
      <th>Total</th>
      <th>Acción</th>
    </tr>
  </thead>

  <tbody>
    <?php foreach ($carrito as $id => $item): 
      $total += $item['precio'] * $item['cantidad'];
    ?>
    <tr>
      <td><img src="<?= $item['imagen'] ?>" width="70"></td>
      <td><?= $item['nombre'] ?></td>

      <!-- CANTIDAD -->
      <td>
        <a href="modificar_carrito.php?id=<?= $id ?>&action=menos" class="btn btn-sm btn-secondary">-</a>
        <strong><?= $item['cantidad'] ?></strong>
        <a href="modificar_carrito.php?id=<?= $id ?>&action=mas" class="btn btn-sm btn-secondary">+</a>
      </td>

      <td>$<?= number_format($item['precio'],2) ?></td>
      <td>$<?= number_format($item['precio'] * $item['cantidad'],2) ?></td>

      <td>
        <a href="modificar_carrito.php?id=<?= $id ?>&action=eliminar" class="btn btn-danger btn-sm">
            <i class="bi bi-trash"></i>
        </a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<div class="text-end">
  <h3>Total: <strong>$<?= number_format($total,2) ?></strong></h3>
</div>

<div class="d-flex justify-content-between mt-4">
  <a href="menu.php" class="btn btn-secondary">Seguir comprando</a>
  <a href="vaciar_carrito.php" class="btn btn-danger">Vaciar carrito</a>
  <a href="checkout.php" class="btn btn-success">Finalizar pedido</a>
</div>

<?php endif; ?>

</div>

</body>
</html>
