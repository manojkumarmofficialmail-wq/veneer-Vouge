<?php
/** @var string $pageTitle  @var string $pageDesc  @var string $active */
$pageTitle = $pageTitle ?? SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDesc  = $pageDesc  ?? 'Hand-carved sandalwood and teakwood idols, bronze icons, Nettur jewel boxes, Kerala murals and custom wooden mementos from Thiruvananthapuram. Shop online with secure payment and pan-India delivery.';
$active    = $active ?? '';
$ogImage   = $ogImage ?? img('sandalwood-ganesha-prabha-1.jpg');
$nav = [
    'shop'     => ['Shop', url('shop.php')],
    'gifting'  => ['Corporate Gifting', url('shop.php?cat=mementos')],
    'portrait' => ['Custom Portraits', url('product.php?id=custom-relief-portrait')],
    'about'    => ['Our Story', url('about.php')],
    'contact'  => ['Contact', url('contact.php')],
];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta name="theme-color" content="#2B1810">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:image" content="<?= e(SITE_URL . $ogImage) ?>">
<link rel="icon" href="<?= e(url('assets/img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=2">
<link rel="stylesheet" href="<?= e(url('assets/css/trends.css')) ?>?v=1">
<script>window.VV_BASE = <?= json_encode(SITE_BASE) ?>;document.documentElement.classList.add('js');</script>
</head>
<body class="page-<?= e($active ?: 'default') ?><?= $active === 'home' ? ' has-dark-hero' : '' ?>">
<a class="skip" href="#main">Skip to content</a>
<div class="scroll-progress" aria-hidden="true"><span data-progress></span></div>
<div class="cursor" aria-hidden="true" data-cursor><span data-cursor-label></span></div>
<div class="grain" aria-hidden="true"></div>
<?php if ($active === 'home'): ?>
<div class="intro" aria-hidden="true" data-intro>
  <svg viewBox="0 0 48 56"><path d="M24 2C12 2 4 12 4 24v30h40V24C44 12 36 2 24 2Z"/><path d="M14 18l10 24 10-24"/></svg>
  <p>Veneer <em>&amp;</em> Vogue</p>
</div>
<?php endif; ?>

<header class="header<?= $active === 'home' ? ' is-dark' : '' ?>" id="top">
  <div class="wrap header__inner">
    <a class="brand" href="<?= e(url()) ?>" aria-label="<?= e(SITE_NAME) ?> home">
      <svg class="brand__mark" viewBox="0 0 48 56" aria-hidden="true"><path d="M24 2C12 2 4 12 4 24v30h40V24C44 12 36 2 24 2Z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M14 18l10 24 10-24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="24" cy="10" r="2.2" fill="currentColor"/></svg>
      <span class="brand__text"><strong>Veneer <em>&amp;</em> Vogue</strong><small>Art Collective · Est. 2026</small></span>
    </a>
    <nav class="nav" id="nav" aria-label="Main">
      <?php foreach ($nav as $k => [$label, $href]): ?>
        <a href="<?= e($href) ?>" class="<?= $active === $k ? 'is-active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="header__actions">
      <a class="icon-btn" href="<?= e(url('shop.php')) ?>#search" aria-label="Search">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      </a>
      <a class="icon-btn cart-btn" href="<?= e(url('cart.php')) ?>" aria-label="Cart">
        <svg viewBox="0 0 24 24"><path d="M5 7h14l-1.2 11.1a2 2 0 0 1-2 1.9H8.2a2 2 0 0 1-2-1.9Z"/><path d="M9 7V6a3 3 0 0 1 6 0v1"/></svg>
        <span class="cart-count" data-cart-count hidden>0</span>
      </a>
      <button class="icon-btn menu-btn" aria-label="Menu" aria-controls="nav" aria-expanded="false" data-menu>
        <svg viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </div>
</header>

<main id="main">
