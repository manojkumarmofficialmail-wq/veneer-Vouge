<?php
require __DIR__ . '/includes/bootstrap.php';
$p = vv_product((string)($_GET['id'] ?? ''));
if (!$p) { http_response_code(404); $pageTitle = 'Not found — ' . SITE_NAME; require __DIR__ . '/includes/header.php'; ?>
  <section class="section"><div class="wrap center"><h1>Piece not found</h1><p class="muted">It may have found a new home already.</p><a class="btn btn--dark" href="<?= e(url('shop.php')) ?>">Back to the collection</a></div></section>
<?php require __DIR__ . '/includes/footer.php'; exit; }

$active = $p['cat'] === 'portraits' ? 'portrait' : ($p['cat'] === 'mementos' ? 'gifting' : 'shop');
$pageTitle = $p['name'] . ' — ' . SITE_NAME;
$pageDesc = $p['short'];
$ogImage = img($p['images'][0]);
$related = array_slice(array_values(array_filter(vv_products_in($p['cat']), fn($r) => $r['id'] !== $p['id'])), 0, 4);
if (count($related) < 4) {
    foreach ($PRODUCTS as $r) { if (count($related) >= 4) break; if ($r['id'] !== $p['id'] && !in_array($r, $related, true) && !empty($r['featured'])) $related[] = $r; }
}
require __DIR__ . '/includes/header.php';
?>
<script type="application/ld+json"><?= json_encode([
  '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['name'], 'description' => $p['desc'],
  'image' => array_map(fn($i) => SITE_URL . img($i), $p['images']), 'sku' => $p['code'] ?: $p['id'],
  'brand' => ['@type' => 'Brand', 'name' => SITE_NAME],
  'offers' => ['@type' => 'Offer', 'priceCurrency' => 'INR', 'price' => $p['price'],
               'availability' => $p['stock'] === 'ready' ? 'https://schema.org/InStock' : 'https://schema.org/PreOrder'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<section class="section section--tight">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= e(url()) ?>">Home</a><span>/</span><a href="<?= e(url('shop.php?cat=' . $p['cat'])) ?>"><?= e($CATEGORIES[$p['cat']]['name']) ?></a><span>/</span><?= e($p['name']) ?></nav>
    <div class="pdp">
      <div class="pdp__gallery" data-gallery>
        <div class="pdp__main">
          <img src="<?= e(img($p['images'][0])) ?>" alt="<?= e($p['name']) ?>" data-main>
        </div>
        <?php if (count($p['images']) > 1): ?>
        <div class="pdp__thumbs">
          <?php foreach ($p['images'] as $k => $im): ?>
            <button class="<?= $k === 0 ? 'is-active' : '' ?>" data-thumb="<?= e(img($im)) ?>" aria-label="View image <?= $k + 1 ?>"><img src="<?= e(img($im)) ?>" alt="" loading="lazy"></button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <div class="pdp__info">
        <p class="eyebrow"><?= e($CATEGORIES[$p['cat']]['name']) ?><?= $p['code'] ? ' · No. ' . e($p['code']) : '' ?></p>
        <h1><?= e($p['name']) ?></h1>
        <p class="pdp__short"><?= e($p['short']) ?></p>
        <div class="pdp__price">
          <span class="price price--lg"><?= inr($p['price']) ?></span>
          <?php if ($p['mrp'] > $p['price']): ?><s><?= inr($p['mrp']) ?></s><span class="tag tag--sale tag--inline">Save <?= inr($p['mrp'] - $p['price']) ?></span><?php endif; ?>
          <small class="muted">Inclusive of all taxes</small>
        </div>
        <p class="stock <?= $p['stock'] === 'ready' ? 'stock--ready' : '' ?>">
          <?= $p['stock'] === 'ready' ? '● Ready to ship: dispatched in 3–5 working days' : '● Made to order: crafted for you in 4–10 weeks' ?>
        </p>

        <div class="buy">
          <div class="qty" data-qty>
            <button type="button" data-step="-1" aria-label="Decrease">−</button>
            <input type="number" value="1" min="1" max="<?= MAX_QTY_PER_ITEM ?>" aria-label="Quantity" data-qty-input>
            <button type="button" data-step="1" aria-label="Increase">+</button>
          </div>
          <button class="btn btn--dark btn--grow" data-add="<?= e($p['id']) ?>" data-with-qty>Add to Cart</button>
        </div>
        <button class="btn btn--gold btn--block" data-buy-now="<?= e($p['id']) ?>">Buy Now</button>
        <a class="btn btn--ghost-dark btn--block" href="<?= e(whatsapp_link('Hello, I am interested in ' . $p['name'] . ($p['code'] ? ' (No. ' . $p['code'] . ')' : '') . '. ' . SITE_URL . url('product.php?id=' . $p['id']))) ?>" target="_blank" rel="noopener">Ask about this piece on WhatsApp</a>

        <dl class="specs">
          <div><dt>Material</dt><dd><?= e($p['material']) ?></dd></div>
          <?php if ($p['code']): ?><div><dt>Catalogue No.</dt><dd><?= e($p['code']) ?></dd></div><?php endif; ?>
          <div><dt>Origin</dt><dd>Handcrafted in South India</dd></div>
          <div><dt>Size</dt><dd>Available in multiple sizes: ask us</dd></div>
        </dl>

        <details class="acc" open><summary>About this piece</summary><p><?= e($p['desc']) ?></p></details>
        <details class="acc"><summary>Shipping &amp; packaging</summary><p>Every piece is wrapped, cushioned and packed in a custom wooden crate or a double-walled box, then shipped fully insured with tracking. Shipping is free on orders above <?= inr(FREE_SHIPPING_ABOVE) ?>. International shipping is available on request.</p></details>
        <details class="acc"><summary>Care</summary><p>Dust with a soft dry brush. Keep away from direct sunlight and moisture. Wood: an occasional wipe with a few drops of linseed oil. Bronze: wipe with a dry cloth; avoid chemical cleaners.</p></details>
        <p class="pdp__note muted">Because every piece is handmade, small variations in grain, tone and detail make each one unique. Photographs show a representative piece.</p>
      </div>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="section section--ivory">
  <div class="wrap">
    <header class="section__head section__head--row reveal"><h2>You may <em>also love</em></h2><a class="link-arrow" href="<?= e(url('shop.php?cat=' . $p['cat'])) ?>">See the collection</a></header>
    <div class="grid"><?php foreach ($related as $r) echo product_card($r); ?></div>
  </div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
