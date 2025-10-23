<?php

require_once '../../config/db.php';
require_once '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$tipo = $_GET['tipo'] ?? 'diario';
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$mes = $_GET['mes'] ?? date('m');
$anio = $_GET['anio'] ?? date('Y');

if ($tipo == 'diario') {
    $titulo = "Cierre Diario - $fecha";
    $stmt = $conn->prepare("SELECT tipo, forma_pago, monto, fecha, observaciones FROM caja WHERE fecha = ? AND activo = 1 ORDER BY id DESC");
    $stmt->bind_param("s", $fecha);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $titulo = "Cierre Mensual - $mes/$anio";
    $stmt = $conn->prepare("SELECT tipo, forma_pago, monto, fecha, observaciones FROM caja WHERE MONTH(fecha) = ? AND YEAR(fecha) = ? AND activo = 1 ORDER BY fecha DESC, id DESC");
    $stmt->bind_param("ii", $mes, $anio);
    $stmt->execute();
    $result = $stmt->get_result();
}

// Totales
$ingresos = 0; $egresos = 0;
$rows = [];
while($row = $result->fetch_assoc()) {
    $rows[] = $row;
    if($row['tipo'] == 'ingreso') $ingresos += $row['monto'];
    else $egresos += $row['monto'];
}
$saldo = $ingresos - $egresos;

// Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Reporte');

// Título
$sheet->setCellValue('A1', 'Sistema de Gestión Peluquería');
$sheet->setCellValue('A2', $titulo);

// Encabezados
$sheet->setCellValue('A4', 'Tipo');
$sheet->setCellValue('B4', 'Forma de pago');
$sheet->setCellValue('C4', 'Monto');
$sheet->setCellValue('D4', 'Fecha');
$sheet->setCellValue('E4', 'Observaciones');
$sheet->getStyle('A4:E4')->getFont()->setBold(true);

// Filas
$fila = 5;
foreach($rows as $r) {
    $sheet->setCellValue('A'.$fila, ucfirst($r['tipo']));
    $sheet->setCellValue('B'.$fila, ucfirst($r['forma_pago']));
    $sheet->setCellValue('C'.$fila, $r['monto']);
    $sheet->setCellValue('D'.$fila, $r['fecha']);
    $sheet->setCellValue('E'.$fila, $r['observaciones']);
    $fila++;
}

// Totales
$sheet->setCellValue('A'.$fila, 'Total Ingresos');
$sheet->setCellValue('C'.$fila, $ingresos);
$sheet->getStyle('A'.$fila.':C'.$fila)->getFont()->setBold(true);
$fila++;
$sheet->setCellValue('A'.$fila, 'Total Egresos');
$sheet->setCellValue('C'.$fila, $egresos);
$sheet->getStyle('A'.$fila.':C'.$fila)->getFont()->setBold(true);
$fila++;
$sheet->setCellValue('A'.$fila, 'Saldo Final');
$sheet->setCellValue('C'.$fila, $saldo);
$sheet->getStyle('A'.$fila.':C'.$fila)->getFont()->setBold(true);

// Descarga
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporte_'.$tipo.'.xlsx"');
header('Cache-Control: max-age=0');
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
