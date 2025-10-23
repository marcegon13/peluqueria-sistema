<?php

require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Cajera','Oficina']);

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

// Búsqueda
$busqueda = $_GET['busqueda'] ?? '';
$sql = "SELECT c.*, e.nombre AS estilista_nombre, e.apellido AS estilista_apellido 
        FROM clientes c 
        LEFT JOIN estilistas e ON c.estilista_asignado = e.id 
        WHERE c.activo = 1";
if ($busqueda) {
    $sql .= " AND (c.nombre LIKE '%$busqueda%' OR c.apellido LIKE '%$busqueda%' OR c.telefono LIKE '%$busqueda%' OR c.email LIKE '%$busqueda%')";
}
$sql .= " ORDER BY c.id DESC";
$result = $conn->query($sql);
?>
<div class="container mt-4">
    <h2>Clientes</h2>
    <form class="mb-3" method="get">
        <div class="input-group">
            <input type="text" name="busqueda" class="form-control" placeholder="Buscar cliente..." value="<?= htmlspecialchars($busqueda) ?>">
            <button class="btn btn-secondary" type="submit">Buscar</button>
            <a href="nuevo.php" class="btn btn-primary">Nuevo Cliente</a>
        </div>
    </form>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Estilista</th>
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
                <td><?= htmlspecialchars($row['telefono']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['estilista_nombre'] . ' ' . $row['estilista_apellido']) ?></td>
                <td><?= $row['fecha_registro'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar cliente?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>