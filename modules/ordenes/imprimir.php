<?php
require_once '../../config/db.php';
require_once '../../vendor/autoload.php';

use FPDF\FPDF;

// Recibe el ID de la orden por GET
$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID de orden no especificado.");
}

// Consulta datos de la orden, cliente, estilista y detalles
$stmt = $conn->prepare("
    SELECT o.*, c.nombre AS cliente, c.telefono, e.nombre AS estilista
    FROM ordenes o
    JOIN clientes c ON o.cliente_id = c.id
    JOIN estilistas e ON o.estilista_id = e.id
    WHERE o.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$orden = $stmt->get_result()->fetch_assoc();

if (!$orden) {
    die("Orden no encontrada.");
}

// Detalles de la orden
$stmt2 = $conn->prepare("SELECT * FROM orden_detalles WHERE orden_id = ?");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$detalles = $stmt2->get_result();

// Crear PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Logo (ajusta la ruta si tienes un logo en /public/logo.png)
if (file_exists('../../public/logo.png')) {
    $pdf->Image('../../public/logo.png', 10, 10, 30);
}
$pdf->Cell(0, 10, utf8_decode('Comprobante de Orden de Trabajo'), 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 8, 'Fecha: ' . date('d/m/Y H:i'), 0, 1, 'R');
$pdf->Ln(5);

// Datos del cliente y estilista
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 8, 'Cliente: ' . utf8_decode($orden['cliente']), 0, 1);
$pdf->Cell(0, 8, 'Teléfono: ' . utf8_decode($orden['telefono']), 0, 1);
$pdf->Cell(0, 8, 'Estilista: ' . utf8_decode($orden['estilista']), 0, 1);
$pdf->Cell(0, 8, 'Fecha de la orden: ' . date('d/m/Y', strtotime($orden['fecha'])), 0, 1);
$pdf->Ln(5);

// Tabla de trabajos
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(90, 8, 'Trabajo', 1);
$pdf->Cell(30, 8, 'Precio', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 11);
$total = 0;
while ($row = $detalles->fetch_assoc()) {
    $pdf->Cell(90, 8, utf8_decode($row['trabajo']), 1);
    $pdf->Cell(30, 8, '$' . number_format($row['precio'], 2), 1);
    $pdf->Ln();
    $total += $row['precio'];
}

// Total
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(90, 8, 'Total', 1);
$pdf->Cell(30, 8, '$' . number_format($total, 2), 1);
$pdf->Ln(15);

// Firma
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 8, utf8_decode('Uso interno peluquería – Orden de trabajo'), 0, 1, 'C');

$pdf->Output('I', 'orden_' . $id . '.pdf');
exit;