<?php

require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Cajera']);

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM caja WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$mov = $stmt->get_result()->fetch_assoc();

if (!$mov) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Movimiento no encontrado.</div></div>";
    include '../../includes/footer.php';
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monto = floatval($_POST['monto'] ?? 0);
    $forma_pago = $_POST['forma_pago'] ?? '';
    $observaciones = $_POST['observaciones'] ?? '';

    if (!$forma_pago || $monto <= 0) {
        $error = "Forma de pago y monto mayor a 0 son obligatorios.";
    } else {
        $stmt = $conn->prepare("UPDATE caja SET monto=?, forma_pago=?, observaciones=? WHERE id=?");
        $stmt->bind_param("dssi", $monto, $forma_pago, $observaciones, $id);
        $stmt->execute();
        header("Location: listar.php");
        exit;
    }
}
?>
<div class="container mt-4">
    <h2>Editar Movimiento de Caja</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" id="formCaja">
        <div class="mb-3">
            <label class="form-label">Monto *</label>
            <input type="number" name="monto" class="form-control" min="0.01" step="0.01" value="<?= $mov['monto'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Forma de pago *</label>
            <select name="forma_pago" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="efectivo" <?= $mov['forma_pago']=='efectivo'?'selected':'' ?>>Efectivo</option>
                <option value="tarjeta" <?= $mov['forma_pago']=='tarjeta'?'selected':'' ?>>Tarjeta</option>
                <option value="billetera" <?= $mov['forma_pago']=='billetera'?'selected':'' ?>>Billetera</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Observaciones</label>
            <textarea name="observaciones" class="form-control"><?= htmlspecialchars($mov['observaciones']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Guardar cambios</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<script>
document.getElementById('formCaja').addEventListener('submit', function(e) {
    var monto = parseFloat(this.monto.value);
    var forma = this.forma_pago.value;
    if (!forma || isNaN(monto) || monto <= 0) {
        alert('Forma de pago y monto mayor a 0 son obligatorios.');
        e.preventDefault();
    }
});
</script>
<?php include '../../includes/footer.php'; ?>