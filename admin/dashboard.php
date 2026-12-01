<?php
require '../config.php';
requiere_admin();
$desde = $_GET['desde'] ?? ''; $hasta = $_GET['hasta'] ?? '';
$w = []; $par = [];
if ($desde !== '') { $w[] = 'v.fecha >= ?'; $par[] = $desde; }
if ($hasta !== '') { $w[] = 'v.fecha <= ?'; $par[] = $hasta; }
$where = $w ? 'WHERE ' . implode(' AND ', $w) : '';
function consulta($pdo, $sql, $par) { $s = $pdo->prepare($sql); $s->execute($par); return $s->fetchAll(); }
$k = consulta($pdo, "SELECT COUNT(*) n, COALESCE(SUM(v.total),0) t, COALESCE(AVG(v.total),0) m FROM ventas v $where", $par)[0];
$mes = consulta($pdo, "SELECT DATE_FORMAT(v.fecha,'%Y-%m') mes, SUM(v.total) t FROM ventas v $where GROUP BY mes ORDER BY mes", $par);
$cat = consulta($pdo, "SELECT c.nombre, SUM(v.total) t FROM ventas v JOIN productos p ON p.id = v.producto_id JOIN categorias c ON c.id = p.categoria_id $where GROUP BY c.id ORDER BY t DESC", $par);
$top = consulta($pdo, "SELECT p.nombre, SUM(v.cantidad) cant FROM ventas v JOIN productos p ON p.id = v.producto_id $where GROUP BY p.id ORDER BY cant DESC LIMIT 5", $par);
$cli = consulta($pdo, "SELECT c.nombre, SUM(v.total) t FROM ventas v JOIN clientes c ON c.id = v.cliente_id $where GROUP BY c.id ORDER BY t DESC LIMIT 5", $par);
$ciu = consulta($pdo, "SELECT COALESCE(NULLIF(c.ciudad,''),'Sin ciudad') lugar, SUM(v.total) t FROM ventas v JOIN clientes c ON c.id = v.cliente_id $where GROUP BY lugar ORDER BY t DESC LIMIT 6", $par);
$nBajo = $pdo->query('SELECT COUNT(*) FROM productos WHERE stock < 20')->fetchColumn();
$bajo = $pdo->query('SELECT nombre, stock FROM productos WHERE stock < 20 ORDER BY stock LIMIT 8')->fetchAll();
panel_top('Dashboard', 'dashboard.php');
?>
<h1>Dashboard de ventas</h1>
<form class="fechas" method="get">
  <label>Desde <input type="date" name="desde" value="<?= e($desde) ?>"></label>
  <label>Hasta <input type="date" name="hasta" value="<?= e($hasta) ?>"></label>
  <button>Filtrar</button> <a href="dashboard.php">Quitar filtro</a>
</form>
<?php if (!$k['n']): ?><p class="aviso">No hay ventas en este período. Importa ventas o cambia las fechas.</p><?php endif; ?>
<div class="kpis">
  <div class="kpi"><span>Ventas totales</span><strong>$<?= number_format($k['t'], 2) ?></strong></div>
  <div class="kpi"><span>Número de ventas</span><strong><?= $k['n'] ?></strong></div>
  <div class="kpi"><span>Venta promedio</span><strong>$<?= number_format($k['m'], 2) ?></strong></div>
  <div class="kpi alerta"><span>Productos con stock bajo</span><strong><?= $nBajo ?></strong></div>
</div>
<<div class="graficos">
  <div class="caja"><h2>Ventas por mes</h2><div class="lienzo"><canvas id="gMes"></canvas></div></div>
  <div class="caja"><h2>Ventas por categoría</h2><div class="lienzo"><canvas id="gCat"></canvas></div></div>
  <div class="caja"><h2>Productos más vendidos (unidades)</h2><div class="lienzo"><canvas id="gTop"></canvas></div></div>
  <div class="caja"><h2>Mejores clientes</h2><div class="lienzo"><canvas id="gCli"></canvas></div></div>
  <div class="caja"><h2>Ventas por ciudad</h2><div class="lienzo"><canvas id="gCiu"></canvas></div></div>
  <div class="caja"><h2>Por reabastecer</h2>
    <ul class="bajo"><?php foreach ($bajo as $b): ?><li><span><?= e($b['nombre']) ?></span><strong><?= (int)$b['stock'] ?></strong></li><?php endforeach; ?>
    <?php if (!$bajo): ?><li>Todo el inventario está bien.</li><?php endif; ?></ul></div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const P = ['#2f9e44', '#ffc800', '#e8412d', '#1c9aa8', '#14532d', '#8bd450'];
Chart.defaults.font.family = "'Times New Roman', Times, serif";
const L = (a, k) => a.map(x => x[k]), V = (a, k) => a.map(x => +x[k]);
const sinLeyenda = {maintainAspectRatio: false, plugins: {legend: {display: false}}};
const horizontal = {indexAxis: 'y', maintainAspectRatio: false, plugins: {legend: {display: false}},
  scales: {x: {beginAtZero: true}, y: {ticks: {callback: function (v) { var t = this.getLabelForValue(v); return t.length > 22 ? t.slice(0, 21) + '…' : t; }}}}};
const dMes = <?= json_encode($mes) ?>, dCat = <?= json_encode($cat) ?>, dTop = <?= json_encode($top) ?>,
      dCli = <?= json_encode($cli) ?>, dCiu = <?= json_encode($ciu) ?>;
new Chart(gMes, {type: 'line', data: {labels: L(dMes, 'mes'), datasets: [{data: V(dMes, 't'), borderColor: P[0], backgroundColor: 'rgba(31,162,90,.18)', fill: true, tension: .3}]}, options: sinLeyenda});
new Chart(gCat, {type: 'doughnut', data: {labels: L(dCat, 'nombre'), datasets: [{data: V(dCat, 't'), backgroundColor: P}]}, options: {maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}}}});
new Chart(gTop, {type: 'bar', data: {labels: L(dTop, 'nombre'), datasets: [{data: V(dTop, 'cant'), backgroundColor: P[1]}]}, options: horizontal});
new Chart(gCli, {type: 'bar', data: {labels: L(dCli, 'nombre'), datasets: [{data: V(dCli, 't'), backgroundColor: P[2]}]}, options: horizontal});
new Chart(gCiu, {type: 'bar', data: {labels: L(dCiu, 'lugar'), datasets: [{data: V(dCiu, 't'), backgroundColor: P[3]}]}, options: sinLeyenda});
</script>
<?php panel_bottom();