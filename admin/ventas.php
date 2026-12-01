<?php
require '../config.php';
requiere_admin();
$err = '';
if (isset($_POST['vender'])) {
    $d = array_map(fn($v) => is_array($v) ? $v : trim($v), $_POST);
    $metodo = $d['metodo'] ?? '';
    $lineas = [];
    foreach (($d['producto_id'] ?? []) as $i => $pid) {
        $n = (int)($d['cantidad'][$i] ?? 0); $pid = (int)$pid;
        if ($pid > 0 && $n > 0) $lineas[$pid] = ($lineas[$pid] ?? 0) + $n;
    }
    if (!$lineas) $err = 'Agrega al menos un producto con su cantidad.';
    elseif (!in_array($metodo, ['Efectivo', 'Transferencia', 'Tarjeta'])) $err = 'Selecciona la forma de pago.';
    else {
        $pdo->beginTransaction();
        $in = implode(',', array_map('intval', array_keys($lineas)));
        $rows = $pdo->query("SELECT id, nombre, precio, stock FROM productos WHERE id IN ($in) FOR UPDATE")->fetchAll();
        $total = 0;
        foreach ($rows as $p) {
            if ($p['stock'] < $lineas[$p['id']]) { $err = 'Stock insuficiente de ' . $p['nombre'] . ' (disponible: ' . $p['stock'] . ').'; break; }
            $total += $p['precio'] * $lineas[$p['id']];
        }
        $cid = (int)($d['cliente_id'] ?? 0); $cl = null;
        if (!$err) {
            if ($cid) {
                $s = $pdo->prepare('SELECT * FROM clientes WHERE id = ?'); $s->execute([$cid]); $cl = $s->fetch();
                if (!$cl) $err = 'El cliente seleccionado no existe.';
            } else {
                $cl = ['nombre' => $d['nombre'] ?: 'Consumidor final', 'telefono' => $d['telefono'], 'email' => $d['email'], 'direccion' => $d['direccion'], 'ciudad' => $d['ciudad']];
                if ($cl['email'] !== '') { $s = $pdo->prepare('SELECT id FROM clientes WHERE email = ? LIMIT 1'); $s->execute([$cl['email']]); $cid = (int)$s->fetchColumn(); }
                if (!$cid) {
                    $pdo->prepare('INSERT INTO clientes (nombre, ciudad, telefono, email, direccion) VALUES (?,?,?,?,?)')
                        ->execute([$cl['nombre'], $cl['ciudad'], $cl['telefono'], $cl['email'], $cl['direccion']]);
                    $cid = $pdo->lastInsertId();
                }
            }
        }
        if ($err) $pdo->rollBack();
        else {
            $codigo = bin2hex(random_bytes(6));
            $iva = iva($total);
            $pdo->prepare("INSERT INTO pedidos (cliente_id, nombre, telefono, email, direccion, ciudad, metodo_pago, estado_pago, subtotal, iva, total, codigo, pagado_en, canal) VALUES (?,?,?,?,?,?,?,'Pagado',?,?,?,?,NOW(),'Tienda')")
                ->execute([$cid, $cl['nombre'], $cl['telefono'], $cl['email'], $cl['direccion'], $cl['ciudad'], $metodo, $total, $iva, $total + $iva, $codigo]);
            $pid = $pdo->lastInsertId();
            foreach ($rows as $p) {
                $n = $lineas[$p['id']]; $sub = $n * $p['precio'];
                $pdo->prepare('INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio, subtotal) VALUES (?,?,?,?,?)')->execute([$pid, $p['id'], $n, $p['precio'], $sub]);
                $pdo->prepare('INSERT INTO ventas (cliente_id, producto_id, cantidad, total, fecha) VALUES (?,?,?,?,CURDATE())')->execute([$cid, $p['id'], $n, $sub]);
                $pdo->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?')->execute([$n, $p['id']]);
            }
            $pdo->commit();
            header('Location: ../comprobante.php?c=' . $codigo); exit;
        }
    }
}
$clientes = $pdo->query('SELECT id, nombre, ciudad FROM clientes ORDER BY nombre')->fetchAll();
$prods = $pdo->query('SELECT id, nombre, precio, stock FROM productos WHERE stock > 0 ORDER BY nombre')->fetchAll();
$ult = $pdo->query("SELECT id, fecha, nombre, metodo_pago, total, codigo FROM pedidos WHERE canal = 'Tienda' ORDER BY id DESC LIMIT 15")->fetchAll();
panel_top('Vender en tienda', 'ventas.php');
?>
<h1>Vender en tienda</h1>
<?php if ($err): ?><p class="aviso"><?= e($err) ?></p><?php endif; ?>
<form method="post" class="panel" style="max-width:none;padding:0">
  <h2>Cliente</h2>
  <label>Cliente <select name="cliente_id" id="cli">
    <option value="0">— Cliente nuevo o consumidor final —</option>
    <?php foreach ($clientes as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['nombre']) ?> (<?= e($c['ciudad']) ?>)</option><?php endforeach; ?></select></label>
  <div id="nuevo" class="pagoextra">
    <label> <input name="nombre"></label>
    <label>Teléfono <input name="telefono"></label>
    <label>Correo <input type="email" name="email"></label>
    <label>Ciudad <input name="ciudad"></label>
    <label>Dirección <input name="direccion"></label>
  </div>
  <h2>Productos</h2>
  <div id="lineas"></div>
  <p><button type="button" id="mas">+ Agregar otro producto</button></p>
  <template id="fila"><div class="lventa">
    <select name="producto_id[]"><option value="0">— Producto —</option>
      <?php foreach ($prods as $p): ?><option value="<?= $p['id'] ?>" data-precio="<?= $p['precio'] ?>"><?= e($p['nombre']) ?> (stock <?= $p['stock'] ?> · $<?= number_format($p['precio'], 2) ?>)</option><?php endforeach; ?></select>
    <input type="number" name="cantidad[]" min="1" value="1"><button type="button" class="quitar">✕</button></div></template>
  <label>Forma de pago <select name="metodo"><option>Efectivo</option><option>Transferencia</option><option>Tarjeta</option></select></label>
  <p class="dtot">Total: <strong id="tot">$0.00</strong></p>
  <button name="vender">Registrar venta y generar nota</button>
