<?php
session_start();

// Verificar si el usuario está logueado
function require_login() {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: /peluqueria-sistema/modules/usuarios/login.php");
        exit;
    }
}

// Verificar si el usuario tiene el rol permitido
function require_role($roles_permitidos) {
    if (!isset($_SESSION['rol_nombre']) || !in_array($_SESSION['rol_nombre'], $roles_permitidos)) {
        header("Location: /peluqueria-sistema/acceso_denegado.php");
        exit;
    }
}
?>
