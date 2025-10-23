<?php

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

$mes = $_GET['mes'] ?? date('m');
$anio = $_GET['anio'] ?? date('Y');

// Totales por tipo y forma de pago
$stmt = $conn->prepare("SELECT tipo, forma_pago, SUM(monto) AS total FROM caja WHERE MONTH(fecha) = ? AND YEAR(fecha) = ? AND activo = 1 GROUP BY tipo, forma_pago");
$stmt->bind_param("ii", $mes, $anio);
$stmt->execute();
$resumen = $stmt->get_result();

$ingresos = ['efectivo'=>0, 'tarjeta'=>0, 'billetera'=>0];
$egresos = 0;

while($row = $resumen->fetch_assoc()) {
    if($row['tipo'] == 'ingreso') {
        $ingresos[$row['forma_pago']] += $row['total'];
    } else {
        $egresos += $row['total'];
    }
}
$saldo = array_sum($ingresos) - $egresos;

// Producción por estilista
$stmt2 = $conn->prepare("SELECT e.nombre, e.apellido, SUM(c.monto) AS produccion
    FROM turnos t
    JOIN estilistas e ON t.estilista_id = e.id
    JOIN caja c ON c.usuario_id = e.id
    WHERE MONTH(c.fecha) = ? AND YEAR(c.fecha) = ? AND c.tipo = 'ingreso' AND c.activo = 1
    GROUP BY e.id");
$stmt2->bind_param("ii", $mes, $anio);
$stmt2->execute();
$produccion = $stmt2->get_result();

$labels = [];
$data = [];
while($prod = $produccion->fetch_assoc()) {
    $labels[] = $prod['nombre'] . ' ' . $prod['apellido'];
    $data[] = $prod['produccion'];
}
?>
<div class="container mt-4">
    <h2>Cierre Mensual</h2>
    <form class="mb-3 row" method="get">
        <div class="col-md-2">
            <select name="mes" class="form-select">
                <?php for($m=1;$m<=12;$m++): ?>
                    <option value="<?= $m ?>" <?= $mes==$m?'selected':'' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" name="anio" class="form-control" value="<?= $anio ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-secondary" type="submit">Ver</button>
        </div>
    </form>
    <div class="row mb-3">
        <div class="col-md-3"><strong>Ingresos Efectivo:</strong> $<?= number_format($ingresos['efectivo'],2) ?></div>
        <div class="col-md-3"><strong>Ingresos Tarjeta:</strong> $<?= number_format($ingresos['tarjeta'],2) ?></div>
        <div class="col-md-3"><strong>Ingresos Billetera:</strong> $<?= number_format($ingresos['billetera'],2) ?></div>
        <div class="col-md-3"><strong>Egresos:</strong> $<?= number_format($egresos,2) ?></div>
    </div>
    <div class="mb-3"><strong>Saldo Final:</strong> $<?= number_format($saldo,2) ?></div>
    <h5>Producción por Estilista</h5>
    <canvas id="graficoBarras" height="100"></canvas>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxBarras = document.getElementById('graficoBarras').getContext('2d');
new Chart(ctxBarras, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Producción',
            data: <?= json_encode($data) ?>,
            backgroundColor: '#4e73df'
        }]
    }
});
</script>
<?php include '../../includes/footer.php'; ?>