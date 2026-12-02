<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Policies — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
$updated = '1 December 2026';
?>
<section class="page-hero page-hero--sm">
  <div class="wrap"><h1>Store <em>Policies</em></h1><p class="muted">Last updated <?= e($updated) ?> · <?= e(SITE_LEGAL) ?>, <?= e(BIZ_ADDRESS_2) ?></p></div>
</section>
<section class="section section--tight">
  <div class="wrap policy">
    <nav class="policy__nav"><a href="#shipping">Shipping</a><a href="#returns">Returns &amp; Refunds</a><a href="#cancellation">Cancellation</a><a href="#privacy">Privacy</a><a href="#terms">Terms</a></nav>
    <article>
      <h2 id="shipping">Shipping &amp; Delivery</h2>
      <p>We ship across India through reputed courier and logistics partners. <strong>Ready-to-ship</strong> items are dispatched within 3–5 working days. <strong>Made-to-order</strong> items are crafted after your order and dispatched within the time shown on the product page (usually 4–10 weeks); we keep you updated throughout.</p>
      <p>Shipping is free on orders above <?= inr(FREE_SHIPPING_ABOVE) ?>. Smaller orders carry a flat charge of <?= inr(SHIPPING_FLAT) ?>. Large sculptures are crated in wood and shipped fully insured. Typical transit time is 3–7 working days after dispatch. For international shipping, please contact us for a quote.</p>

      <h2 id="returns">Returns &amp; Refunds</h2>
      <p>Each piece is inspected before packing. If your item arrives damaged, please record an unboxing video and contact us within <strong>48 hours</strong> of delivery with photos. We will arrange a repair, a replacement or a full refund.</p>
      <p>Ready-to-ship items in original condition may be returned within 7 days of delivery for a refund, less the shipping charges. Made-to-order, personalised, engraved and custom portrait items cannot be returned unless they arrive damaged.</p>
      <p>Approved refunds are processed to the original payment method within 5–7 working days.</p>

      <h2 id="cancellation">Cancellation</h2>
      <p>Orders can be cancelled for a full refund before dispatch (ready-to-ship) or within 48 hours of placing the order (made-to-order). After work has begun on a made-to-order piece, the booking amount covers materials and labour and is non-refundable.</p>

      <h2 id="privacy">Privacy Policy</h2>
      <p>We collect only the details needed to process and deliver your order: your name, phone, e-mail and address. We use them solely to fulfil your order and to contact you about it. We never sell or share your data with third parties, other than our courier partners for delivery and our payment gateway (Razorpay) to process payments. Card and UPI details are handled entirely by Razorpay and never touch our servers.</p>

      <h2 id="terms">Terms &amp; Conditions</h2>
      <p>By placing an order you agree to these terms. All prices are in Indian Rupees and include applicable taxes. Because every piece is handcrafted, small variations in colour, grain and detail from the photographs are natural and not defects. Product photographs are representative. We reserve the right to cancel and refund any order in the case of a pricing error or if the item is unavailable. These terms are governed by the laws of India, and the courts of Thiruvananthapuram have jurisdiction.</p>
      <p>Questions? Call <a href="tel:<?= e(BIZ_PHONE_RAW) ?>"><?= e(BIZ_PHONE) ?></a> or e-mail <a href="mailto:<?= e(BIZ_EMAIL) ?>"><?= e(BIZ_EMAIL) ?></a>.</p>
    </article>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
