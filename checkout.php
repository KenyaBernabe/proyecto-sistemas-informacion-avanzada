<?php
require 'config.php';
$c = $_SESSION['carrito'] ?? [];
if (!$c) { header('Location: carrito.php'); exit; }
function luhn($n) { $s = 0; foreach (array_reverse(str_split($n)) as $i => $d) { $d = (int)$d; if ($i % 2) { $d *= 2; if ($d > 9) $d -= 9; } $s += $d; } return $s % 10 === 0; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = array_map('trim', $_POST); $metodo = $d['metodo'] ?? ''; $estado = 'Pendiente'; $ult4 = null; $ref = null;
    if (strlen($d['nombre'] ?? '') < 3 || !preg_match('/^\d{7,10}$/', $d['telefono'] ?? '') || !filter_var($d['email'] ?? '', FILTER_VALIDATE_EMAIL) || ($d['ciudad'] ?? '') === '' || ($d['direccion'] ?? '') === '') {
        $err = 'Revisa los datos: nombre, teléfono (7 a 10 dígitos), correo, ciudad y dirección son obligatorios.';
    } elseif ($metodo === 'Tarjeta') {
        $num = preg_replace('/\D/', '', $d['tarjeta'] ?? '');
        if (strlen($d['titular'] ?? '') < 3) $err = 'Escribe el nombre del titular de la tarjeta.';
        elseif (strlen($num) < 13 || strlen($num) > 19 || !luhn($num)) $err = 'El número de tarjeta no es válido.';
        elseif (!preg_match('#^(0[1-9]|1[0-2])/(\d{2})$#', $d['vence'] ?? '', $m) || ('20' . $m[2] . $m[1]) < date('Ym')) $err = 'La fecha de vencimiento no es válida o la tarjeta está vencida (MM/AA).';
        elseif (!preg_match('/^\d{3,4}$/', $d['cvv'] ?? '')) $err = 'El CVV debe tener 3 o 4 dígitos.';
        elseif ($num === '4000000000000002') $err = 'Pago rechazado por el banco (simulado). Intenta con otra tarjeta.';
        else { $estado = 'Pagado'; $ult4 = substr($num, -4); }
    } elseif ($metodo === 'Transferencia') {
        if (strlen($d['referencia'] ?? '') < 6) $err = 'Escribe el número de comprobante de la transferencia (mínimo 6 caracteres).'; else $ref = $d['referencia'];
    } elseif ($metodo !== 'Contra entrega') $err = 'Selecciona un medio de pago.';

    if (!$err) {
        $pdo->beginTransaction();
        $in = implode(',', array_map('intval', array_keys($c)));
        $rows = $pdo->query("SELECT id, precio, stock FROM productos WHERE id IN ($in) FOR UPDATE")->fetchAll();
        $total = 0;
        foreach ($rows as $p) {
            if ($p['stock'] < $c[$p['id']]) { $err = 'Un producto ya no tiene stock suficiente. Revisa tu carrito.'; break; }
            $total += $p['precio'] * $c[$p['id']];
        }
        if ($err) $pdo->rollBack();
        else {
            $q = $pdo->prepare('SELECT id FROM clientes WHERE email = ? LIMIT 1'); $q->execute([$d['email']]);
            $cid = $q->fetchColumn();
            if ($cid) {
                $pdo->prepare('UPDATE clientes SET nombre = ?, ciudad = ?, telefono = ?, direccion = ? WHERE id = ?')->execute([$d['nombre'], $d['ciudad'], $d['telefono'], $d['direccion'], $cid]);
            } else {
                $pdo->prepare('INSERT INTO clientes (nombre, ciudad, telefono, email, direccion) VALUES (?,?,?,?,?)')->execute([$d['nombre'], $d['ciudad'], $d['telefono'], $d['email'], $d['direccion']]);
                $cid = $pdo->lastInsertId();
            }
            $codigo = bin2hex(random_bytes(6));
            $iva = iva($total);
            $pdo->prepare('INSERT INTO pedidos (cliente_id, nombre, telefono, email, direccion, ciudad, metodo_pago, estado_pago, subtotal, iva, total, codigo, ult4, referencia, pagado_en) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$cid, $d['nombre'], $d['telefono'], $d['email'], $d['direccion'], $d['ciudad'], $metodo, $estado, $total, $iva, $total + $iva, $codigo, $ult4, $ref, $estado === 'Pagado' ? date('Y-m-d H:i:s') : null]);
                        $pid = $pdo->lastInsertId();
            foreach ($rows as $p) {
                $n = $c[$p['id']]; $sub = $n * $p['precio'];
                $pdo->prepare('INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio, subtotal) VALUES (?,?,?,?,?)')->execute([$pid, $p['id'], $n, $p['precio'], $sub]);
                $pdo->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?')->execute([$n, $p['id']]);
                if ($estado === 'Pagado') $pdo->prepare('INSERT INTO ventas (cliente_id, producto_id, cantidad, total, fecha) VALUES (?,?,?,?,CURDATE())')->execute([$cid, $p['id'], $n, $sub]);
            }
            $pdo->commit();
            $_SESSION['carrito'] = [];
            header('Location: comprobante.php?c=' . $codigo); exit;
        }
    }
}
$resumen = []; $tot = 0;
$in = implode(',', array_map('intval', array_keys($c)));
foreach ($pdo->query("SELECT id, nombre, precio FROM productos WHERE id IN ($in)") as $p) { $p['cant'] = $c[$p['id']]; $tot += $p['cant'] * $p['precio']; $resumen[] = $p; }
top('Finalizar compra');
?>
<div class="panel">
  <h1>Finalizar compra</h1>
  <p class="aviso">Pago SIMULADO: este sistema no procesa pagos bancarios reales. Usa datos ficticios.</p>
  <?php if ($err): ?><p class="aviso"><?= e($err) ?></p><?php endif; ?>
  <div class="resumen"><div><span>Subtotal</span><span>$<?= number_format($tot, 2) ?></span></div><div><span>IVA <?= (int)(IVA * 100) ?>%</span><span>$<?= number_format(iva($tot), 2) ?></span></div><div class="tt"><span>Total a pagar</span><span>$<?= number_format($tot + iva($tot), 2) ?></span></div></div>
  <form method="post" onsubmit="this.querySelector('button').disabled=true">
    <label>Nombre completo <input name="nombre" value="<?= e($_POST['nombre'] ?? '') ?>" required></label>
    <label>Teléfono <input name="telefono" value="<?= e($_POST['telefono'] ?? '') ?>" required></label>
    <label>Correo <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
    <label>Ciudad <input name="ciudad" value="<?= e($_POST['ciudad'] ?? '') ?>" required></label>
    <label>Dirección <input name="direccion" value="<?= e($_POST['direccion'] ?? '') ?>" required></label>
    <label>Medio de pago (simulado)
      <select name="metodo" id="m"><option>Tarjeta</option><option>Transferencia</option><option>Contra entrega</option></select></label>
    <div id="f-Tarjeta" class="pagoextra">
      <label>Titular <input name="titular" autocomplete="off"></label>
      <label>Número de tarjeta <input name="tarjeta" inputmode="numeric" autocomplete="off" placeholder="4111 1111 1111 1111"></label>
      <label>Vence (MM/AA) <input name="vence" placeholder="12/30"></label>
      <label>CVV <input name="cvv" type="password" inputmode="numeric" maxlength="4" autocomplete="off"></label>
    </div>
    <div id="f-Transferencia" class="pagoextra">
      <label>Número de comprobante <input name="referencia"></label>
      <p>El pedido queda <strong>Pendiente</strong> hasta que verifiquemos la transferencia.</p>
    </div>
    <button>Pagar y confirmar</button>
  </form>
</div>
<script>
function mp(){var v=document.getElementById('m').value;['Tarjeta','Transferencia'].forEach(function(k){document.getElementById('f-'+k).style.display=(v===k)?'grid':'none';});}
document.getElementById('m').onchange=mp;mp();
</script>
<?php bottom();