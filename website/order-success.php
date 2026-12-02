<?php
require __DIR__ . '/includes/bootstrap.php';
$ref = preg_replace('/[^A-Z0-9-]/', '', strtoupper((string)($_GET['ref'] ?? '')));
$order = null;
// Only show orders placed in this browser session (prevents guessing other customers' refs).
if ($ref && in_array($ref, $_SESSION['my_orders'] ?? [], true)) {
    $st = db()->prepare('SELECT ref, status, items_json, subtotal, shipping, total, name FROM orders WHERE ref = ?');
    $st->execute([$ref]);
    $order = $st->fetch() ?: null;
}
$pageTitle = 'Thank you — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap narrow center">
    <?php if (!$order): ?>
      <h1>Order not found</h1>
      <p class="muted">If you just placed an order, please check your e-mail or contact us at <a href="tel:<?= e(BIZ_PHONE_RAW) ?>"><?= e(BIZ_PHONE) ?></a>.</p>
      <a class="btn btn--dark" href="<?= e(url('shop.php')) ?>">Back to the collection</a>
    <?php else: $paid = $order['status'] === 'PAID'; ?>
      <div class="success-mark" aria-hidden="true"><svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="m15 27 7 7 15-15"/></svg></div>
      <p class="eyebrow">Order <?= e($order['ref']) ?></p>
      <h1><?= $paid ? 'Thank you, payment received!' : 'Thank you, your order is placed!' ?></h1>
      <p class="lead muted">
        <?= $paid
          ? 'Namaskaram ' . e(strtok($order['name'], ' ')) . '. Your piece is now being prepared with care. We’ll e-mail you the tracking details once it ships.'
          : 'Namaskaram ' . e(strtok($order['name'], ' ')) . '. Our team will call you shortly to confirm your order and share a secure payment link.' ?>
      </p>
      <div class="summary summary--inline">
        <?php foreach (json_decode($order['items_json'], true) as $it): ?>
          <div class="mini-item"><span><?= e($it['name']) ?> × <?= (int)$it['qty'] ?></span><strong><?= inr($it['price'] * $it['qty']) ?></strong></div>
        <?php endforeach; ?>
        <dl>
          <div><dt>Shipping</dt><dd><?= $order['shipping'] ? inr($order['shipping']) : 'Free' ?></dd></div>
          <div class="summary__total"><dt><?= $paid ? 'Paid' : 'Total due' ?></dt><dd><?= inr($order['total']) ?></dd></div>
        </dl>
      </div>
      <div class="hero__cta center-row">
        <a class="btn btn--dark" href="<?= e(url('shop.php')) ?>">Continue shopping</a>
        <a class="btn btn--ghost-dark" href="<?= e(whatsapp_link('Hello, my order reference is ' . $order['ref'] . '.')) ?>" target="_blank" rel="noopener">WhatsApp us your order ref</a>
      </div>
    <?php endif; ?>
  </div>
</section>
<script>try{localStorage.removeItem('vv_cart')}catch(e){}</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
