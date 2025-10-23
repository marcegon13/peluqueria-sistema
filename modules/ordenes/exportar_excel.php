<?php
require_once '../../config/db.php';
require_once '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Filtro por fecha (rango)
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$fin = $_GET['fin'] ?? $fecha;

// Consulta de órdenes cerradas en el rango
$stmt = $conn->prepare("
    SELECT o.id, c.nombre AS cliente, e.nombre AS estilista, o.fecha, o.estado,
        (SELECT SUM(precio) FROM orden_detalles WHERE orden_id = o.id) AS total
    FROM ordenes o
    JOIN clientes c ON o.cliente_id = c.id
    JOIN estilistas e ON o.estilista_id = e.id
    WHERE o.estado = 'cerrada' AND o.fecha BETWEEN ? AND ?
    ORDER BY o.fecha ASC
");
$stmt->bind_param("ss", $fecha, $fin);
$stmt->execute();
$res = $stmt->get_result();

// Crear hoja Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Órdenes Cerradas');

// Encabezados
$sheet->setCellValue('A1', 'Cliente');
$sheet->setCellValue('B1', 'Estilista');
$sheet->setCellValue('C1', 'Fecha');
$sheet->setCellValue('D1', 'Estado');
$sheet->setCellValue('E1', 'Total');

$fila = 2;
$total_general = 0;
while ($row = $res->fetch_assoc()) {
    $sheet->setCellValue('A' . $fila, $row['cliente']);
    $sheet->setCellValue('B' . $fila, $row['estilista']);
    $sheet->setCellValue('C' . $fila, date('d/m/Y', strtotime($row['fecha'])));
    $sheet->setCellValue('D' . $fila, ucfirst($row['estado']));
    $sheet->setCellValue('E' . $fila, $row['total']);
    $total_general += $row['total'];
    $fila++;
}

// Total al pie
$sheet->setCellValue('D' . $fila, 'TOTAL');
$sheet->setCellValue('E' . $fila, $total_general);

// Estilos básicos
foreach (range('A', 'E') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}
$sheet->getStyle('A1:E1')->getFont()->setBold(true);

// Descargar archivo
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="ordenes_cerradas.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
<!-- Ejemplo dentro del loop de órdenes en listar.php -->
<a href="imprimir.php?id=<?= $orden['id'] ?>" class="btn btn-sm btn-secondary">Imprimir</a>
<a href="exportar_excel.php?fecha=<?= date('Y-m-d', strtotime($orden['fecha'])) ?>" class="btn btn-sm btn-success">Exportar Excel</a>