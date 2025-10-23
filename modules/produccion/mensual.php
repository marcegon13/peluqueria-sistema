<?php
require_once __DIR__ . "/../usuarios/auth.php";
require_login();
require_role(["Administrador","Estilista","Oficina"]);
?>

<?php

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';
$mes = $_GET['mes'] ?? date('m');
$anio = $_GET['anio'] ?? date('Y');
// Consulta producción mensual
$stmt = $conn->prepare("SELECT e.id, e.nombre, e.apellido, SUM(c.monto) AS produccion
    FROM turnos t
    JOIN estilistas e ON t.estilista_id = e.id
    JOIN caja c ON c.usuario_id = e.id
    WHERE MONTH(t.fecha) = ? AND YEAR(t.fecha) = ? AND c.activo = 1
    GROUP BY e.id");
$stmt->bind_param("ii", $mes, $anio);
$stmt->execute();
$result = $stmt->get_result();
$labels = [];
$data = [];
$total = 0;
$rows = [];
foreach($result as $row) {
    $rows[] = $row;
    $labels[] = $row['nombre'] . ' ' . $row['apellido'];
    $data[] = $row['produccion'];
    $total += $row['produccion'];
}
?>
<div class="container mt-4">
    <h2>Producción Mensual</h2>
    <form class="mb-3 row" method="get">
        <div class="col-md-2">
            <select name="mes" class="form-select">
                <?php for($m=1;$m<=12;$m++): ?>
                    <option value="<?= $m ?>" <?= $mes==$m?'selected':'' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                <?php endfor; ?>
            </select>
        </div>
            <input type="number" name="anio" class="form-control" value="<?= $anio ?>">
            <button class="btn btn-secondary" type="submit">Ver</button>
    </form>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Estilista/Manicura</th>
                <th>Producción ($)</th>
                <th>% Estilista</th>
                <th>% Peluquería</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($rows as $r): 
            $porc_estilista = $r['produccion'] * 0.5;
            $porc_peluqueria = $r['produccion'] * 0.5;
        ?>
                <td><?= htmlspecialchars($r['nombre'] . ' ' . $r['apellido']) ?></td>
                <td>$<?= number_format($r['produccion'],2) ?></td>
                <td>$<?= number_format($porc_estilista,2) ?></td>
                <td>$<?= number_format($porc_peluqueria,2) ?></td>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
                <th>Total General</th>
                <th>$<?= number_format($total,2) ?></th>
                <th colspan="2"></th>
        </tfoot>
    </table>
    <h5>Gráfico de Producción Mensual</h5>
    <canvas id="graficoMensual" height="100"></canvas>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxMensual = document.getElementById('graficoMensual').getContext('2d');
new Chart(ctxMensual, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Producción',
            data: <?= json_encode($data) ?>,
            backgroundColor: '#1cc88a'
        }]
    }
});
</script>
<?php include '../../includes/footer.php'; ?>
