<?php
require '../config.php';
requiere_admin();
$tipo = in_array($_GET['tipo'] ?? '', ['compras', 'inventario', 'pedidos']) ? $_GET['tipo'] : 'ventas';
$desde = $_GET['desde'] ?? ''; $hasta = $_GET['hasta'] ?? '';
$w = []; $par = [];
if ($desde !== '') { $w[] = 'x.fecha >= ?'; $par[] = $desde; }
if ($hasta !== '') { $w[] = 'x.fecha <= ?'; $par[] = $hasta; }
$where = $w ? 'WHERE ' . implode(' AND ', $w) : '';
if ($tipo === 'compras') {
    $titulo = 'Reporte de compras';
    $cab = ['Fecha', 'Proveedor', 'Producto', 'Cantidad', 'Costo unit.', 'Total'];
    $sql = "SELECT x.fecha, pr.nombre, p.nombre, x.cantidad, x.costo_unitario, x.total FROM compras x JOIN proveedores pr ON pr.id = x.proveedor_id JOIN productos p ON p.id = x.producto_id $where ORDER BY x.fecha DESC, x.id DESC";
} elseif ($tipo === 'pedidos') {
    $titulo = 'Reporte de pedidos (facturas)';
    $cab = ['Comprobante', 'Fecha', 'Cliente', 'Medio de pago', 'Estado', 'Total'];
    $w2 = str_replace('x.fecha', 'DATE(x.fecha)', $where);
    $w2 = $w2 ? $w2 . " AND x.estado_pago <> 'Anulado'" : "WHERE x.estado_pago <> 'Anulado'";
    $sql = "SELECT LPAD(x.id,6,'0'), DATE(x.fecha), x.nombre, x.metodo_pago, x.estado_pago, x.total FROM pedidos x $w2 ORDER BY x.id DESC";
} elseif ($tipo === 'inventario') {
    $titulo = 'Reporte de inventario'; $par = [];
    $cab = ['Producto', 'Categoría', 'Stock', 'Precio', 'Valor en inventario'];
    $sql = 'SELECT p.nombre, c.nombre, p.stock, p.precio, p.stock * p.precio FROM productos p JOIN categorias c ON c.id = p.categoria_id ORDER BY p.nombre';
} else {
    $titulo = 'Reporte de ventas';
    $cab = ['Fecha', 'Cliente', 'Producto', 'Cantidad', 'Total'];
    $sql = "SELECT x.fecha, cl.nombre, p.nombre, x.cantidad, x.total FROM ventas x JOIN clientes cl ON cl.id = x.cliente_id JOIN productos p ON p.id = x.producto_id $where ORDER BY x.fecha DESC, x.id DESC";
}
$st = $pdo->prepare($sql); $st->execute($par);
$filas = $st->fetchAll(PDO::FETCH_NUM);
$total = array_sum(array_column($filas, count($cab) - 1));
if (isset($_GET['csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="reporte_' . $tipo . '.csv"');
    $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF"); fputcsv($o, $cab, ';');
    foreach ($filas as $f) fputcsv($o, $f, ';');
    exit;
}
function celda($c) { return is_numeric($c) && strpos((string)$c, '.') !== false ? number_format($c, 2) : e($c); }
$qs = http_build_query(['tipo' => $tipo, 'desde' => $desde, 'hasta' => $hasta]);
panel_top('Reportes', 'reportes.php');
?>
<h1><?= e($titulo) ?></h1>
<div class="filtros pestanas">
  <a href="?tipo=ventas" class="<?= $tipo === 'ventas' ? 'on' : '' ?>">Ventas</a>
  <a href="?tipo=compras" class="<?= $tipo === 'compras' ? 'on' : '' ?>">Compras</a>
  <a href="?tipo=inventario" class="<?= $tipo === 'inventario' ? 'on' : '' ?>">Inventario</a>
  <a href="?tipo=pedidos" class="<?= $tipo === 'pedidos' ? 'on' : '' ?>">Pedidos</a>
</div>
<?php if ($tipo !== 'inventario'): ?>
<form class="fechas" method="get">
  <input type="hidden" name="tipo" value="<?= e($tipo) ?>">
  <label>Desde <input type="date" name="desde" value="<?= e($desde) ?>"></label>
  <label>Hasta <input type="date" name="hasta" value="<?= e($hasta) ?>"></label>
  <button>Filtrar</button> <a href="?tipo=<?= e($tipo) ?>">Quitar filtro</a>
</form>
<?php endif; ?>
<p class="acciones"><a href="?<?= e($qs) ?>&csv=1">Descargar en Excel (CSV)</a> <button type="button" onclick="window.print()">Imprimir</button></p>
<div class="tabla"><table>
  <tr><?php foreach ($cab as $c): ?><th><?= e($c) ?></th><?php endforeach; ?></tr>
  <?php foreach ($filas as $f): ?><tr><?php foreach ($f as $c): ?><td><?= celda($c) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
  <?php if (!$filas): ?><tr><td colspan="<?= count($cab) ?>">No hay datos en este período.</td></tr><?php endif; ?>
  <tr><td colspan="<?= count($cab) - 1 ?>"><strong>Total</strong></td><td><strong>$<?= number_format($total, 2) ?></strong></td></tr>
</table></div>
<?php panel_bottom();