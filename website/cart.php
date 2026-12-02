<?php
require __DIR__ . '/includes/bootstrap.php';
$active = 'cart';
$pageTitle = 'Your Cart — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero page-hero--sm">
  <div class="wrap"><h1>Your <em>Cart</em></h1></div>
</section>
<section class="section section--tight">
  <div class="wrap cart-layout">
    <div>
      <div class="cart-list" data-cart-list></div>
      <div class="empty-cart" data-cart-empty hidden>
        <p>Your cart is empty, but the gallery is full.</p>
        <a class="btn btn--dark" href="<?= e(url('shop.php')) ?>">Explore the collection</a>
      </div>
    </div>
    <aside class="summary" data-cart-summary hidden>
      <h2>Order Summary</h2>
      <dl>
        <div><dt>Subtotal</dt><dd data-sum-sub>—</dd></div>
        <div><dt>Shipping</dt><dd data-sum-ship>—</dd></div>
        <div class="summary__total"><dt>Total</dt><dd data-sum-total>—</dd></div>
      </dl>
      <p class="muted small" data-free-hint></p>
      <a class="btn btn--gold btn--block" href="<?= e(url('checkout.php')) ?>">Proceed to Checkout</a>
      <a class="btn btn--ghost-dark btn--block" href="<?= e(url('shop.php')) ?>">Continue shopping</a>
      <p class="secure-note"><svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg> Secure checkout · UPI · Cards · Net Banking</p>
    </aside>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
