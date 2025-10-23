<?php
require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';
require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Cajera']);

// Obtener clientes y estilistas activos
$clientes = $conn->query("SELECT id, nombre, apellido FROM clientes WHERE activo = 1");
$estilistas = $conn->query("SELECT id, nombre, apellido FROM estilistas WHERE activo = 1");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'] ?? '';
    $estilista_id = $_POST['estilista_id'] ?? '';
    $servicio = $_POST['servicio'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $hora = $_POST['hora'] ?? '';

    if (!$cliente_id || !$estilista_id || !$servicio || !$fecha || !$hora) {
        $error = "Todos los campos son obligatorios.";
    } else {
        $stmt = $conn->prepare("INSERT INTO turnos (cliente_id, estilista_id, servicio, fecha, hora) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $cliente_id, $estilista_id, $servicio, $fecha, $hora);
        $stmt->execute();
        header("Location: listar.php");
        exit;
    }
}
?>
<div class="container mt-4">
    <h2>Nuevo Turno</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" id="formTurno">
        <div class="mb-3">
            <label class="form-label">Cliente *</label>
            <select name="cliente_id" class="form-select" required>
                <option value="">Seleccione...</option>
                <?php while($c = $clientes->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre'] . ' ' . $c['apellido']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Estilista *</label>
            <select name="estilista_id" class="form-select" required>
                <option value="">Seleccione...</option>
                <?php while($e = $estilistas->fetch_assoc()): ?>
                    <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nombre'] . ' ' . $e['apellido']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Servicio *</label>
            <input type="text" name="servicio" class="form-control" required placeholder="Corte, color, manicura, etc.">
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha *</label>
            <input type="date" name="fecha" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Hora *</label>
            <input type="time" name="hora" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<script>
document.getElementById('formTurno').addEventListener('submit', function(e) {
    var cliente = this.cliente_id.value;
    var estilista = this.estilista_id.value;
    var servicio = this.servicio.value.trim();
    var fecha = this.fecha.value;
    var hora = this.hora.value;
    if (!cliente || !estilista || !servicio || !fecha || !hora) {
        alert('Todos los campos son obligatorios.');
        e.preventDefault();
    }
});
</script>
<?php include '../../includes/footer.php'; ?>