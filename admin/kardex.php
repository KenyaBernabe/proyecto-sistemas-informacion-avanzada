<?php
require '../config.php';
requiere_admin();
$prods = $pdo->query('SELECT id, nombre, stock FROM productos ORDER BY nombre')->fetchAll();
$pid = (int)($_GET['producto_id'] ?? ($prods[0]['id'] ?? 0));
$stockActual = 0; $nombre = '';
foreach ($prods as $p) if ($p['id'] == $pid) { $stockActual = (int)$p['stock']; $nombre = $p['nombre']; }
$st = $pdo->prepare("
  SELECT c.fecha, 'Compra' AS tipo, pr.nombre AS detalle, c.cantidad AS entrada, 0 AS salida, c.id
    FROM compras c JOIN proveedores pr ON pr.id = c.proveedor_id WHERE c.producto_id = ?
  UNION ALL
  SELECT v.fecha, 'Venta', cl.nombre, 0, v.cantidad, v.id
    FROM ventas v JOIN clientes cl ON cl.id = v.cliente_id WHERE v.producto_id = ?
  ORDER BY fecha, tipo, id");
$st->execute([$pid, $pid]);
$mov = $st->fetchAll();
$ent = array_sum(array_column($mov, 'entrada')); $sal = array_sum(array_column($mov, 'salida'));
$saldo = $stockActual - $ent + $sal;
panel_top('Kárdex', 'kardex.php');
?>
<h1>Kárdex de inventario</h1>
<form class="fechas" method="get">
  <label>Producto <select name="producto_id"><?php foreach ($prods as $p): ?>
    <option value="<?= $p['id'] ?>" <?= $p['id'] == $pid ? 'selected' : '' ?>><?= e($p['nombre']) ?></option><?php endforeach; ?></select></label>
  <button>Ver kárdex</button>
  <button type="button" onclick="window.print()">Imprimir</button>
</form>
<h2><?= e($nombre) ?></h2>
<div class="tabla"><table>
  <tr><th>Fecha</th><th>Movimiento</th><th>Detalle</th><th>Entrada</th><th>Salida</th><th>Saldo</th></tr>
  <tr><td colspan="5"><strong>Saldo inicial</strong></td><td><strong><?= $saldo ?></strong></td></tr>
  <?php foreach ($mov as $m): $saldo += $m['entrada'] - $m['salida']; ?>
  <tr><td><?= e($m['fecha']) ?></td><td><?= e($m['tipo']) ?></td><td><?= e($m['detalle']) ?></td>
    <td><?= $m['entrada'] ?: '' ?></td><td><?= $m['salida'] ?: '' ?></td><td><?= $saldo ?></td></tr>
  <?php endforeach; ?>
  <tr><td colspan="3"><strong>Totales</strong></td><td><strong><?= $ent ?></strong></td><td><strong><?= $sal ?></strong></td><td><strong><?= $saldo ?></strong></td></tr>
</table></div>
<?php panel_bottom();