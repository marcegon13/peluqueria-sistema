<?php
// filepath: usuarios/editar_usuario.php
// ...existing code...
require_once '../config/db.php';
include '../includes/header.php';
require_once 'auth.php';
require_role(['Administrador']);

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: listar_usuarios.php'); exit; }

// toggle active desde listar
if (isset($_GET['toggle_active'])) {
    $u = $conn->query("SELECT activo FROM usuarios WHERE id=$id")->fetch_assoc();
    $new = $u['activo'] ? 0 : 1;
    $conn->query("UPDATE usuarios SET activo=$new WHERE id=$id");
    header('Location: listar_usuarios.php'); exit;
}

$roles = $conn->query("SELECT id,nombre FROM roles ORDER BY nombre");
$user = $conn->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $rol_id = intval($_POST['rol_id']);
    $activo = isset($_POST['activo']) ? 1 : 0;
    // actualizar password opcional
    if (!empty($_POST['password'])) {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, usuario=?, password=?, rol_id=?, activo=? WHERE id=?");
        $stmt->bind_param("sssiii",$nombre,$usuario,$hash,$rol_id,$activo,$id);
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, usuario=?, rol_id=?, activo=? WHERE id=?");
        $stmt->bind_param("ssiii",$nombre,$usuario,$rol_id,$activo,$id);
    }
    if ($stmt->execute()) header('Location: listar_usuarios.php'); else $error='Error al actualizar.';
}
?>
<div class="container mt-4">
  <h3>Editar Usuario</h3>
  <?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
  <form method="post">
    <input name="nombre" class="form-control mb-2" value="<?=htmlspecialchars($user['nombre'])?>" required>
    <input name="usuario" class="form-control mb-2" value="<?=htmlspecialchars($user['usuario'])?>" required>
    <input name="password" type="password" class="form-control mb-2" placeholder="Nueva contraseña (opcional)">
    <select name="rol_id" class="form-control mb-2" required>
      <?php while($r=$roles->fetch_assoc()): ?>
        <option value="<?= $r['id'] ?>" <?= $r['id']==$user['rol_id']?'selected':'' ?>><?=htmlspecialchars($r['nombre'])?></option>
      <?php endwhile;?>
    </select>
    <div class="form-check mb-2">
      <input type="checkbox" name="activo" class="form-check-input" id="activo" <?= $user['activo'] ? 'checked' : '' ?>>
      <label class="form-check-label" for="activo">Activo</label>
    </div>
    <button class="btn btn-primary">Guardar</button>
    <a href="listar_usuarios.php" class="btn btn-secondary">Volver</a>
  </form>
</div>
<?php include '../includes/footer.php'; ?>