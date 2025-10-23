<?php
require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Cajera']);

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("UPDATE clientes SET activo = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: listar.php");
exit;