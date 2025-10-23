<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: listar.php"); exit; }

// Obtener orden y detalles
$stmt = $conn->prepare("SELECT * FROM ordenes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$orden = $stmt->get_result()->fetch_assoc();

$clientes = $conn->query("SELECT id, nombre FROM clientes ORDER BY nombre");
$estilistas = $conn->query("SELECT id, nombre FROM estilistas ORDER BY nombre");
$detalles = $conn->query("SELECT * FROM orden_detalles WHERE orden_id = $id");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = $_POST['cliente_id'];
    $estilista_id = $_POST['estilista_id'];
    $fecha = $_POST['fecha'];
    $observaciones = $_POST['observaciones'];
    $trabajos = $_POST['trabajo'];
    $precios = $_POST['precio'];

    // Actualizar orden
    $stmt = $conn->prepare("UPDATE ordenes SET cliente_id=?, estilista_id=?, fecha=?, observaciones=? WHERE id=?");
    $stmt->bind_param("iissi", $cliente_id, $estilista_id, $fecha, $observaciones, $id);
    $stmt->execute();

    // Eliminar detalles previos y volver a insertar
    $conn->query("DELETE FROM orden_detalles WHERE orden_id = $id");
    foreach ($trabajos as $i => $trabajo) {
        if ($trabajo && $precios[$i] > 0) {
            $stmt2 = $conn->prepare("INSERT INTO orden_detalles (orden_id, trabajo, precio) VALUES (?, ?, ?)");
            $stmt2->bind_param("isd", $id, $trabajo, $precios[$i]);
            $stmt2->execute();
        }
    }
    header("Location: listar.php");
    exit;
}
?>
<div class="container mt-4">
    <h3>Editar Orden #<?= $id ?></h3>
    <form method="post">
        <div class="row mb-2">
            <div class="col-md-4">
                <label>Cliente</label>
                <select name="cliente_id" class="form-control" required>
                    <?php while ($c = $clientes->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>" <?= $c['id']==$orden['cliente_id']?'selected':'' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label>Estilista</label>
                <select name="estilista_id" class="form-control" required>
                    <?php while ($e = $estilistas->fetch_assoc()): ?>
                        <option value="<?= $e['id'] ?>" <?= $e['id']==$orden['estilista_id']?'selected':'' ?>>
                            <?= htmlspecialchars($e['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label>Fecha</label>
                <input type="date" name="fecha" class="form-control" value="<?= $orden['fecha'] ?>" required>
            </div>
        </div>
        <div class="mb-2">
            <label>Observaciones</label>
            <textarea name="observaciones" class="form-control"><?= htmlspecialchars($orden['observaciones']) ?></textarea>
        </div>
        <h5>Trabajos a realizar</h5>
        <div id="trabajos">
            <?php while ($d = $detalles->fetch_assoc()): ?>
            <div class="row mb-2">
                <div class="col-md-6">
                    <input type="text" name="trabajo[]" class="form-control" value="<?= htmlspecialchars($d['trabajo']) ?>" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="precio[]" class="form-control" value="<?= $d['precio'] ?>" min="0" step="0.01" required>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-danger" onclick="this.parentNode.parentNode.remove()">Quitar</button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <button type="button" class="btn btn-secondary mb-2" onclick="agregarTrabajo()">Agregar trabajo</button>
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
    </form>
</div>
<script>
function agregarTrabajo() {
    let html = `<div class="row mb-2">
        <div class="col-md-6">
            <input type="text" name="trabajo[]" class="form-control" placeholder="Trabajo" required>
        </div>
        <div class="col-md-3">
            <input type="number" name="precio[]" class="form-control" placeholder="Precio" min="0" step="0.01" required>
        </div>
        <div class="col-md-3">
            <button type="button" class="btn btn-danger" onclick="this.parentNode.parentNode.remove()">Quitar</button>
        </div>
    </div>`;
    document.getElementById('trabajos').insertAdjacentHTML('beforeend', html);
}
</script>
<?php require_once '../../includes/footer.php'; ?>