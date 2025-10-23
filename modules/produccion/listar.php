<?php

require_once __DIR__ . '/../usuarios/auth.php';
require_login();
require_role(['Administrador','Estilista','Oficina']);
// TODO: consulta a la base de datos para listar registros de producción
require_once '../../config/db.php';
include '../../includes/header.php';
include '../../includes/navbar.php';
?>
<div class="container mt-4">
    <h2>Producción de Estilistas / Manicuras</h2>
    <div class="mb-3">
        <a href="diario.php" class="btn btn-primary">Producción Diaria</a>
        <a href="mensual.php" class="btn btn-success">Producción Mensual</a>
    </div>
    <p>Acceso rápido a reportes de producción por día y por mes.</p>
</div>
<?php include '../../includes/footer.php'; ?>
