<?php
$conexion = new mysqli("localhost","root","","restaurante");
$conexion->set_charset("utf8");

// Consulta de productos disponibles
$query = "
  SELECT p.*, c.nombre_categoria
  FROM productos_menu p
  LEFT JOIN categorias_menu c ON p.id_categoria = c.id_categoria
  WHERE p.disponible = 1
";
$resultado = $conexion->query($query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Menú del Restaurante</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body{ background:#faf7f2; }
.menu-title{ text-align:center; margin:40px 0 20px; }
.menu-card{ background:white; border-radius:14px; overflow:hidden; box-shadow:0 4px 16px rgba(0,0,0,0.1); transition:.3s; }
.menu-card:hover{ transform:translateY(-5px); box-shadow:0 8px 24px rgba(0,0,0,0.18); }
.menu-card img{ width:100%; height:180px; object-fit:cover; }
.price-tag{ position:absolute; top:10px; right:10px; background:#000000cc; padding:5px 12px; color:white; border-radius:8px; font-weight:bold; }
.add-btn{ background:#e63946; border:none; color:white; padding:8px 14px; border-radius:6px; width:100%; }
.add-btn:hover{ background:#c62828; }
#cart-icon{ position:fixed; right:25px; bottom:25px; background:#e63946; color:white; padding:14px; border-radius:50%; font-size:24px; cursor:pointer; box-shadow:0 4px 16px rgba(0,0,0,0.3); transition:.2s; }
#cart-icon:hover{ transform:scale(1.1); }
#cart-panel{ position:fixed; right:-400px; top:0; width:350px; height:100vh; background:white; padding:20px; box-shadow:-4px 0 16px rgba(0,0,0,0.2); transition:.4s; overflow-y:auto; z-index:999; }
.cart-item{ display:flex; gap:10px; margin-bottom:15px; border-bottom:1px solid #ddd; padding-bottom:10px; align-items:center; }
.cart-item img{ width:60px; height:60px; border-radius:8px; object-fit:cover; }
.quantity-controls{ display:flex; align-items:center; gap:5px; }
.quantity-controls button{ width:30px; height:30px; border:none; background:#ddd; border-radius:4px; cursor:pointer; }
.quantity-controls button:hover{ background:#bbb; }
@media(max-width:576px){ #cart-panel{ width:100%; } }
</style>

</head>
<body>

<h1 class="menu-title">🍽 Nuestro Menú</h1>

<div class="container">
    <div class="row g-4">
<?php while($row = $resultado->fetch_assoc()): 
      $img = "imagenes_menu/".$row['imagen_url'];
      if(!file_exists($img)) $img = "https://via.placeholder.com/400x300?text=Sin+Imagen";
?>
<div class="col-md-4">
    <div class="menu-card position-relative">
        <img src="<?= $img ?>" alt="<?= htmlspecialchars($row['nombre_platillo']) ?>">
        <div class="price-tag">$<?= number_format($row['precio'],2) ?></div>
        <div class="p-3">
            <h4><?= $row['nombre_platillo'] ?></h4>
            <p class="text-muted"><?= $row['descripcion'] ?></p>
            <button 
                class="add-btn add-to-cart"
                data-id="<?= $row['id_producto'] ?>"
                data-nombre="<?= htmlspecialchars($row['nombre_platillo']) ?>"
                data-precio="<?= $row['precio'] ?>"
                data-imagen="<?= $img ?>"
            >
                <i class="bi bi-cart-plus"></i> Agregar
            </button>
        </div>
    </div>
</div>
<?php endwhile; ?>
    </div>
      </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ================== CARRITO ==================
let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

function guardarCarrito(){ localStorage.setItem("carrito", JSON.stringify(carrito)); }

function actualizarCarrito(){
    let cont = document.getElementById("cart-items");
    let total = 0;
    cont.innerHTML = "";
    carrito.forEach((item, i)=>{
        total += item.precio * item.cantidad;
        cont.innerHTML += `
        <div class="cart-item">
            <img src="${item.imagen}" alt="${item.nombre}">
            <div style="flex:1;">
                <b>${item.nombre}</b><br>
                $${(item.precio * item.cantidad).toFixed(2)}
                <div class="quantity-controls mt-2">
                    <button onclick="cambiarCantidad(${i}, -1)">-</button>
                    <span>${item.cantidad}</span>
                    <button onclick="cambiarCantidad(${i}, 1)">+</button>
                    <button onclick="eliminar(${i})" class="btn btn-sm btn-danger ms-2">Quitar</button>
                </div>
            </div>
        </div>`;
    });
    document.getElementById("cart-total").innerText = total.toFixed(2);
}

function cambiarCantidad(i, delta){
    carrito[i].cantidad += delta;
    if(carrito[i].cantidad <= 0){
        carrito.splice(i, 1);
    }
    guardarCarrito();
    actualizarCarrito();
}

function eliminar(i){
    carrito.splice(i,1);
    guardarCarrito();
    actualizarCarrito();
}

// Agregar al carrito
document.querySelectorAll(".add-to-cart").forEach(btn=>{
    btn.addEventListener("click", ()=>{
        let item = {
            id: parseInt(btn.dataset.id),
            nombre: btn.dataset.nombre,
            precio: parseFloat(btn.dataset.precio),
            imagen: btn.dataset.imagen,
            cantidad: 1
        };
        let existe = carrito.find(p => p.id === item.id);
        if(existe){ existe.cantidad++; } else { carrito.push(item); }
        guardarCarrito();
        actualizarCarrito();
        btn.innerHTML = "<i class='bi bi-check-circle'></i> Agregado";
        setTimeout(()=>{ btn.innerHTML = "<i class='bi bi-cart-plus'></i> Agregar"; },1200);
    });
});

// Mostrar panel carrito
const panel = document.getElementById("cart-panel");
document.getElementById("cart-icon").onclick = ()=>{ panel.style.right = (panel.style.right === "0px") ? "-400px" : "0px"; };
actualizarCarrito();

// ================== CHECKOUT ==================
function actualizarCheckout(){
    let cont = document.getElementById("checkout-items");
    let total = carrito.reduce((sum,item)=>sum + item.precio*item.cantidad,0);
    let propina = parseFloat(document.querySelector('input[name="propina"]').value) || 0;
    cont.innerHTML = "";
    carrito.forEach(item=>{
        cont.innerHTML += `<div class="d-flex justify-content-between border-bottom py-2">
            <strong>${item.nombre} (x${item.cantidad})</strong>
            <span>$${(item.precio * item.cantidad).toFixed(2)}</span>
        </div>`;
    });
    document.getElementById("checkout-total").value = (total + propina).toFixed(2);
}

document.querySelector(".checkout-btn").onclick = ()=>{
    if(carrito.length === 0){ alert("El carrito está vacío"); return; }
    actualizarCheckout();
    new bootstrap.Modal(document.getElementById("checkoutModal")).show();
};

// Mostrar dirección solo si es Domicilio
document.getElementById("servicioSelect").addEventListener("change", function(){
    document.getElementById("direccionBox").style.display =
        (this.value === "Domicilio") ? "block" : "none";
});

// Actualizar total al cambiar propina
document.querySelector('input[name="propina"]').addEventListener("input", actualizarCheckout);

// Enviar pedido
document.getElementById("btnConfirmarPedido").addEventListener("click", ()=>{
    if(carrito.length === 0){ alert("El carrito está vacío"); return; }
    let form = new FormData(document.getElementById("checkoutForm"));
    form.append("carrito", JSON.stringify(carrito));
    fetch("guardar_pedido.php", { method:"POST", body: form })
    .then(r => r.json())
    .then(resp =>{
        if(resp.success){
            alert("Pedido enviado correctamente. ID: " + resp.id);
            localStorage.removeItem("carrito");
            location.reload();
        } else { alert("Error: " + resp.error); }
    }).catch(()=> alert("Error al enviar el pedido"));
});
</script>

</body>
</html>
