<?php
require '../config.php';
requiere_admin();
$msg = '';
if (isset($_POST['accion'])) {
    $id = (int)$_POST['id'];
    $pdo->beginTransaction();
    $s = $pdo->prepare('SELECT * FROM pedidos WHERE id = ? FOR UPDATE'); $s->execute([$id]); $p = $s->fetch();
    $dt = $pdo->prepare('SELECT * FROM detalle_pedido WHERE pedido_id = ?'); $dt->execute([$id]); $det = $dt->fetchAll();
    if ($p && $p['estado_pago'] === 'Pendiente' && $_POST['accion'] === 'pagar') {
        foreach ($det as $x) $pdo->prepare('INSERT INTO ventas (cliente_id, producto_id, cantidad, total, fecha) VALUES (?,?,?,?,CURDATE())')->execute([$p['cliente_id'], $x['producto_id'], $x['cantidad'], $x['subtotal']]);
        $pdo->prepare("UPDATE pedidos SET estado_pago = 'Pagado', pagado_en = NOW() WHERE id = ?")->execute([$id]);
        $msg = 'Pago confirmado y venta registrada.';
    } elseif ($p && $p['estado_pago'] === 'Pendiente' && $_POST['accion'] === 'anular') {
        foreach ($det as $x) $pdo->prepare('UPDATE productos SET stock = stock + ? WHERE id = ?')->execute([$x['cantidad'], $x['producto_id']]);
        $pdo->prepare("UPDATE pedidos SET estado_pago = 'Anulado' WHERE id = ?")->execute([$id]);
        $msg = 'Pedido anulado y stock devuelto.';
    }
    $pdo->commit();
}
$res = $pdo->query('SELECT estado_pago, COUNT(*) n, SUM(total) t FROM pedidos GROUP BY estado_pago')->fetchAll();
$lista = $pdo->query('SELECT * FROM pedidos ORDER BY id DESC LIMIT 50')->fetchAll();
panel_top('Pedidos y pagos', 'pedidos.php');
?>
<h1>Pedidos y pagos</h1>
<?php if ($msg): ?><p class="aviso"><?= e($msg) ?></p><?php endif; ?>
<div class="kpis">
  <?php foreach ($res as $r): ?><div class="kpi"><span><?= e($r['estado_pago']) ?> (<?= $r['n'] ?>)</span><strong>$<?= number_format($r['t'], 2) ?></strong></div><?php endforeach; ?>
</div>
<div class="tabla"><table>
  <tr><th>N.º</th><th>Fecha</th><th>Cliente</th><th>Medio</th><th>Total</th><th>Estado</th><th>Acciones</th></tr>
  <?php foreach ($lista as $p): ?>
  <tr><td><?= $p['id'] ?></td><td><?= e($p['fecha']) ?></td><td><?= e($p['nombre']) ?></td>
    <td><?= e($p['metodo_pago']) ?><?= $p['ult4'] ? ' ****' . e($p['ult4']) : '' ?><?= $p['referencia'] ? '<br><small>Ref: ' . e($p['referencia']) . '</small>' : '' ?></td>
    <td>$<?= number_format($p['total'], 2) ?></td><td><?= e($p['estado_pago']) ?></td>
    <td><?php if ($p['codigo']): ?><a href="../comprobante.php?c=<?= e($p['codigo']) ?>">Comprobante</a><?php endif; ?>
      <?php if ($p['estado_pago'] === 'Pendiente'): ?>
      <form method="post" class="fila"><input type="hidden" name="id" value="<?= $p['id'] ?>">
        <button name="accion" value="pagar">Confirmar pago</button><button name="accion" value="anular">Anular</button></form>
      <?php endif; ?></td></tr>
  <?php endforeach; ?>
</table></div>
<?php panel_bottom();