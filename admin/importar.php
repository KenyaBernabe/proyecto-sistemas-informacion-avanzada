<?php
require '../config.php';
requiere_admin();
function u($v) { return mb_check_encoding($v, 'UTF-8') ? $v : mb_convert_encoding($v, 'UTF-8', 'Windows-1252'); }
$msg = '';
if (isset($_POST['importar']) && !empty($_FILES['archivo']['tmp_name'])) {
    $h = fopen($_FILES['archivo']['tmp_name'], 'r');
    $primera = fgets($h); rewind($h);
    $sep = substr_count($primera, ';') > substr_count($primera, ',') ? ';' : ',';
    $cab = array_map(fn($x) => str_replace('í', 'i', strtolower(trim(u(preg_replace('/^\xEF\xBB\xBF/', '', $x))))), fgetcsv($h, 0, $sep));
    if (array_diff(['nombre', 'categoria', 'precio', 'stock'], $cab)) {
        $msg = 'Faltan columnas. Revisa los títulos de la primera fila.';
    } else {
        $ok = 0; $omitidas = 0;
        $buscaCat = $pdo->prepare('SELECT id FROM categorias WHERE nombre = ?');
        $nuevaCat = $pdo->prepare('INSERT INTO categorias (nombre) VALUES (?)');
        $ins = $pdo->prepare('INSERT INTO productos (nombre, descripcion, precio, stock, imagen, categoria_id) VALUES (?,?,?,?,?,?)');
        while (($f = fgetcsv($h, 0, $sep)) !== false) {
            $r = [];
            foreach ($cab as $i => $c) $r[$c] = trim(u($f[$i] ?? ''));
            $precio = (float)str_replace(',', '.', $r['precio']);
            if ($r['nombre'] === '' || $r['categoria'] === '' || $precio <= 0) { $omitidas++; continue; }
            $buscaCat->execute([$r['categoria']]);
            $cid = $buscaCat->fetchColumn();
            if (!$cid) { $nuevaCat->execute([$r['categoria']]); $cid = $pdo->lastInsertId(); }
            $img = basename($r['imagen'] ?? '');
            if ($img === '' || !is_file(__DIR__ . '/../uploads/' . $img)) $img = null;
            $ins->execute([$r['nombre'], $r['descripcion'] ?? '', $precio, (int)$r['stock'], $img, $cid]);
            $ok++;
        }
        $msg = "Se importaron $ok productos. Filas omitidas: $omitidas.";
    }
    fclose($h);
}
panel_top('Importar datos', 'importar.php');
?>
<div class="panel">
  <h1>Importar productos desde Excel</h1>
  <?php if ($msg): ?><p class="aviso"><?= e($msg) ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Archivo CSV <input type="file" name="archivo" accept=".csv" required></label>
    <button name="importar">Importar productos</button>
  </form>
  <p>Primera fila: <strong>nombre, categoria, descripcion, precio, stock</strong> y, si quieres foto, <strong>imagen</strong> (por ejemplo urea.jpg, ya copiada en la carpeta <code>uploads</code>).</p>
</div>
<?php panel_bottom();