<?php

require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';

$fecha = $_GET['fecha'] ?? date('Y-m-d');

// Totales por tipo y forma de pago
$stmt = $conn->prepare("SELECT tipo, forma_pago, SUM(monto) AS total FROM caja WHERE fecha = ? AND activo = 1 GROUP BY tipo, forma_pago");
$stmt->bind_param("s", $fecha);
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

// Movimientos del día
$stmt2 = $conn->prepare("SELECT * FROM caja WHERE fecha = ? AND activo = 1 ORDER BY id DESC");
$stmt2->bind_param("s", $fecha);
$stmt2->execute();
$movimientos = $stmt2->get_result();
?>
<div class="container mt-4">
    <h2>Cierre Diario</h2>
    <form class="mb-3" method="get">
        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>">
        <button class="btn btn-secondary" type="submit">Ver</button>
    </form>
    <!-- Botones de exportar -->
    <div class="mb-3">
        <a href="exportar_pdf.php?tipo=diario&fecha=<?= $fecha ?>" class="btn btn-danger">Exportar PDF</a>
        <a href="exportar_excel.php?tipo=diario&fecha=<?= $fecha ?>" class="btn btn-success">Exportar Excel</a>
    </div>
    <div class="row mb-3">
        <div class="col-md-3"><strong>Ingresos Efectivo:</strong> $<?= number_format($ingresos['efectivo'],2) ?></div>
        <div class="col-md-3"><strong>Ingresos Tarjeta:</strong> $<?= number_format($ingresos['tarjeta'],2) ?></div>
        <div class="col-md-3"><strong>Ingresos Billetera:</strong> $<?= number_format($ingresos['billetera'],2) ?></div>
        <div class="col-md-3"><strong>Egresos:</strong> $<?= number_format($egresos,2) ?></div>
    </div>
    <div class="mb-3"><strong>Saldo Final:</strong> $<?= number_format($saldo,2) ?></div>
    <div class="row">
        <div class="col-md-6">
            <h5>Movimientos del día</h5>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Forma de pago</th>
                        <th>Observaciones</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($mov = $movimientos->fetch_assoc()): ?>
                    <tr>
                        <td><?= $mov['id'] ?></td>
                        <td><?= ucfirst($mov['tipo']) ?></td>
                        <td>$<?= number_format($mov['monto'],2) ?></td>
                        <td><?= ucfirst($mov['forma_pago']) ?></td>
                        <td><?= htmlspecialchars($mov['observaciones']) ?></td>
                        <td><?= $mov['usuario_id'] ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <div class="col-md-6">
            <h5>Ingresos por forma de pago</h5>
            <canvas id="graficoTorta" height="200"></canvas>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxTorta = document.getElementById('graficoTorta').getContext('2d');
new Chart(ctxTorta, {
    type: 'pie',
    data: {
        labels: ['Efectivo', 'Tarjeta', 'Billetera'],
        datasets: [{
            data: [<?= $ingresos['efectivo'] ?>, <?= $ingresos['tarjeta'] ?>, <?= $ingresos['billetera'] ?>],
            backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc']
        }]
    }
});
</script>
<?php include '../../includes/footer.php'; ?>