<?php

require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Cajera']);

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

// Filtros
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$tipo = $_GET['tipo'] ?? '';

$sql = "SELECT c.*, u.nombre AS usuario_nombre FROM caja c LEFT JOIN usuarios u ON c.usuario_id = u.id WHERE c.activo = 1 AND c.fecha = ?";
$params = [$fecha];
$types = "s";
if ($tipo) {
    $sql .= " AND c.tipo = ?";
    $params[] = $tipo;
    $types .= "s";
}
$sql .= " ORDER BY c.id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="container mt-4">
    <h2>Caja y Finanzas</h2>
    <form class="mb-3 row" method="get">
        <div class="col-md-3">
            <input type="date" name="fecha" class="form-control" value="<?= htmlspecialchars($fecha) ?>">
        </div>
        <div class="col-md-3">
            <select name="tipo" class="form-select">
                <option value="">Todos</option>
                <option value="ingreso" <?= $tipo == 'ingreso' ? 'selected' : '' ?>>Ingreso</option>
                <option value="egreso" <?= $tipo == 'egreso' ? 'selected' : '' ?>>Egreso</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-secondary" type="submit">Filtrar</button>
            <a href="nuevo.php" class="btn btn-primary">Nuevo Movimiento</a>
        </div>
    </form>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Monto</th>
                <th>Forma de pago</th>
                <th>Fecha</th>
                <th>Observaciones</th>
                <th>Usuario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= ucfirst($row['tipo']) ?></td>
                <td>$<?= number_format($row['monto'],2) ?></td>
                <td><?= ucfirst($row['forma_pago']) ?></td>
                <td><?= $row['fecha'] ?></td>
                <td><?= htmlspecialchars($row['observaciones']) ?></td>
                <td><?= htmlspecialchars($row['usuario_nombre']) ?></td>
                <td>
                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar movimiento?')">Eliminar</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>