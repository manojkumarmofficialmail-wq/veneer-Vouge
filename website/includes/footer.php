<?php global $CATEGORIES; ?>
</main>

<footer class="footer">
  <div class="footer__border" aria-hidden="true"></div>
  <div class="wrap footer__grid">
    <div class="footer__brand">
      <a class="brand brand--light" href="<?= e(url()) ?>">
        <svg class="brand__mark" viewBox="0 0 48 56" aria-hidden="true"><path d="M24 2C12 2 4 12 4 24v30h40V24C44 12 36 2 24 2Z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M14 18l10 24 10-24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><circle cx="24" cy="10" r="2.2" fill="currentColor"/></svg>
        <span class="brand__text"><strong>Veneer <em>&amp;</em> Vogue</strong><small>Art Collective</small></span>
      </a>
      <p>Heirloom handicrafts from the heart of Thiruvananthapuram: sandalwood, teak, bronze, stone and colour, carved and painted by Kerala’s master artisans.</p>
      <p class="footer__badge"><span>MSME</span> Udyam Registered · <?= e(BIZ_UDYAM) ?></p>
    </div>
    <div>
      <h4>Collections</h4>
      <ul>
        <?php foreach ($CATEGORIES as $key => $c): ?>
          <li><a href="<?= e(url('shop.php?cat=' . $key)) ?>"><?= e($c['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4>Help</h4>
      <ul>
        <li><a href="<?= e(url('policies.php#shipping')) ?>">Shipping &amp; Delivery</a></li>
        <li><a href="<?= e(url('policies.php#returns')) ?>">Returns &amp; Refunds</a></li>
        <li><a href="<?= e(url('policies.php#privacy')) ?>">Privacy Policy</a></li>
        <li><a href="<?= e(url('policies.php#terms')) ?>">Terms &amp; Conditions</a></li>
        <li><a href="<?= e(url('contact.php')) ?>">Contact Us</a></li>
      </ul>
    </div>
    <div>
      <h4>Visit the Gallery</h4>
      <address>
        <?= e(BIZ_ADDRESS_1) ?><br><?= e(BIZ_ADDRESS_2) ?><br>
        <a href="tel:<?= e(BIZ_PHONE_RAW) ?>"><?= e(BIZ_PHONE) ?></a><br>
        <a href="mailto:<?= e(BIZ_EMAIL) ?>"><?= e(BIZ_EMAIL) ?></a><br>
        <span class="muted"><?= e(BIZ_HOURS) ?></span>
      </address>
    </div>
  </div>
  <div class="footer__mark" aria-hidden="true"><span>Veneer</span><em>&amp;</em><span>Vogue</span></div>
  <div class="wrap footer__bottom">
    <span>© <?= date('Y') ?> <?= e(SITE_LEGAL) ?>. All rights reserved.</span>
    <span class="pay-icons" aria-label="Accepted payments">UPI · Cards · Net Banking · Wallets</span>
  </div>
</footer>

<a class="wa-float" href="<?= e(whatsapp_link('Hello Veneer & Vogue, I would like to know more about your collection.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3Zm0 23.7a10.7 10.7 0 0 1-5.5-1.5l-.4-.2-3.9 1 1-3.8-.3-.4A10.7 10.7 0 1 1 16 26.7Zm5.9-8c-.3-.2-1.9-1-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.8 8.8 0 0 1-4.4-3.8c-.3-.6.3-.5 1-1.8.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.8 1 3.8.8a3.3 3.3 0 0 0 2.1-1.5 2.7 2.7 0 0 0 .2-1.5c0-.2-.3-.3-.6-.4Z"/></svg>
</a>

<div class="toast" role="status" aria-live="polite" data-toast></div>

<?= products_for_js() ?>
<script src="<?= e(url('assets/js/main.js')) ?>?v=2" defer></script>
<script src="<?= e(url('assets/js/fx.js')) ?>?v=1" defer></script>
<?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
