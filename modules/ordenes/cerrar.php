<?php

require_once '../../config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

// Obtener total de la orden
$stmt = $conn->prepare("SELECT SUM(precio) AS total FROM orden_detalles WHERE orden_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

// Obtener datos de la orden
$stmt2 = $conn->prepare("SELECT * FROM ordenes WHERE id = ?");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$orden = $stmt2->get_result()->fetch_assoc();

if ($orden && $orden['estado'] == 'abierta') {
    // Marcar orden como cerrada
    $conn->query("UPDATE ordenes SET estado = 'cerrada' WHERE id = $id");

    // Insertar en caja
    $stmt3 = $conn->prepare("INSERT INTO caja (tipo, monto, forma_pago, fecha, observaciones, usuario_id) VALUES ('ingreso', ?, 'efectivo', ?, ?, ?)");
    $obs = "Orden cerrada ID $id";
    $stmt3->bind_param("dssi", $total, $orden['fecha'], $obs, $orden['estilista_id']);
    $stmt3->execute();

    // Actualizar turnos (si corresponde)
    $conn->query("UPDATE turnos SET estado = 'realizado' WHERE cliente_id = {$orden['cliente_id']} AND fecha = '{$orden['fecha']}' AND estilista_id = {$orden['estilista_id']}");
}
header("Location: listar.php");
exit;