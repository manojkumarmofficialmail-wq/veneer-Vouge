<?php
function product_card(array $p): string {
    global $CATEGORIES;
    $href = url('product.php?id=' . rawurlencode($p['id']));
    $hasSecond = count($p['images']) > 1;
    ob_start(); ?>
    <article class="card reveal" data-cat="<?= e($p['cat']) ?>" data-price="<?= (int)$p['price'] ?>" data-name="<?= e(strtolower($p['name'] . ' ' . $p['material'] . ' ' . $p['code'])) ?>">
      <a class="card__media<?= $hasSecond ? ' has-alt' : '' ?>" href="<?= e($href) ?>">
        <img src="<?= e(img($p['images'][0])) ?>" alt="<?= e($p['name']) ?>" loading="lazy" width="600" height="800">
        <?php if ($hasSecond): ?><img class="alt" src="<?= e(img($p['images'][1])) ?>" alt="" loading="lazy" aria-hidden="true"><?php endif; ?>
        <?php if ($p['mrp'] > $p['price']): ?><span class="tag tag--sale">Save <?= round(100 - $p['price'] * 100 / $p['mrp']) ?>%</span>
        <?php elseif ($p['stock'] === 'order'): ?><span class="tag">Made to order</span>
        <?php else: ?><span class="tag tag--ready">Ready to ship</span><?php endif; ?>
      </a>
      <div class="card__body">
        <p class="card__cat"><?= e($CATEGORIES[$p['cat']]['name']) ?><?= $p['code'] ? ' · No. ' . e($p['code']) : '' ?></p>
        <h3 class="card__title"><a href="<?= e($href) ?>"><?= e($p['name']) ?></a></h3>
        <div class="card__foot">
          <span class="price"><?= inr($p['price']) ?><?php if ($p['mrp'] > $p['price']): ?> <s><?= inr($p['mrp']) ?></s><?php endif; ?></span>
          <button class="card__add" type="button" data-add="<?= e($p['id']) ?>" aria-label="Add <?= e($p['name']) ?> to cart">
            <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
          </button>
        </div>
      </div>
    </article>
    <?php return ob_get_clean();
}

/** Minimal product data for the JS cart (id → name, price, image, url). */
function products_for_js(): string {
    global $PRODUCTS;
    $out = [];
    foreach ($PRODUCTS as $p) {
        $out[$p['id']] = ['name' => $p['name'], 'price' => $p['price'], 'img' => img($p['images'][0]),
                          'url' => url('product.php?id=' . rawurlencode($p['id'])), 'stock' => $p['stock']];
    }
    return '<script>window.VV_PRODUCTS=' . json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . ';window.VV_SHIP=' .
        json_encode(['flat' => SHIPPING_FLAT, 'freeAbove' => FREE_SHIPPING_ABOVE, 'maxQty' => MAX_QTY_PER_ITEM]) . ';</script>';
}
