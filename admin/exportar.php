<?php
require '../config.php';
requiere_admin();

function ex($s) { return htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string)$s), ENT_XML1 | ENT_QUOTES, 'UTF-8'); }
function col($n) { $s = ''; while ($n >= 0) { $s = chr(65 + $n % 26) . $s; $n = intdiv($n, 26) - 1; } return $s; }

function hoja($cab, $filas) {
    $x = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData><row r="1">';
    foreach ($cab as $c => $t) $x .= '<c r="' . col($c) . '1" t="inlineStr" s="2"><is><t>' . ex($t) . '</t></is></c>';
    $x .= '</row>';
    foreach ($filas as $r => $fila) {
        $n = $r + 2;
        $x .= '<row r="' . $n . '">';
        foreach (array_values($fila) as $c => $v) {
            $ref = col($c) . $n;
            if ($v === null || $v === '') continue;
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
                $x .= '<c r="' . $ref . '" s="1"><v>' . (intdiv(strtotime($v . ' UTC'), 86400) + 25569) . '</v></c>';
            } elseif (is_numeric($v) && !preg_match('/^0\d/', $v)) {
                $x .= '<c r="' . $ref . '"><v>' . $v . '</v></c>';
            } else {
                $x .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . ex($v) . '</t></is></c>';
            }
        }
        $x .= '</row>';
    }
    return $x . '</sheetData></worksheet>';
}

$hojas = [
  'Categorias' => 'SELECT id AS id_categoria, nombre AS categoria FROM categorias ORDER BY id',
  'Productos' => 'SELECT id AS id_producto, nombre AS producto, categoria_id AS id_categoria, descripcion, precio FROM productos ORDER BY id',
  'Clientes' => 'SELECT id AS id_cliente, nombre AS cliente, ciudad FROM clientes ORDER BY id',
  'Proveedores' => 'SELECT id AS id_proveedor, nombre AS proveedor, ciudad FROM proveedores ORDER BY id',
  'Inventario' => 'SELECT id AS id_producto, stock, stock * precio AS valor_inventario FROM productos ORDER BY id',
  'Ventas' => 'SELECT v.id AS id_venta, v.fecha, v.cliente_id AS id_cliente, v.producto_id AS id_producto, v.cantidad, p.precio AS precio_unitario, v.total,
      ROUND(COALESCE(k.cu,0),2) AS costo_unitario, ROUND(v.cantidad*COALESCE(k.cu,0),2) AS costo_total, ROUND(v.total - v.cantidad*COALESCE(k.cu,0),2) AS margen
      FROM ventas v JOIN productos p ON p.id = v.producto_id
      LEFT JOIN (SELECT producto_id, SUM(total)/SUM(cantidad) AS cu FROM compras GROUP BY producto_id) k ON k.producto_id = v.producto_id
      ORDER BY v.fecha, v.id',
  'Compras' => 'SELECT x.id AS id_compra, x.fecha, x.proveedor_id AS id_proveedor, x.producto_id AS id_producto, x.cantidad, x.costo_unitario, x.total
      FROM compras x ORDER BY x.fecha, x.id',
];

$error = '';
if (isset($_GET['descargar'])) {
    if (!class_exists('ZipArchive')) {
        $error = 'Falta activar la extensión zip de PHP. En el panel de XAMPP: Apache → Config → PHP (php.ini), quita el ; de la línea extension=zip, guarda y reinicia Apache.';
    } else {
        $N = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $R = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $nombres = array_keys($hojas);
        $ct = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';
        $wb = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="' . $N . '" xmlns:r="' . $R . '"><sheets>';
        $rel = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        foreach ($nombres as $i => $nom) {
            $k = $i + 1;
            $ct .= '<Override PartName="/xl/worksheets/sheet' . $k . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $wb .= '<sheet name="' . $nom . '" sheetId="' . $k . '" r:id="rId' . $k . '"/>';
            $rel .= '<Relationship Id="rId' . $k . '" Type="' . $R . '/worksheet" Target="worksheets/sheet' . $k . '.xml"/>';
        }
        $ct .= '</Types>';
        $wb .= '</sheets></workbook>';
        $rel .= '<Relationship Id="rId' . (count($nombres) + 1) . '" Type="' . $R . '/styles" Target="styles.xml"/></Relationships>';
        $estilos = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="' . $N . '"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="14" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
        $raiz = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="' . $R . '/officeDocument" Target="xl/workbook.xml"/></Relationships>';

        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $ct);
        $zip->addFromString('_rels/.rels', $raiz);
        $zip->addFromString('xl/workbook.xml', $wb);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $rel);
        $zip->addFromString('xl/styles.xml', $estilos);
        foreach (array_values($hojas) as $i => $sql) {
            $st = $pdo->query($sql);
            $cab = [];
            for ($k = 0; $k < $st->columnCount(); $k++) $cab[] = $st->getColumnMeta($k)['name'];
            $zip->addFromString('xl/worksheets/sheet' . ($i + 1) . '.xml', hoja($cab, $st->fetchAll(PDO::FETCH_NUM)));
        }
        $zip->close();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="datos_agrocampo_' . date('Y-m-d') . '.xlsx"');
        header('Content-Length: ' . filesize($tmp));
        readfile($tmp);
        unlink($tmp);
        exit;
    }
}
panel_top('Exportar a Excel', 'exportar.php');
?>
<h1>Exportar a Excel</h1>
<?php if ($error): ?><p class="aviso"><?= e($error) ?></p><?php endif; ?>
<p></p>
<p>Hojas: <strong>Ventas, Compras, Productos, Clientes, Proveedores e Inventario</strong>. </p>
<p><a class="boton" href="?descargar=1">Descargar Excel de datos</a></p>
<?php panel_bottom();