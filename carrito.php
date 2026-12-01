<?php
require 'config.php';
$_SESSION['carrito'] = $_SESSION['carrito'] ?? [];
$c = &$_SESSION['carrito'];
$msg = '';
function datos($pdo, $id) { $s = $pdo->prepare('SELECT nombre, stock FROM productos WHERE id = ?'); $s->execute([$id]); return $s->fetch(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['accion'] ?? '';
    if ($a === 'agregar' || $a === 'fijar') {
        $id = (int)($_POST['id'] ?? 0); $n = (int)($_POST['cant'] ?? 0); $p = datos($pdo, $id);
        if (!$p) $msg = 'El producto no existe.';
        elseif ($a === 'fijar' && $n <= 0) unset($c[$id]);
        elseif ($n <= 0) $msg = 'Ingresa una cantidad mayor a cero.';
        else {
            $total = $a === 'agregar' ? ($c[$id] ?? 0) + $n : $n;
            if ($total > (int)$p['stock']) $msg = 'Stock insuficiente de ' . $p['nombre'] . ': actualmente hay ' . (int)$p['stock'] . ' unidades disponibles.';
            else { $c[$id] = $total; if ($a === 'agregar') $msg = 'Producto agregado al carrito.'; }
        }
    } elseif ($a === 'quitar') unset($c[(int)($_POST['id'] ?? 0)]);
    elseif ($a === 'vaciar') $c = [];
    elseif ($a === 'actualizar') {
        foreach (($_POST['cant'] ?? []) as $id => $n) {
            $id = (int)$id; $n = (int)$n; $p = datos($pdo, $id);
            if (!$p || $n <= 0) unset($c[$id]);
            elseif ($n > (int)$p['stock']) $msg = 'Stock insuficiente de ' . $p['nombre'] . ': actualmente hay ' . (int)$p['stock'] . ' unidades disponibles.';
            else $c[$id] = $n;
        }
    }
    if (!empty($_POST['volver']) && preg_match('#^[\w./?=&%-]*$#', $_POST['volver']) && strpos($_POST['volver'], '//') === false) {
        $_SESSION['abrir'] = 1; $_SESSION['aviso'] = $msg; header('Location: ' . $_POST['volver']); exit;
    }
}
$items = []; $total = 0;
if ($c) {
    $in = implode(',', array_map('intval', array_keys($c)));
    foreach ($pdo->query("SELECT id, nombre, precio, stock FROM productos WHERE id IN ($in)") as $p) {
        $p['cant'] = $c[$p['id']]; $p['sub'] = $p['cant'] * $p['precio']; $total += $p['sub']; $items[] = $p;
    }
}
top('Carrito');
?>
<div class="panel">
  <h1>Tu carrito</h1>
  <?php if ($msg): ?><p class="aviso"><?= e($msg) ?></p><?php endif; ?>
  <?php if (!$items): ?><p>Tu carrito está vacío. <a href="index.php">Ver catálogo</a></p>
  <?php else: ?>
  <form method="post"><input type="hidden" name="accion" value="actualizar">
    <div class="tabla"><table>
      <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr>
      <?php foreach ($items as $p): ?>
      <tr><td><?= e($p['nombre']) ?></td><td>$<?= number_format($p['precio'], 2) ?></td>
        <tr><td colspan="3">Subtotal</td><td colspan="2">$<?= number_format($total, 2) ?></td></tr>
        <tr><td colspan="3">IVA <?= (int)(IVA * 100) ?>%</td><td colspan="2">$<?= number_format(iva($total), 2) ?></td></tr>
        <tr class="tt"><td colspan="3"><strong>Total</strong></td><td colspan="2"><strong>$<?= number_format($total + iva($total), 2) ?></strong></td></tr>
      <?php endforeach; ?>
      <tr><td colspan="3"><strong>Total</strong></td><td colspan="2"><strong>$<?= number_format($total, 2) ?></strong></td></tr>
    </table></div>
    <p class="acciones"><button>Actualizar cantidades</button> <a class="boton" href="checkout.php">Finalizar compra</a></p>
  </form>
  <?php foreach ($items as $p): ?>
    <form id="q<?= $p['id'] ?>" method="post"><input type="hidden" name="accion" value="quitar"><input type="hidden" name="id" value="<?= $p['id'] ?>"></form>
  <?php endforeach; ?>
  <?php endif; ?>
</div>
<?php bottom();