<?php
session_start();
$carrito = $_SESSION["carrito"] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1 class="title">Checkout</h1>

<a href="menu.php" class="back-btn">← Seguir comprando</a>

<div class="checkout-container">

<?php if(empty($carrito)): ?>
    <p>No hay productos en el carrito.</p>

<?php else: ?>
    <?php foreach($carrito as $index => $item): 
        $total += $item["precio"];
    ?>
        <div class="checkout-item">
            <img src="<?= $item['imagen'] ?>" class="thumb">
            <div>
                <h4><?= $item['nombre'] ?></h4>
                <p>$<?= number_format($item['precio'],2) ?></p>
            </div>

            <a href="eliminar_item.php?i=<?= $index ?>" class="delete">🗑</a>
        </div>
    <?php endforeach; ?>

    <h2>Total: $<?= number_format($total,2) ?></h2>

    <a href="vaciar_carrito.php" class="btn-danger">Vaciar carrito</a>
    <a href="#" class="btn-success">Finalizar pedido</a>
<?php endif; ?>

</div>

</body>
</html>
