<?php

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';
require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Cajera','Oficina']);

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

// Obtener cliente
$stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();

if (!$cliente) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Cliente no encontrado.</div></div>";
    include '../../includes/footer.php';
    exit;
}

// Obtener estilistas
$estilistas = $conn->query("SELECT id, nombre, apellido FROM estilistas");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $email = $_POST['email'] ?? '';
    $estilista = $_POST['estilista'] ?? null;

    if (!$nombre || !$apellido) {
        $error = "Nombre y apellido son obligatorios.";
    } else {
        $stmt = $conn->prepare("UPDATE clientes SET nombre=?, apellido=?, telefono=?, email=?, estilista_asignado=? WHERE id=?");
        $stmt->bind_param("ssssii", $nombre, $apellido, $telefono, $email, $estilista, $id);
        $stmt->execute();
        header("Location: listar.php");
        exit;
    }
}
?>
<div class="container mt-4">
    <h2>Editar Cliente</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" id="formCliente">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Apellido *</label>
            <input type="text" name="apellido" class="form-control" value="<?= htmlspecialchars($cliente['apellido']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($cliente['telefono']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($cliente['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Estilista asignado</label>
            <select name="estilista" class="form-select">
                <option value="">Sin asignar</option>
                <?php while($e = $estilistas->fetch_assoc()): ?>
                    <option value="<?= $e['id'] ?>" <?= $cliente['estilista_asignado'] == $e['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['nombre'] . ' ' . $e['apellido']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Guardar cambios</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<script>
document.getElementById('formCliente').addEventListener('submit', function(e) {
    var nombre = this.nombre.value.trim();
    var apellido = this.apellido.value.trim();
    if (!nombre || !apellido) {
        alert('Nombre y apellido son obligatorios.');
        e.preventDefault();
    }
});
</script>
<?php include '../../includes/footer.php'; ?>