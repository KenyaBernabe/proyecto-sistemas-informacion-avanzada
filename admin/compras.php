<?php
require '../config.php';
requiere_admin();
$msg = '';
if (isset($_POST['comprar'])) {
    $pid = (int)$_POST['producto_id']; $cant = max(1, (int)$_POST['cantidad']);
    $costo = (float)$_POST['costo']; $nuevo = trim($_POST['proveedor_nuevo']);
    $fecha = strtotime($_POST['fecha']) ? date('Y-m-d', strtotime($_POST['fecha'])) : date('Y-m-d');
    $pdo->beginTransaction();
    if ($nuevo !== '') {
        $pdo->prepare('INSERT INTO proveedores (nombre) VALUES (?)')->execute([$nuevo]);
        $prov = $pdo->lastInsertId();
    } else { $prov = (int)($_POST['proveedor_id'] ?? 0); }
    if (!$prov || $costo <= 0) {
        $pdo->rollBack();
        $msg = 'Escoge o escribe un proveedor y pon un costo mayor a 0.';
    } else {
        $pdo->prepare('INSERT INTO compras (proveedor_id, producto_id, cantidad, costo_unitario, total, fecha) VALUES (?,?,?,?,?,?)')
            ->execute([$prov, $pid, $cant, $costo, $cant * $costo, $fecha]);
        $pdo->prepare('UPDATE productos SET stock = stock + ? WHERE id = ?')->execute([$cant, $pid]);
        $pdo->commit();
        $msg = 'Compra registrada. El stock del producto subió.';
    }
}
$provs = $pdo->query('SELECT id, nombre FROM proveedores ORDER BY nombre')->fetchAll();
$prods = $pdo->query('SELECT id, nombre, stock FROM productos ORDER BY nombre')->fetchAll();
$lista = $pdo->query('SELECT c.*, pr.nombre AS proveedor, p.nombre AS producto FROM compras c JOIN proveedores pr ON pr.id = c.proveedor_id JOIN productos p ON p.id = c.producto_id ORDER BY c.fecha DESC, c.id DESC LIMIT 30')->fetchAll();
panel_top('Compras', 'compras.php');
?>
<div class="panel">
  <h1>Registrar compra a proveedor</h1>
  <?php if ($msg): ?><p class="aviso"><?= e($msg) ?></p><?php endif; ?>
  <form method="post">
    <label>Proveedor <select name="proveedor_id"><?php foreach ($provs as $p): ?>
      <option value="<?= $p['id'] ?>"><?= e($p['nombre']) ?></option><?php endforeach; ?></select></label>
    <label>O escribe un proveedor nuevo <input name="proveedor_nuevo" placeholder="Déjalo vacío si ya está en la lista"></label>
    <label>Producto <select name="producto_id"><?php foreach ($prods as $p): ?>
      <option value="<?= $p['id'] ?>"><?= e($p['nombre']) ?> (stock <?= (int)$p['stock'] ?>)</option><?php endforeach; ?></select></label>
    <label>Cantidad <input type="number" name="cantidad" min="1" value="1" required></label>
    <label>Costo unitario (USD) <input type="number" step="0.01" min="0" name="costo" required></label>
    <label>Fecha <input type="date" name="fecha" value="<?= date('Y-m-d') ?>"></label>
    <button name="comprar">Registrar compra</button>
  </form>
  <h2>Últimas compras</h2>
  <div class="tabla"><table>
    <tr><th>Fecha</th><th>Proveedor</th><th>Producto</th><th>Cant.</th><th>Costo unit.</th><th>Total</th></tr>
    <?php foreach ($lista as $c): ?>
    <tr><td><?= e($c['fecha']) ?></td><td><?= e($c['proveedor']) ?></td><td><?= e($c['producto']) ?></td>
      <td><?= (int)$c['cantidad'] ?></td><td>$<?= number_format($c['costo_unitario'], 2) ?></td><td>$<?= number_format($c['total'], 2) ?></td></tr>
    <?php endforeach; ?>
  </table></div>
</div>
<?php panel_bottom();