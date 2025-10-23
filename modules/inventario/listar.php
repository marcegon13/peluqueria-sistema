<?php

include("../../config/db.php");
include("../../includes/header.php");
include("../../includes/navbar.php");

$result = $conn->query("SELECT * FROM productos ORDER BY nombre");
?>

<div class="container mt-4">
  <h2>Listado de Productos</h2>
  <a href="nuevo.php" class="btn btn-success mb-3">Nuevo Producto</a>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Proveedor</th>
        <th>Precio Compra</th>
        <th>Precio Venta</th>
        <th>Stock</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['categoria'] ?></td>
        <td><?= $row['proveedor'] ?></td>
        <td><?= $row['precio_compra'] ?></td>
        <td><?= $row['precio_venta'] ?></td>
        <td><?= $row['stock'] ?></td>
        <td>
          <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include("../../includes/footer.php"); ?>