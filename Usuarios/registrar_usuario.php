<?php
// filepath: usuarios/registrar_usuario.php
// ...existing code...
require_once '../config/db.php';
include '../includes/header.php';
require_once 'auth.php';
require_role(['Administrador']);

$roles = $conn->query("SELECT id,nombre FROM roles ORDER BY nombre");
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];
    $rol_id = intval($_POST['rol_id']);
    $activo = isset($_POST['activo']) ? 1 : 0;

    if (!$nombre || !$usuario || !$password) $error = 'Complete todos los campos.';
    else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre,usuario,password,rol_id,activo) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssii",$nombre,$usuario,$hash,$rol_id,$activo);
        if ($stmt->execute()) header('Location: listar_usuarios.php');
        else $error = 'Error: usuario posiblemente ya existe.';
    }
}
?>
<div class="container mt-4">
  <h3>Registrar Usuario</h3>
  <?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
  <form method="post">
    <input name="nombre" class="form-control mb-2" placeholder="Nombre completo" required>
    <input name="usuario" class="form-control mb-2" placeholder="Usuario (login)" required>
    <input name="password" type="password" class="form-control mb-2" placeholder="Contraseña" required>
    <select name="rol_id" class="form-control mb-2" required>
      <?php while($r = $roles->fetch_assoc()): ?>
        <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nombre']) ?></option>
      <?php endwhile; ?>
    </select>
    <div class="form-check mb-2">
      <input type="checkbox" name="activo" class="form-check-input" id="activo" checked>
      <label class="form-check-label" for="activo">Activo</label>
    </div>
    <button class="btn btn-success">Crear</button>
    <a href="listar_usuarios.php" class="btn btn-secondary">Volver</a>
  </form>
</div>
<?php include '../includes/footer.php'; ?>