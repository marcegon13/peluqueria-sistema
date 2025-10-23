<?php

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

session_start();
$usuario_id = $_SESSION['usuario_id'] ?? null; // Asegúrate de guardar usuario_id en el login

require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Cajera']);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $monto = floatval($_POST['monto'] ?? 0);
    $forma_pago = $_POST['forma_pago'] ?? '';
    $fecha = $_POST['fecha'] ?? date('Y-m-d');
    $observaciones = $_POST['observaciones'] ?? '';

    if (!$tipo || !$forma_pago || $monto <= 0) {
        $error = "Tipo, forma de pago y monto mayor a 0 son obligatorios.";
    } else {
        $stmt = $conn->prepare("INSERT INTO caja (tipo, monto, forma_pago, fecha, observaciones, usuario_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsssi", $tipo, $monto, $forma_pago, $fecha, $observaciones, $usuario_id);
        $stmt->execute();
        header("Location: listar.php");
        exit;
    }
}
?>
<div class="container mt-4">
    <h2>Nuevo Movimiento de Caja</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" id="formCaja">
        <div class="mb-3">
            <label class="form-label">Tipo *</label>
            <select name="tipo" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="ingreso">Ingreso</option>
                <option value="egreso">Egreso</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Monto *</label>
            <input type="number" name="monto" class="form-control" min="0.01" step="0.01" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Forma de pago *</label>
            <select name="forma_pago" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="efectivo">Efectivo</option>
                <option value="tarjeta">Tarjeta</option>
                <option value="billetera">Billetera</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha *</label>
            <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Observaciones</label>
            <textarea name="observaciones" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<script>
document.getElementById('formCaja').addEventListener('submit', function(e) {
    var tipo = this.tipo.value;
    var monto = parseFloat(this.monto.value);
    var forma = this.forma_pago.value;
    if (!tipo || !forma || isNaN(monto) || monto <= 0) {
        alert('Tipo, forma de pago y monto mayor a 0 son obligatorios.');
        e.preventDefault();
    }
});
</script>
<?php include '../../includes/footer.php'; ?>