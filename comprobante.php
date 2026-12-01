<?php
require 'config.php';
$st = $pdo->prepare('SELECT * FROM pedidos WHERE codigo = ?'); $st->execute([$_GET['c'] ?? '']);
$p = $st->fetch();
if (!$p) { http_response_code(404); top('No encontrado'); echo '<div class="panel"><h1>Comprobante no encontrado</h1></div>'; bottom(); exit; }
$d = $pdo->prepare('SELECT d.*, pr.nombre FROM detalle_pedido d JOIN productos pr ON pr.id = d.producto_id WHERE d.pedido_id = ?'); $d->execute([$p['id']]);
top('Comprobante');
?>
<div class="panel">
  <h1><?= ($p['canal'] ?? 'Web') === 'Tienda' ? 'Nota de venta' : 'Comprobante de pedido' ?> N.º <?= str_pad($p['id'], 6, '0', STR_PAD_LEFT) ?></h1>
  <p class="aviso">Estado del pago: <strong><?= e($p['estado_pago']) ?></strong><?= $p['estado_pago'] === 'Pendiente' ? ' (se confirma cuando verifiquemos tu pago)' : '' ?></p>
  <p><em>Pago simulado: esta constancia no acredita un pago bancario real.</em></p>
  <p>Fecha: <?= e($p['fecha']) ?><br>Cliente: <?= e($p['nombre']) ?> | Tel: <?= e($p['telefono']) ?> | <?= e($p['email']) ?><br>
  Entrega: <?= e($p['direccion']) ?>, <?= e($p['ciudad']) ?><br>
  Medio de pago: <?= e($p['metodo_pago']) ?><?= $p['ult4'] ? ' (tarjeta terminada en ' . e($p['ult4']) . ')' : '' ?><?= $p['referencia'] ? ' | Comprobante: ' . e($p['referencia']) : '' ?></p>
  <div class="tabla"><table>
    <tr><th>Producto</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr>
    <?php foreach ($d as $x): ?>
    <tr><td><?= e($x['nombre']) ?></td><td><?= (int)$x['cantidad'] ?></td><td>$<?= number_format($x['precio'], 2) ?></td><td>$<?= number_format($x['subtotal'], 2) ?></td></tr>
    <?php endforeach; ?>
    <?php $sub = $p['subtotal'] ?? $p['total']; $iv = $p['iva'] ?? 0; ?>
    <tr><td colspan="3">Subtotal</td><td>$<?= number_format($sub, 2) ?></td></tr>
    <tr><td colspan="3">IVA<?= $iv > 0 ? ' ' . (int)(IVA * 100) . '%' : '' ?></td><td>$<?= number_format($iv, 2) ?></td></tr>
    <tr class="tt"><td colspan="3"><strong>Total</strong></td><td><strong>$<?= number_format($p['total'], 2) ?></strong></td></tr>
  </table></div>
  <p><button type="button" onclick="window.print()">Imprimir comprobante</button> <a href="index.php">Volver a la tienda</a></p>
</div>
<?php bottom();