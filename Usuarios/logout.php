<?php
// filepath: usuarios/logout.php
session_start();
session_unset();
session_destroy();
header('Location: /peluqueria-sistema/usuarios/login.php');
exit;