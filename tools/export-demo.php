<?php
/**
 * Builds a static, PHP-free client preview of the site into ../demo/
 * Usage (with the local server running on :8000):
 *   tools\php\php.exe -c tools\php\php.ini tools\export-demo.php
 * Cart works (browser storage); checkout & contact show a demo thank-you page.
 */
$root = dirname(__DIR__);
$site = $root . '/website';
$out  = $root . '/demo';
$base = 'http://localhost:8000/';
require $site . '/includes/config.php';
require $site . '/includes/products.php';

function rrmdir($d) { if (!is_dir($d)) return; foreach (scandir($d) as $f) if ($f !== '.' && $f !== '..') { $p = "$d/$f"; is_dir($p) ? rrmdir($p) : unlink($p); } @rmdir($d); }
function rcopy($s, $d) { @mkdir($d, 0777, true); foreach (scandir($s) as $f) if ($f !== '.' && $f !== '..') { is_dir("$s/$f") ? rcopy("$s/$f", "$d/$f") : copy("$s/$f", "$d/$f"); } }

/** Map a site-absolute path ("/shop.php?cat=x#y") to a static file name. */
function map_path(string $p): string {
    $frag = '';
    if (($h = strpos($p, '#')) !== false) { $frag = substr($p, $h); $p = substr($p, 0, $h); }
    $q = [];
    if (($qm = strpos($p, '?')) !== false) { parse_str(html_entity_decode(substr($p, $qm + 1)), $q); $p = substr($p, 0, $qm); }
    if (str_starts_with($p, 'assets/')) return $p . $frag;
    if ($p === '' || $p === 'index.php') return 'index.html' . $frag;
    if ($p === 'shop.php') return (!empty($q['cat']) ? 'shop-' . $q['cat'] . '.html' : 'shop.html') . $frag;
    if ($p === 'product.php' && !empty($q['id'])) return 'product-' . $q['id'] . '.html' . $frag;
    if (str_ends_with($p, '.php')) return substr($p, 0, -4) . '.html' . $frag;
    return $p . $frag;
}

$demoHead = <<<'HTML'
<script>
/* DEMO BUILD: no server. Checkout and forms go to a demo thank-you page. */
window.VV_DEMO = true;
(function(){
  var f = window.fetch;
  window.fetch = function(u, o){
    if (String(u).indexOf('api/') !== -1) {
      try { localStorage.removeItem('vv_cart'); } catch(e){}
      return Promise.resolve(new Response(JSON.stringify({mode:'offline', ref:'DEMO-1001', redirect:'thank-you.html'}), {status:200, headers:{'Content-Type':'application/json'}}));
    }
    return f.apply(this, arguments);
  };
  document.addEventListener('submit', function(e){
    if (e.target.matches('[data-checkout]')) return;
    e.preventDefault(); location.href = 'thank-you.html';
  });
})();
</script>
HTML;
$demoBadge = '<div style="position:fixed;left:16px;bottom:16px;z-index:80;background:rgba(43,24,16,.88);color:#E2C57E;font:600 12px/1 Manrope,sans-serif;letter-spacing:.08em;padding:9px 14px;border-radius:999px;backdrop-filter:blur(8px)">DESIGN PREVIEW · Payments activate on launch</div>';

function convert(string $html, string $head, string $badge): string {
    $html = str_replace(['window.VV_BASE = "/"', 'window.VV_BASE = "\/"'], 'window.VV_BASE = ""', $html);
    // every quoted / attribute value that starts with a single "/" is a site path
    $html = preg_replace_callback('~(?<=["\'(])/(?!/)([^"\'()\s<>]*)~', fn($m) => map_path($m[1]), $html);
    $html = str_replace('</head>', $head . "\n</head>", $html);
    return str_replace('</body>', $badge . "\n</body>", $html);
}
function grab(string $url): string {
    $h = @file_get_contents($url);
    if ($h === false) { fwrite(STDERR, "FAILED: $url\n"); exit(1); }
    return $h;
}

rrmdir($out);
@mkdir($out, 0777, true);
rcopy($site . '/assets', $out . '/assets');
foreach (['main.js', 'checkout.js'] as $js) {
    $f = "$out/assets/js/$js";
    file_put_contents($f, str_replace(['cart.php', 'checkout.php'], ['cart.html', 'checkout.html'], file_get_contents($f)));
}

$pages = ['' => 'index.html', 'shop.php' => 'shop.html', 'cart.php' => 'cart.html', 'checkout.php' => 'checkout.html',
          'about.php' => 'about.html', 'contact.php' => 'contact.html', 'policies.php' => 'policies.html'];
foreach (array_keys($CATEGORIES) as $c) $pages["shop.php?cat=$c"] = "shop-$c.html";
foreach ($PRODUCTS as $p) $pages['product.php?id=' . rawurlencode($p['id'])] = 'product-' . $p['id'] . '.html';

foreach ($pages as $src => $dst) {
    file_put_contents("$out/$dst", convert(grab($base . $src), $demoHead, $demoBadge));
    echo "  $dst\n";
}

// Demo thank-you page built from the order page template
$ty = grab($base . 'order-success.php');
$ty = preg_replace('~<h1>Order not found</h1>\s*<p class="muted">.*?</p>~s',
    '<div class="success-mark" aria-hidden="true"><svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="m15 27 7 7 15-15"/></svg></div>'
    . '<h1>Thank you!</h1><p class="lead muted">This is a design preview. On the live site, orders are saved, the owner is notified, and customers pay securely through Razorpay.</p>', $ty);
$ty = str_replace('Back to the collection', 'Continue browsing', $ty);
file_put_contents("$out/thank-you.html", convert($ty, $demoHead, $demoBadge));
echo "  thank-you.html\n";

file_put_contents("$out/README.txt", "Veneer & Vogue - static design preview\r\nOpen index.html in a browser, or upload this folder to any static host.\r\nCart works; checkout and forms are simulated. The real store (with payments and admin) is in the website/ folder.\r\n");
echo "Done: " . (count($pages) + 1) . " pages -> $out\n";
