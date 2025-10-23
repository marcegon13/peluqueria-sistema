<?php
require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Cajera','Estilista']);
require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

// Filtro de búsqueda
$busqueda = $_GET['busqueda'] ?? '';
$sql = "SELECT t.*, c.nombre AS cliente_nombre, c.apellido AS cliente_apellido, e.nombre AS estilista_nombre, e.apellido AS estilista_apellido
        FROM turnos t
        LEFT JOIN clientes c ON t.cliente_id = c.id
        LEFT JOIN estilistas e ON t.estilista_id = e.id
        WHERE t.activo = 1";
if ($busqueda) {
    $sql .= " AND (c.nombre LIKE '%$busqueda%' OR c.apellido LIKE '%$busqueda%' OR e.nombre LIKE '%$busqueda%' OR e.apellido LIKE '%$busqueda%' OR t.servicio LIKE '%$busqueda%' OR t.fecha LIKE '%$busqueda%')";
}
$sql .= " ORDER BY t.fecha DESC, t.hora DESC";
$result = $conn->query($sql);
?>
<div class="container mt-4">
    <h2>Turnos</h2>
    <form class="mb-3" method="get">
        <div class="input-group">
            <input type="text" name="busqueda" class="form-control" placeholder="Buscar por cliente, estilista, servicio o fecha..." value="<?= htmlspecialchars($busqueda) ?>">
            <button class="btn btn-secondary" type="submit">Buscar</button>
            <a href="nuevo.php" class="btn btn-primary">Nuevo Turno</a>
        </div>
    </form>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Estilista</th>
                <th>Servicio</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['cliente_nombre'] . ' ' . $row['cliente_apellido']) ?></td>
                <td><?= htmlspecialchars($row['estilista_nombre'] . ' ' . $row['estilista_apellido']) ?></td>
                <td><?= htmlspecialchars($row['servicio']) ?></td>
                <td><?= $row['fecha'] ?></td>
                <td><?= $row['hora'] ?></td>
                <td><?= $row['estado'] ?></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Cancelar turno?')">Cancelar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>