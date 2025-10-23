<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../config/db.php';

// Filtro por fecha (por defecto hoy)
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$stmt = $conn->prepare("
    SELECT o.*, c.nombre AS cliente, e.nombre AS estilista
    FROM ordenes o
    JOIN clientes c ON o.cliente_id = c.id
    JOIN estilistas e ON o.estilista_id = e.id
    WHERE o.fecha = ?
    ORDER BY o.estado DESC, o.fecha_registro DESC
");
$stmt->bind_param("s", $fecha);
$stmt->execute();
$res = $stmt->get_result();
?>
<div class="container mt-4">
    <h3>Órdenes del día (<?= date('d/m/Y', strtotime($fecha)) ?>)</h3>
    <form class="mb-3" method="get">
        <input type="date" name="fecha" value="<?= $fecha ?>" class="form-control" style="max-width:200px;display:inline-block;">
        <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
        <a href="nueva.php" class="btn btn-success btn-sm">Nueva Orden</a>
    </form>
    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Estilista</th>
                <th>Estado</th>
                <th>Observaciones</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['cliente']) ?></td>
                <td><?= htmlspecialchars($row['estilista']) ?></td>
                <td>
                    <span class="badge <?= $row['estado']=='abierta'?'bg-warning':'bg-success' ?>">
                        <?= ucfirst($row['estado']) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($row['observaciones']) ?></td>
                <td>
                    <?php if ($row['estado']=='abierta'): ?>
                        <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">Editar</a>
                        <a href="cerrar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Cerrar esta orden?');">Cerrar</a>
                    <?php else: ?>
                        <span class="text-muted">Cerrada</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once '../../includes/footer.php'; ?>