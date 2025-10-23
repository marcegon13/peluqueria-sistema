<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../config/db.php';

// Filtros
$producto_id = $_GET['producto_id'] ?? '';
$fecha_ini = $_GET['fecha_ini'] ?? date('Y-m-01');
$fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');

// Productos para filtro
$productos = $conn->query("SELECT id, nombre FROM productos ORDER BY nombre");

// Consulta movimientos
$sql = "SELECT m.*, p.nombre FROM movimientos_inventario m JOIN productos p ON m.producto_id = p.id WHERE m.fecha BETWEEN ? AND ?";
$params = [$fecha_ini, $fecha_fin];
if ($producto_id) {
    $sql .= " AND m.producto_id = ?";
    $params[] = $producto_id;
}
$sql .= " ORDER BY m.fecha DESC";
$stmt = $conn->prepare($sql);
if ($producto_id) {
    $stmt->bind_param("ssi", $fecha_ini, $fecha_fin, $producto_id);
} else {
    $stmt->bind_param("ss", $fecha_ini, $fecha_fin);
}
$stmt->execute();
$res = $stmt->get_result();
?>
<div class="container mt-4">
    <h3>Movimientos de Inventario</h3>
    <form class="row mb-3" method="get">
        <div class="col-md-3">
            <label>Producto</label>
            <select name="producto_id" class="form-control">
                <option value="">Todos</option>
                <?php while ($p = $productos->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>" <?= $producto_id==$p['id']?'selected':'' ?>>
                        <?= htmlspecialchars($p['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Desde</label>
            <input type="date" name="fecha_ini" class="form-control" value="<?= $fecha_ini ?>">
        </div>
        <div class="col-md-3">
            <label>Hasta</label>
            <input type="date" name="fecha_fin" class="form-control" value="<?= $fecha_fin ?>">
        </div>
        <div class="col-md-3">
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-primary w-100">Filtrar</button>
        </div>
    </form>
    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Motivo</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($m = $res->fetch_assoc()): ?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($m['fecha'])) ?></td>
                <td><?= htmlspecialchars($m['nombre']) ?></td>
                <td>
                    <span class="badge <?= $m['tipo']=='entrada'?'bg-primary':'bg-warning' ?>">
                        <?= ucfirst($m['tipo']) ?>
                    </span>
                </td>
                <td><?= $m['cantidad'] ?></td>
                <td><?= htmlspecialchars($m['motivo']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once '../../includes/footer.php'; 
?>

