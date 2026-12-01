<?php
session_start();
const IVA = 0.15;
function iva($sub) { return round($sub * IVA, 2); }
const TIENDA = 'AgroCampo';

const ADMIN_USER = 'admin';
const ADMIN_PASS = 'agro2026';

$pdo = new PDO('mysql:host=localhost;dbname=agroventas;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function top($titulo, $base = '') { $GLOBALS['BASE'] = $base; ?>
<!doctype html><html lang="es"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($titulo) ?> | <?= e(TIENDA) ?></title>
<link rel="stylesheet" href="<?= $base ?>assets/style.css">
<style>
.tienda{grid-template-columns:220px 1fr !important;padding:0 16px !important}
.cats{margin:26px 0 !important;position:sticky;top:16px}
.derecha .slider,.derecha .beneficios,.derecha .buscar{margin-left:20px !important;margin-right:0 !important}
.derecha .grid{padding:22px 0 56px 20px !important}
</style>
</head><body>
<header class="top" style="background-image:linear-gradient(90deg,rgba(20,83,45,.55),rgba(20,83,45,.1)),url(<?= $base ?>assets/img/barra.jpg);background-size:cover;background-position:center;padding:30px 5vw"><a class="logo" href="<?= $base ?>index.php"><svg width="26" height="26" viewBox="0 0 24 24" aria-hidden="true" style="vertical-align:-5px;margin-right:8px"><path d="M20 4C9 4 4 9 4 16c0 1.5.3 2.8.8 4C6 14 10 10 16 8c-4 3-7 7-8 12 1 .3 2.2.5 3.5.5C18 20.5 20 13 20 4z" fill="#ffc800"/></svg>AgroCampo</a>

<nav><a href="<?= $base ?>index.php">Catálogo</a><a href="<?= $base ?>admin/">Administrar</a><a href="<?= $base ?>carrito.php" onclick="if(window.cartToggle){cartToggle(true);return false}">Carrito (<?= array_sum($_SESSION['carrito'] ?? []) ?>)</a></nav></header>
<?php }

function bottom() { echo '<a class="wsp" href="https://wa.me/593XXXXXXXXX" aria-label="Escríbenos por WhatsApp"></a><footer class="foot" style="background-image:linear-gradient(90deg,rgba(20,83,45,.75),rgba(20,83,45,.35)),url(' . ($GLOBALS['BASE'] ?? '') . 'assets/img/barra.jpg);background-size:cover;background-position:center;border-top:6px solid #ffc800;padding:36px 5vw">' . e(TIENDA) . ', insumos para el agricultor ecuatoriano</footer></body></html>'; }
function requiere_admin() {
    if (empty($_SESSION['admin'])) { header('Location: index.php'); exit; }
}

function panel_top($titulo, $activo) {
    top($titulo, '../');
$items = ['dashboard.php' => 'Dashboard', 'pedidos.php' => 'Pedidos y pagos', 'ventas.php' => 'Ventas', 'compras.php' => 'Compras', 'index.php' => 'Productos', 'clientes.php' => 'Clientes', 'kardex.php' => 'Kárdex', 'reportes.php' => 'Reportes', 'exportar.php' => 'Exportar a Excel', 'importar.php' => 'Importar productos', 'importar_ventas.php' => 'Importar ventas'];
    echo '<div class="shell"><aside class="lateral" style="background-image:linear-gradient(180deg,rgba(20,83,45,.6),rgba(20,83,45,.3)),url(../assets/img/lateral.jpg);background-size:cover;background-position:center">';
    foreach ($items as $url => $txt) {
        echo '<a href="' . $url . '" class="' . ($activo === $url ? 'on' : '') . '">' . $txt . '</a>';
    }
    echo '<a href="index.php?salir=1">Cerrar sesión</a></aside><section class="contenido">';
}

