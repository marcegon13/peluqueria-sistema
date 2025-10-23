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
    $tipo_salida = $_POST['tipo_salida']; // venta o uso interno

    // Validar stock
    if ($cantidad > $p['stock']) {
        echo "<div class='alert alert-danger'>No hay suficiente stock disponible.</div>";
    } else {
        // Actualizar stock
        $conn->query("UPDATE productos SET stock = stock - $cantidad WHERE id = $id");

        // Registrar movimiento
        $stmt = $conn->prepare("INSERT INTO movimientos_inventario (producto_id, tipo, cantidad, motivo) VALUES (?, 'salida', ?, ?)");
        $stmt->bind_param("iis", $id, $cantidad, $motivo);
        $stmt->execute();

        // Si es venta, registrar en caja
        if ($tipo_salida == 'venta') {
            $monto = $p['precio_venta'] * $cantidad;
            $obs = "Venta producto: " . $p['nombre'];
            $conn->query("INSERT INTO caja (tipo, monto, forma_pago, fecha, observaciones) VALUES ('ingreso', $monto, 'efectivo', NOW(), '$obs')");
        }
        // Si es uso interno, podrías vincular con ordenes (requiere lógica adicional)

        header("Location: listar.php");
        exit;
    }
}
?>
<div class="container mt-4">
    <h3>Salida de Producto: <?= htmlspecialchars($p['nombre']) ?></h3>
    <form method="post">
        <div class="row mb-2">
            <div class="col-md-3">
                <label>Cantidad</label>
                <input type="number" name="cantidad" class="form-control" min="1" required>
            </div>
            <div class="col-md-6">
                <label>Motivo</label>
                <input type="text" name="motivo" class="form-control" placeholder="Venta, uso interno, etc." required>
            </div>
            <div class="col-md-3">
                <label>Tipo de salida</label>
                <select name="tipo_salida" class="form-control" required>
                    <option value="venta">Venta</option>
                    <option value="uso interno">Uso interno</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-warning">Registrar Salida</button>
    </form>
</div>
<?php require_once '../../includes/footer.php'; ?>