<?php
require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Estilista','Oficina']); // roles con permiso

// Captura de datos del formulario
$comentarios = $_POST['comentarios'] ?? '';
$fecha       = $_POST['fecha'] ?? '';
$hora        = $_POST['hora'] ?? '';
$tipo        = $_POST['tipo'] ?? '';
$estado      = $_POST['estado'] ?? '';
$usuario     = $_POST['usuario'] ?? '';
$password    = $_POST['password'] ?? '';
$confirmar   = $_POST['confirmar'] ?? '';
$cuenta      = $_POST['cuenta'] ?? '';
// Resto del código de validación o inserción en la base de datos
// Ejemplo:
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     // validaciones o inserción
// }
?>
