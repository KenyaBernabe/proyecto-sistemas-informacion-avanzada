<?php
require '../config.php';
$msg = '';
if (isset($_GET['salir'])) { session_destroy(); header('Location: index.php'); exit; }
if (isset($_POST['login'])) {
    if ($_POST['usuario'] === ADMIN_USER && $_POST['clave'] === ADMIN_PASS) {
        $_SESSION['admin'] = true; header('Location: dashboard.php'); exit;
    }
    $msg = 'Usuario o contraseña incorrectos.';
}
$dentro = !empty($_SESSION['admin']);

if ($dentro && isset($_POST['guardar'])) {
    $img = null;
    if (trim($_POST['nombre']) === '') $msg = 'Escribe el nombre del producto.';
    if (!$msg && !empty($_FILES['imagen']['name'])) {
        $f = $_FILES['imagen'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if ($f['error'] !== 0 || $f['size'] > 3 * 1024 * 1024 || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || !getimagesize($f['tmp_name'])) {
            $msg = 'La foto debe ser JPG, PNG o WEBP de máximo 3 MB.';
        } else {
            $dir = __DIR__ . '/../uploads';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $img = uniqid('p_') . '.' . $ext;
            move_uploaded_file($f['tmp_name'], "$dir/$img");
        }
    }
    if (!$msg) {
        $pdo->prepare('INSERT INTO productos (nombre, descripcion, precio, stock, imagen, categoria_id) VALUES (?,?,?,?,?,?)')
            ->execute([trim($_POST['nombre']), trim($_POST['descripcion']), (float)$_POST['precio'], (int)$_POST['stock'], $img, (int)$_POST['categoria_id']]);
        $msg = 'Producto guardado. Ya se ve en el catálogo.';
    }
}
if ($dentro) panel_top('Productos', 'index.php'); else top('Administrar', '../');
?>
<div class="panel">
<?php if ($msg): ?><p class="aviso"><?= e($msg) ?></p><?php endif; ?>
<?php if (!$dentro): ?>
  <h1>Entrar a administrar</h1>
  <form method="post">
    <label>Usuario <input name="usuario" required></label>
    <label>Contraseña <input type="password" name="clave" required></label>
    <button name="login">Entrar</button>
  </form>
<?php else:
  $cats = $pdo->query('SELECT * FROM categorias ORDER BY nombre')->fetchAll();
  $lista = $pdo->query('SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON c.id = p.categoria_id ORDER BY p.id DESC')->fetchAll();
?>
  <h1>Agregar producto</h1>
  <form method="post" enctype="multipart/form-data">
    <label>Nombre <input name="nombre" required></label>
    <label>Categoría <select name="categoria_id"><?php foreach ($cats as $c): ?>
      <option value="<?= $c['id'] ?>"><?= e($c['nombre']) ?></option><?php endforeach; ?></select></label>
    <label>Descripción <textarea name="descripcion" rows="2" maxlength="255"></textarea></label>
    <label>Precio (USD) <input type="number" step="0.01" min="0" name="precio" required></label>
    <label>Stock <input type="number" min="0" name="stock" required></label>
    <label>Foto del producto <input type="file" name="imagen" accept="image/*"></label>
    <button name="guardar">Guardar producto</button>
  </form>
  <h2>Productos (<?= count($lista) ?>)</h2>
  <div class="tabla"><table>
    <tr><th>Foto</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th></tr>
    <?php foreach ($lista as $p): ?>
    <tr><td><?= $p['imagen'] ? '<img src="../uploads/' . e($p['imagen']) . '" alt="">' : '-' ?></td>
      <td><?= e($p['nombre']) ?></td><td><?= e($p['categoria']) ?></td>
      <td>$<?= number_format($p['precio'], 2) ?></td><td><?= (int)$p['stock'] ?></td></tr>
    <?php endforeach; ?>
  </table></div>
  <p><a href="?salir=1">Cerrar sesión</a></p>
<?php endif; ?>
</div>
<?php if ($dentro) panel_bottom(); else bottom();
