<?php
require '../config.php';
requiere_admin();
function u($v) { return mb_check_encoding($v, 'UTF-8') ? $v : mb_convert_encoding($v, 'UTF-8', 'Windows-1252'); }
$msg = '';
if (isset($_POST['importar']) && !empty($_FILES['archivo']['tmp_name'])) {
    $h = fopen($_FILES['archivo']['tmp_name'], 'r');
    $primera = fgets($h); rewind($h);
    $sep = substr_count($primera, ';') > substr_count($primera, ',') ? ';' : ',';
    $cab = array_map(fn($x) => strtolower(trim(u(preg_replace('/^\xEF\xBB\xBF/', '', $x)))), fgetcsv($h, 0, $sep));
    if (array_diff(['fecha', 'cliente', 'producto', 'cantidad'], $cab)) {
        $msg = 'Faltan columnas. Revisa los títulos de la primera fila.';
    } else {
        $ok = 0; $omitidas = 0; $noProd = [];
        $bp = $pdo->prepare('SELECT id, precio FROM productos WHERE nombre = ?');
        $bc = $pdo->prepare('SELECT id FROM clientes WHERE nombre = ?');
        $ic = $pdo->prepare('INSERT INTO clientes (nombre, ciudad) VALUES (?,?)');
        $iv = $pdo->prepare('INSERT INTO ventas (cliente_id, producto_id, cantidad, total, fecha) VALUES (?,?,?,?,?)');
        $pdo->beginTransaction();
        while (($f = fgetcsv($h, 0, $sep)) !== false) {
            $r = [];
            foreach ($cab as $i => $c) $r[$c] = trim(u($f[$i] ?? ''));
            $d = preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})$#', $r['fecha'], $m) ? sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]) : $r['fecha'];
            $ts = strtotime($d);
            $cant = (int)$r['cantidad'];
            if (!$ts || $cant < 1 || $r['cliente'] === '') { $omitidas++; continue; }
            $bp->execute([$r['producto']]);
            $prod = $bp->fetch();
            if (!$prod) { $noProd[$r['producto']] = 1; $omitidas++; continue; }
            $bc->execute([$r['cliente']]);
            $cid = $bc->fetchColumn();
            if (!$cid) { $ic->execute([$r['cliente'], $r['ciudad'] ?? '']); $cid = $pdo->lastInsertId(); }
            $iv->execute([$cid, $prod['id'], $cant, $cant * $prod['precio'], date('Y-m-d', $ts)]);
            $ok++;
        }
        $pdo->commit();
        $msg = "Se importaron $ok ventas. Filas omitidas: $omitidas.";
        if ($noProd) $msg .= ' Productos que no existen: ' . implode(', ', array_slice(array_keys($noProd), 0, 8)) . '.';
    }
    fclose($h);
}
panel_top('Importar ventas', 'importar_ventas.php');
?>
<div class="panel">
  <h1>Importar ventas desde Excel</h1>
  <?php if ($msg): ?><p class="aviso"><?= e($msg) ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Archivo CSV <input type="file" name="archivo" accept=".csv" required></label>
    <button name="importar">Importar ventas</button>
  </form>
  <p>Primera fila: <strong>fecha, cliente, ciudad, producto, cantidad</strong>. Los productos deben existir con el mismo nombre.</p>
</div>
<?php panel_bottom();