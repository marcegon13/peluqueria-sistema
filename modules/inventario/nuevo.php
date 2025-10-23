<?php

include("../../config/db.php");
include("../../includes/header.php");
include("../../includes/navbar.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $proveedor = $_POST['proveedor'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("INSERT INTO productos (nombre, categoria, proveedor, precio_compra, precio_venta, stock) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("sssddi", $nombre, $categoria, $proveedor, $precio_compra, $precio_venta, $stock);
    $stmt->execute();

    header("Location: listar.php");
    exit;
}
?>

<div class="container mt-4">
  <h2>Nuevo Producto</h2>
  <form method="POST">
    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>
    <input type="text" name="categoria" class="form-control mb-2" placeholder="Categoría">
    <input type="text" name="proveedor" class="form-control mb-2" placeholder="Proveedor">
    <input type="number" name="precio_compra" step="0.01" class="form-control mb-2" placeholder="Precio Compra">
    <input type="number" name="precio_venta" step="0.01" class="form-control mb-2" placeholder="Precio Venta">
    <input type="number" name="stock" class="form-control mb-2" placeholder="Stock Inicial">
    <button type="submit" class="btn btn-success">Guardar</button>
  </form>
</div>

<?php include("../../includes/footer.php"); ?>