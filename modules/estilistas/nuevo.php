<?php

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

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
        $stmt = $conn->prepare("INSERT INTO estilistas (nombre, apellido, especialidad, telefono, email) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $apellido, $especialidad, $telefono, $email);
        $stmt->execute();
        header("Location: listar.php");
        exit;
    }
}
?>
<div class="container mt-4">
    <h2>Nuevo Estilista</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post" id="formEstilista">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Apellido *</label>
            <input type="text" name="apellido" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Especialidad</label>
            <input type="text" name="especialidad" class="form-control" placeholder="Corte, color, peinados, manicura, etc.">
        </div>
        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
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