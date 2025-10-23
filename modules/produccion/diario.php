<?php
require_once __DIR__ . "/../usuarios/auth.php";
require_login();
require_role(["Administrador","Estilista","Oficina"]);
?>

<?php

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';
$fecha = $_GET['fecha'] ?? date('Y-m-d');
// Consulta producción diaria por estilista
$sql = "SELECT e.id, e.nombre, e.apellido, COUNT(t.id) AS servicios, IFNULL(SUM(c.monto),0) AS produccion
    FROM estilistas e
    LEFT JOIN turnos t ON t.estilista_id = e.id AND t.fecha = ?
    LEFT JOIN caja c ON c.usuario_id = e.id AND DATE(c.fecha) = ?
    GROUP BY e.id
    ORDER BY produccion DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $fecha, $fecha);
$stmt->execute();
$result = $stmt->get_result();
$labels = [];
$data = [];
$rows = [];
$total = 0;
while ($r = $result->fetch_assoc()) {
    $rows[] = $r;
    $labels[] = $r['nombre'] . ' ' . $r['apellido'];
    $data[] = (float)$r['produccion'];
    $total += (float)$r['produccion'];
}
?>
<div class="container mt-4">
    <h2>Producción Diaria</h2>
    <form class="mb-3" method="get">
        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>" class="form-control d-inline-block" style="width:180px">
        <button class="btn btn-secondary" type="submit">Ver</button>
    </form>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Estilista/Manicura</th>
                <th>Servicios</th>
                <th>Producción ($)</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
                <td><?= htmlspecialchars($r['nombre'] . ' ' . $r['apellido']) ?></td>
                <td><?= (int)$r['servicios'] ?></td>
                <td>$<?= number_format((float)$r['produccion'], 2) ?></td>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
                <th colspan="2">Total General</th>
                <th>$<?= number_format($total, 2) ?></th>
        </tfoot>
    </table>
    <h5>Gráfico de Producción</h5>
    <canvas id="graficoDiario" height="100"></canvas>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labelsDiario = <?= json_encode($labels) ?>;
const dataDiario = <?= json_encode($data) ?>;
const ctxD = document.getElementById('graficoDiario').getContext('2d');
new Chart(ctxD, {
    type: 'bar',
    data: {
        labels: labelsDiario,
        datasets: [{
            label: 'Producción ($)',
            data: dataDiario,
            backgroundColor: '#4e73df'
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>
<?php include '../../includes/footer.php'; ?>
