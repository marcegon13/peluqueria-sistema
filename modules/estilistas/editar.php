<?php

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

// Obtener estilista
$stmt = $conn->prepare("SELECT * FROM estilistas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$estilista = $stmt->get_result()->fetch_assoc();

if (!$estilista) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Estilista no encontrado.</div></div>";
    include '../../includes/footer.php';
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $especialidad = $_POST['especialidad'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $email = $_POST['email'] ?? '';

    if (!$nombre || !$apellido) {
        $error = "Nombre y apellido son obligatorios.";
    } else {
        $stmt = $conn->prepare("UPDATE estilistas SET nombre=?, apellido=?, especialidad=?, telefono=?, email=? WHERE id=?");
        $stmt->bind_param("sssssi", $nombre, $apellido, $especialidad, $telefono, $email, $id);
        $stmt->execute();
        header("Location: listar.php");
        exit;
    }
}
?>
<div class="container mt-4">
    <h2>Editar Estilista</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" id="formEstilista">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($estilista['nombre']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Apellido *</label>
            <input type="text" name="apellido" class="form-control" value="<?= htmlspecialchars($estilista['apellido']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Especialidad</label>
            <input type="text" name="especialidad" class="form-control" value="<?= htmlspecialchars($estilista['especialidad']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($estilista['telefono']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($estilista['email']) ?>">
        </div>
        <button type="submit" class="btn btn-success">Guardar cambios</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
<script>
document.getElementById('formEstilista').addEventListener('submit', function(e) {
    var nombre = this.nombre.value.trim();
    var apellido = this.apellido.value.trim();
    if (!nombre || !apellido) {
        alert('Nombre y apellido son obligatorios.');
        e.preventDefault();
    }
});
</script>
<?php include '../../includes/footer.php'; ?>