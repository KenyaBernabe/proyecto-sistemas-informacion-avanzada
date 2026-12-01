<?php
require '../config.php';
requiere_admin();
$q = '%' . trim($_GET['q'] ?? '') . '%';
$st = $pdo->prepare('SELECT c.*, (SELECT COUNT(*) FROM pedidos p WHERE p.cliente_id = c.id AND p.estado_pago <> \'Anulado\') AS pedidos,
    (SELECT COALESCE(SUM(v.total),0) FROM ventas v WHERE v.cliente_id = c.id) AS comprado
    FROM clientes c WHERE c.nombre LIKE ? OR c.email LIKE ? ORDER BY c.id DESC');
$st->execute([$q, $q]);
$lista = $st->fetchAll();
panel_top('Clientes', 'clientes.php');
?>
<h1>Clientes (<?= count($lista) ?>)</h1>
<form class="fechas" method="get">
  <label>Buscar <input name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Nombre o correo"></label>
  <button>Buscar</button>
</form>
<div class="tabla"><table>
  <tr><th>Cliente</th><th>Teléfono</th><th>Correo</th><th>Ciudad</th><th>Dirección</th><th>Pedidos</th><th>Total comprado</th></tr>
  <?php foreach ($lista as $c): ?>
  <tr><td><?= e($c['nombre']) ?></td><td><?= e($c['telefono']) ?></td><td><?= e($c['email']) ?></td><td><?= e($c['ciudad']) ?></td>
    <td><?= e($c['direccion']) ?></td><td><?= (int)$c['pedidos'] ?></td><td>$<?= number_format($c['comprado'], 2) ?></td></tr>
  <?php endforeach; ?>
</table></div>
<?php panel_bottom();