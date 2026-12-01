<?php
require 'config.php';
$cats = $pdo->query('SELECT c.*, COUNT(p.id) n FROM categorias c LEFT JOIN productos p ON p.categoria_id = c.id GROUP BY c.id ORDER BY c.nombre')->fetchAll();
$cat = (int)($_GET['cat'] ?? 0);
$q = trim($_GET['q'] ?? '');
$where = []; $par = [];
if ($cat) { $where[] = 'p.categoria_id = ?'; $par[] = $cat; }
if ($q !== '') { $where[] = '(p.nombre LIKE ? OR p.descripcion LIKE ?)'; $par[] = "%$q%"; $par[] = "%$q%"; }
$sql = 'SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON c.id = p.categoria_id'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY p.id DESC';
$st = $pdo->prepare($sql); $st->execute($par);
$productos = $st->fetchAll();
top('Catálogo');
?>
<div class="tienda">
  <aside class="cats">
    <h3>Categorías</h3>
    <a href="index.php" class="<?= $cat ? '' : 'on' ?>">Todos los productos</a>
    <?php foreach ($cats as $c): ?>
      <a href="?cat=<?= $c['id'] ?>" class="<?= $cat == $c['id'] ? 'on' : '' ?>"><?= e($c['nombre']) ?></a>
    <?php endforeach; ?>
  </aside>
  <div class="derecha">
    <?php if (!$cat && $q === ''): ?>
        
        <section class="slider" id="slider">
      <div class="slide" style="background-image:url('assets/img/slide1.jpg')"><div>
        <h1>Implementos e insumos para tu cosecha</h1>
        <p>Semillas, fertilizantes y herramientas con entrega en tu finca.</p></div></div>
      <div class="slide" style="background-image:url('assets/img/slide2.jpg')"><div>
        <h1>Fertilizantes para cada cultivo</h1>
        <p>Nutre tu suelo y mejora el rendimiento de tu siembra.</p></div></div>
      <div class="slide" style="background-image:url('assets/img/slide3.jpg')"><div>
        <h1>Riego para todo el año</h1>
        <p>Mangueras, cintas de goteo y bombas de agua.</p></div></div>
      <div class="puntos"></div>
    </section>
    <div class="beneficios">
      <div><strong>Entrega en tu finca</strong><span>Coordinamos el envío contigo</span></div>
      <div><strong>Paga como prefieras</strong><span>Tarjeta, transferencia o contra entrega</span></div>
      <div><strong>Compra segura</strong><span>No guardamos el número completo de tu tarjeta</span></div>
    </div>
    <script>
    (function () {
      var s = document.querySelectorAll('#slider .slide'), box = document.querySelector('#slider .puntos'), i = 0, t;
      s.forEach(function (_, n) {
        var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Imagen ' + (n + 1));
        b.onclick = function () { ir(n); reiniciar(); }; box.appendChild(b);
      });
      var pts = box.children;
      function ir(n) { s[i].classList.remove('on'); pts[i].classList.remove('on'); i = n; s[i].classList.add('on'); pts[i].classList.add('on'); }
      function reiniciar() {
        clearInterval(t);
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) t = setInterval(function () { ir((i + 1) % s.length); }, 5000);
      }
      ir(0); reiniciar();
    })();
    </script>
    <?php endif; ?>
    <form class="buscar" method="get">
      <input name="q" value="<?= e($q) ?>" placeholder="Busca semillas, urea, fumigadora...">
      <?php if ($cat): ?><input type="hidden" name="cat" value="<?= $cat ?>"><?php endif; ?>
      <button>Buscar</button>
    </form>
    <main class="grid">
      <?php if (!$productos): ?><p class="vacio">No encontramos productos con esa búsqueda.</p><?php endif; ?>
      <?php foreach ($productos as $p): ?>
      <article class="sobre c<?= $p['categoria_id'] % 5 ?>">
        <div class="foto">
          <?php if ($p['imagen']): ?><img src="uploads/<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>">
          <?php else: ?><span><?= e(mb_substr($p['nombre'], 0, 1)) ?></span><?php endif; ?>
        </div>
        <div class="info">
          <small><?= e($p['categoria']) ?></small>
          <h2><?= e($p['nombre']) ?></h2>
          <p><?= e($p['descripcion']) ?></p>
          <div class="pie"><strong>$<?= number_format($p['precio'], 2) ?></strong>
            <em><?= (int)$p['stock'] > 0 ? (int)$p['stock'] . ' disponibles' : 'Agotado' ?></em></div>
          <form method="post" action="carrito.php" class="agregar" novalidate>
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <input type="hidden" name="volver" value="<?= e(basename($_SERVER['PHP_SELF']) . '?' . ($_SERVER['QUERY_STRING'] ?? '')) ?>">
            <input type="number" name="cant" value="1">
            <button name="accion" value="agregar" <?= (int)$p['stock'] > 0 ? '' : 'disabled' ?>>Agregar</button>
          </form>
        </div>
      </article>
      <?php endforeach; ?>
    </main>
  </div>
</div>
<?php drawer(); bottom();
