<?php
include("../../config/db.php");
include("../../includes/header.php");
include("../../includes/navbar.php");

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM productos WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $proveedor = $_POST['proveedor'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("UPDATE productos SET nombre=?, categoria=?, proveedor=?, precio_compra=?, precio_venta=?, stock=? WHERE id=?");
    $stmt->bind_param("sssddii", $nombre, $categoria, $proveedor, $precio_compra, $precio_venta, $stock, $id);
    $stmt->execute();

    header("Location: listar.php");
    exit;
}
?>

<div class="container mt-4">
  <h2>Editar Producto</h2>
  <form method="POST">
    <input type="text" name="nombre" value="<?= $product['nombre'] ?>" class="form-control mb-2" required>
    <input type="text" name="categoria" value="<?= $product['categoria'] ?>" class="form-control mb-2">
    <input type="text" name="proveedor" value="<?= $product['proveedor'] ?>" class="form-control mb-2">
    <input type="number" name="precio_compra" value="<?= $product['precio_compra'] ?>" step="0.01" class="form-control mb-2">
    <input type="number" name="precio_venta" value="<?= $product['precio_venta'] ?>" step="0.01" class="form-control mb-2">
    <input type="number" name="stock" value="<?= $product['stock'] ?>" class="form-control mb-2">
    <button type="submit" class="btn btn-primary">Actualizar</button>
  </form>
</div>

<?php include("../../includes/footer.php"); ?>