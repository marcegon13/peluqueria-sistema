<?php

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: listar.php"); exit; }

$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cantidad = $_POST['cantidad'];
    $motivo = $_POST['motivo'];

    // Actualizar stock
    $conn->query("UPDATE productos SET stock = stock + $cantidad WHERE id = $id");

    // Registrar movimiento
    $stmt = $conn->prepare("INSERT INTO movimientos_inventario (producto_id, tipo, cantidad, motivo) VALUES (?, 'entrada', ?, ?)");
    $stmt->bind_param("iis", $id, $cantidad, $motivo);
    $stmt->execute();

    header("Location: listar.php");
    exit;
}
?>
<div class="container mt-4">
    <h3>Entrada de Producto: <?= htmlspecialchars($p['nombre']) ?></h3>
    <form method="post">
        <div class="row mb-2">
            <div class="col-md-3">
                <label>Cantidad</label>
                <input type="number" name="cantidad" class="form-control" min="1" required>
            </div>
            <div class="col-md-6">
                <label>Motivo</label>
                <input type="text" name="motivo" class="form-control" placeholder="Compra, ajuste, etc." required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Registrar Entrada</button>
    </form>
</div>
<?php require_once '../../includes/footer.php'; ?>