</form>
<script>
var lin=document.getElementById('lineas'),t=document.getElementById('fila');
function calc(){var s=0;lin.querySelectorAll('.lventa').forEach(function(r){var o=r.querySelector('select').selectedOptions[0],q=+r.querySelector('input').value||0;s+=(+o.dataset.precio||0)*q;});var iv=Math.round(s*<?= IVA ?>*100)/100;document.getElementById('tot').textContent='$'+s.toFixed(2)+' + IVA $'+iv.toFixed(2)+' = $'+(s+iv).toFixed(2);}
document.getElementById('mas').onclick=function(){lin.appendChild(t.content.cloneNode(true));calc();};
lin.addEventListener('input',calc);lin.addEventListener('change',calc);
lin.addEventListener('click',function(e){if(e.target.classList.contains('quitar')){e.target.closest('.lventa').remove();calc();}});
document.getElementById('cli').onchange=function(){document.getElementById('nuevo').style.display=this.value==='0'?'grid':'none';};
document.getElementById('mas').click();
</script>
<h2>Últimas ventas en tienda</h2>
<div class="tabla"><table>
  <tr><th>N.º</th><th>Fecha</th><th>Cliente</th><th>Pago</th><th>Total</th><th></th></tr>
  <?php foreach ($ult as $u): ?>
  <tr><td><?= str_pad($u['id'], 6, '0', STR_PAD_LEFT) ?></td><td><?= e($u['fecha']) ?></td><td><?= e($u['nombre']) ?></td><td><?= e($u['metodo_pago']) ?></td>
    <td>$<?= number_format($u['total'], 2) ?></td><td><a href="../comprobante.php?c=<?= e($u['codigo']) ?>">Ver nota</a></td></tr>
  <?php endforeach; ?>
</table></div>
<?php panel_bottom();