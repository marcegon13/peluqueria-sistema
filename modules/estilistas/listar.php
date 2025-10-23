<?php

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

// Búsqueda
$busqueda = $_GET['busqueda'] ?? '';
$sql = "SELECT * FROM estilistas WHERE activo = 1";
if ($busqueda) {
    $sql .= " AND (nombre LIKE '%$busqueda%' OR apellido LIKE '%$busqueda%' OR especialidad LIKE '%$busqueda%' OR telefono LIKE '%$busqueda%' OR email LIKE '%$busqueda%')";
}
$sql .= " ORDER BY id DESC";
$result = $conn->query($sql);
?>
<div class="container mt-4">
    <h2>Estilistas</h2>
    <form class="mb-3" method="get">
        <div class="input-group">
            <input type="text" name="busqueda" class="form-control" placeholder="Buscar estilista..." value="<?= htmlspecialchars($busqueda) ?>">
            <button class="btn btn-secondary" type="submit">Buscar</button>
            <a href="nuevo.php" class="btn btn-primary">Nuevo Estilista</a>
        </div>
    </form>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Especialidad</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Fecha registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['apellido']) ?></td>
                <td><?= htmlspecialchars($row['especialidad']) ?></td>
                <td><?= htmlspecialchars($row['telefono']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= $row['fecha_registro'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar estilista?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>