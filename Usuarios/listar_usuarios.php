<?php
// filepath: usuarios/listar_usuarios.php
// ...existing code...
require_once '../config/db.php';
include '../includes/header.php';
require_once 'auth.php';
require_role(['Administrador']);

$res = $conn->query("SELECT u.id,u.nombre,u.usuario,u.activo,r.nombre AS rol_nombre FROM usuarios u JOIN roles r ON u.rol_id=r.id ORDER BY u.nombre");
?>
<div class="container mt-4">
  <h3>Usuarios</h3>
  <a href="registrar_usuario.php" class="btn btn-success mb-2">Nuevo</a>
  <table class="table table-sm">
    <thead><tr><th>Nombre</th><th>Usuario</th><th>Rol</th><th>Activo</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php while($u = $res->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($u['nombre'])?></td>
        <td><?=htmlspecialchars($u['usuario'])?></td>
        <td><?=htmlspecialchars($u['rol_nombre'])?></td>
        <td><?= $u['activo'] ? 'Sí' : 'No' ?></td>
        <td>
          <a href="editar_usuario.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
          <a href="editar_usuario.php?id=<?= $u['id'] ?>&toggle_active=1" class="btn btn-sm btn-warning">
            <?= $u['activo'] ? 'Desactivar' : 'Activar' ?>
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include '../includes/footer.php'; ?>