function panel_bottom() { echo '</section></div>'; bottom(); }
function drawer() {
    global $pdo;
    $c = $_SESSION['carrito'] ?? []; $items = []; $total = 0;
    if ($c) {
        $in = implode(',', array_map('intval', array_keys($c)));
        foreach ($pdo->query("SELECT id, nombre, precio, stock, imagen FROM productos WHERE id IN ($in)") as $p) { $p['cant'] = $c[$p['id']]; $total += $p['cant'] * $p['precio']; $items[] = $p; }
    }
    $abrir = !empty($_SESSION['abrir']); unset($_SESSION['abrir']);
    $aviso = $_SESSION['aviso'] ?? ''; unset($_SESSION['aviso']);
    $volver = basename($_SERVER['PHP_SELF']) . '?' . ($_SERVER['QUERY_STRING'] ?? '');
    ?>
<style>
.drawer{display:flex;flex-direction:column;padding:0;overflow:visible}
.drawer>*:not(.tirador){margin:0}
.drawer .kc-cab{display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid #e3e8dc}
.drawer .kc-cab h2{margin:0;font-size:1.2rem;flex:1}
.drawer .kc-cab form{margin:0}
.drawer .kc-x{background:none;color:#1d2b1f;box-shadow:none;border:0;padding:2px 6px;font-size:1.3rem;line-height:1;text-transform:none;letter-spacing:0}
.drawer .kc-vaciar{background:#f2f4ef;color:#444;border:0;box-shadow:none;padding:7px 10px;font-size:.78rem;text-transform:none;letter-spacing:0;border-radius:4px}
.drawer .kc-lista{flex:1;min-height:0;overflow-y:auto;padding:0 16px}
.drawer .kc-lista>.aviso,.drawer .kc-lista>p{margin:12px 0}
.drawer .kc-item{display:grid;grid-template-columns:64px 1fr auto;gap:12px;align-items:start;padding:16px 0;border-bottom:1px solid #e3e8dc;margin:0}
.drawer .kc-img{width:64px;height:64px;border:1px solid #e3e8dc;background:#fff;display:grid;place-items:center;overflow:hidden}
.drawer .kc-img span{font-size:1.6rem;color:#9aa89a}
.drawer .kc-main{min-width:0}
.drawer .kc-nom{display:block;line-height:1.25}
.drawer .kc-ctl{display:flex;align-items:center;gap:12px;margin:8px 0 6px;flex-wrap:wrap}
.drawer .kc-qty{display:inline-flex;border:1px solid #cfd8c6;border-radius:4px;overflow:hidden}
.drawer .kc-qty button{background:#f2f6ee;color:#14532d;border:0;border-radius:0;box-shadow:none;padding:5px 12px;font-size:1.1rem;text-transform:none;letter-spacing:0}
.drawer .kc-qty button:hover{background:#e0eadb}
.drawer .kc-qty input{width:46px;text-align:center;border:0;border-radius:0;padding:5px 0;background:#fff}
.drawer .kc-del{background:none;color:#5b6b57;box-shadow:none;border:0;padding:0;font-size:.85rem;text-transform:none;letter-spacing:0;display:inline-flex;align-items:center;gap:4px}
.drawer .kc-del:hover{background:none;color:#b3361f}
.drawer .kc-disp{color:#2e7d32;font-size:.8rem}
.drawer .kc-pr{text-align:right}
.drawer .kc-pr strong{display:block;color:#14532d;font-size:1.1rem;white-space:nowrap}
.drawer .kc-pr small{color:#6b786b;font-size:.78rem;white-space:nowrap}
.drawer .kc-pie{border-top:1px solid #d5dccb;padding:16px;background:#fff}
.drawer .kc-fl{display:flex;justify-content:space-between;padding:3px 0}
.drawer .kc-tt{font-weight:700;font-size:1.15rem}
.drawer .kc-pie small{display:block;color:#6b786b;margin:8px 0 14px}
.drawer .kc-pie .boton{display:block;text-align:center}
</style>
    <div id="cart" class="drawer<?= $abrir ? ' on' : '' ?>">
      <button type="button" class="tirador" onclick="cartToggle()" aria-label="Mostrar u ocultar el carrito"><span class="flecha"></span><b><?= array_sum($c) ?></b></button>
      <div class="kc-cab">
        <button type="button" class="kc-x" onclick="cartToggle(false)" aria-label="Cerrar">✕</button>
        <h2>Carrito (<?= count($items) ?>)</h2>
        <?php if ($items): ?><form method="post" action="carrito.php"><input type="hidden" name="volver" value="<?= e($volver) ?>"><input type="hidden" name="accion" value="vaciar"><button class="kc-vaciar" onclick="guardarScroll()">Vaciar carrito</button></form><?php endif; ?>
      </div>
      <div class="kc-lista">
        <?php if ($aviso): ?><p class="aviso"><?= e($aviso) ?></p><?php endif; ?>
        <?php if (!$items): ?><p>Aún no has agregado productos.</p><?php endif; ?>
        <?php foreach ($items as $p): ?>
        <form method="post" action="carrito.php" class="kc-item" novalidate>
          <input type="hidden" name="volver" value="<?= e($volver) ?>"><input type="hidden" name="id" value="<?= $p['id'] ?>"><input type="hidden" name="accion" value="fijar">
          <div class="kc-img"><?php if ($p['imagen']): ?><img src="uploads/<?= e($p['imagen']) ?>" alt="" width="64" height="64" style="width:64px;height:64px;object-fit:contain"><?php else: ?><span><?= e(mb_substr($p['nombre'], 0, 1)) ?></span><?php endif; ?></div>
          <div class="kc-main">
            <strong class="kc-nom"><?= e($p['nombre']) ?></strong>
            <div class="kc-ctl">
              <span class="kc-qty"><button type="button" onclick="cambiar(this,-1)" aria-label="Restar uno">−</button><input type="number" name="cant" value="<?= $p['cant'] ?>" onchange="guardarScroll();this.form.submit()"><button type="button" onclick="cambiar(this,1)" aria-label="Sumar uno">+</button></span>
              <button type="button" class="kc-del" onclick="this.form.accion.value='quitar';guardarScroll();this.form.submit()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 10v6M14 10v6"/></svg> Eliminar</button>
            </div>
            <small class="kc-disp">Disponible: <?= (int)$p['stock'] ?> unidades</small>
          </div>
          <div class="kc-pr"><strong>$<?= number_format($p['cant'] * $p['precio'], 2) ?></strong><small>$<?= number_format($p['precio'], 2) ?> c/u</small></div>
        </form>
        <?php endforeach; ?>
      </div>
      <?php if ($items): ?>
      <div class="kc-pie">
        <div class="kc-fl"><span>Subtotal</span><span>$<?= number_format($total, 2) ?></span></div>
        <div class="kc-fl"><span>IVA <?= (int)(IVA * 100) ?>%</span><span>$<?= number_format(iva($total), 2) ?></span></div>
        <div class="kc-fl kc-tt"><span>Total</span><span>$<?= number_format($total + iva($total), 2) ?></span></div>
        <small>El envío se coordina con el vendedor.</small>
        <a class="boton" href="checkout.php">Finalizar compra</a>
      </div>
      <?php endif; ?>
    </div>
    <script>
    function cartToggle(f){var d=document.getElementById('cart');var on=(f===undefined)?!d.classList.contains('on'):f;d.classList.toggle('on',on);document.body.classList.toggle('cartopen',on);}
    function guardarScroll(){sessionStorage.setItem('sy',window.scrollY);}
    function cambiar(b,d){var f=b.closest('form'),i=f.querySelector('input[name=cant]');i.value=Math.max(0,(+i.value||0)+d);guardarScroll();f.submit();}
    (function(){var y=sessionStorage.getItem('sy');if(y!==null){window.scrollTo(0,+y);sessionStorage.removeItem('sy');}})();
    document.addEventListener('keydown',function(e){if(e.key==='Escape')cartToggle(false);});
    <?php if ($abrir) echo "document.body.classList.add('cartopen');"; ?>
    </script>
    <?php
}