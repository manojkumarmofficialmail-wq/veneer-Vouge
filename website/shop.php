<?php
require __DIR__ . '/includes/bootstrap.php';
$active = 'shop';
$cat = $_GET['cat'] ?? '';
if ($cat !== '' && !isset($CATEGORIES[$cat])) $cat = '';
if ($cat === 'mementos') $active = 'gifting';
$pageTitle = ($cat ? $CATEGORIES[$cat]['name'] . ' — ' : 'Shop All — ') . SITE_NAME;
$pageDesc = $cat ? $CATEGORIES[$cat]['blurb'] . ' Shop online at Veneer & Vogue, Thiruvananthapuram.' : null;
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= e(url()) ?>">Home</a><span>/</span><a href="<?= e(url('shop.php')) ?>">Shop</a><?php if ($cat): ?><span>/</span><?= e($CATEGORIES[$cat]['name']) ?><?php endif; ?></nav>
    <h1><?= $cat ? e($CATEGORIES[$cat]['name']) : 'The <em>Collection</em>' ?></h1>
    <p class="muted"><?= $cat ? e($CATEGORIES[$cat]['blurb']) : 'Every piece is handmade in Kerala. Filter by craft, sort by price, or search by name or catalogue number.' ?></p>
  </div>
</section>

<section class="section section--tight">
  <div class="wrap">
    <div class="toolbar" id="search">
      <div class="chips" role="tablist" aria-label="Filter by collection">
        <button class="chip<?= $cat === '' ? ' is-active' : '' ?>" data-filter="">All</button>
        <?php foreach ($CATEGORIES as $key => $c): ?>
          <button class="chip<?= $cat === $key ? ' is-active' : '' ?>" data-filter="<?= e($key) ?>"><?= e($c['name']) ?></button>
        <?php endforeach; ?>
      </div>
      <div class="toolbar__right">
        <label class="search">
          <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
          <input type="search" placeholder="Search Krishna, bronze, 2-409…" data-search aria-label="Search products">
        </label>
        <select data-sort aria-label="Sort">
          <option value="">Featured</option>
          <option value="asc">Price: low to high</option>
          <option value="desc">Price: high to low</option>
        </select>
      </div>
    </div>
    <p class="result-count muted" data-count></p>
    <div class="grid" data-grid>
      <?php foreach ($PRODUCTS as $p) echo product_card($p); ?>
    </div>
    <p class="empty" data-empty hidden>No pieces match your search. <a href="<?= e(whatsapp_link('Hi, I am looking for a specific piece.')) ?>" target="_blank" rel="noopener">Ask us on WhatsApp</a>. We can source or commission it.</p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
