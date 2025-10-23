<?php

require_once '../../config/db.php';
require_once '../../vendor/autoload.php';

use Fpdf\Fpdf;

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

// PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,utf8_decode('Sistema de Gestión Peluquería'),0,1,'C');
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,utf8_decode($titulo),0,1,'C');
$pdf->Ln(5);

// Encabezado tabla
$pdf->SetFont('Arial','B',10);
$pdf->Cell(25,8,'Tipo',1);
$pdf->Cell(30,8,'Forma de pago',1);
$pdf->Cell(25,8,'Monto',1);
$pdf->Cell(25,8,'Fecha',1);
$pdf->Cell(70,8,'Observaciones',1);
$pdf->Ln();

// Filas
$pdf->SetFont('Arial','',10);
foreach($rows as $r) {
    $pdf->Cell(25,8,ucfirst($r['tipo']),1);
    $pdf->Cell(30,8,ucfirst($r['forma_pago']),1);
    $pdf->Cell(25,8,'$'.number_format($r['monto'],2),1);
    $pdf->Cell(25,8,$r['fecha'],1);
    $pdf->Cell(70,8,utf8_decode($r['observaciones']),1);
    $pdf->Ln();
}

// Totales
$pdf->Ln(5);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Total Ingresos: $'.number_format($ingresos,2),0,1);
$pdf->Cell(0,8,'Total Egresos: $'.number_format($egresos,2),0,1);
$pdf->Cell(0,8,'Saldo Final: $'.number_format($saldo,2),0,1);

$pdf->Ln(10);
$pdf->SetFont('Arial','I',9);
$pdf->Cell(0,8,utf8_decode('Sistema de Gestión Peluquería – Reporte generado automáticamente'),0,1,'C');

$pdf->Output('I', 'reporte_'.$tipo.'.pdf');
exit;