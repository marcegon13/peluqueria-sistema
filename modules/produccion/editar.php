<?php
require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Estilista','Oficina']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = $_POST['id'] ?? '';
    $comentarios = $_POST['comentarios'] ?? '';
    $estado      = $_POST['estado'] ?? '';
    // TODO: actualizar registro en la base de datos
}
?>
