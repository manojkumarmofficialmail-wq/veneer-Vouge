<?php
require __DIR__ . '/includes/bootstrap.php';
$active = 'checkout';
$pageTitle = 'Checkout — ' . SITE_NAME;
$states = ['Kerala','Andaman and Nicobar Islands','Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chandigarh','Chhattisgarh','Dadra and Nagar Haveli and Daman and Diu','Delhi','Goa','Gujarat','Haryana','Himachal Pradesh','Jammu and Kashmir','Jharkhand','Karnataka','Ladakh','Lakshadweep','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Puducherry','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal'];
$extraScripts = (razorpay_enabled() ? '<script src="https://checkout.razorpay.com/v1/checkout.js"></script>' : '')
              . '<script src="' . e(url('assets/js/checkout.js')) . '?v=1" defer></script>';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero page-hero--sm">
  <div class="wrap"><h1>Secure <em>Checkout</em></h1></div>
</section>
<section class="section section--tight">
  <div class="wrap cart-layout">
    <form class="form card-panel" data-checkout novalidate>
      <?= csrf_field() ?>
      <fieldset>
        <legend>Contact</legend>
        <div class="row2">
          <label>Full name<input name="name" required autocomplete="name" maxlength="80"></label>
          <label>Mobile number<input name="phone" required type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9+\s-]{10,15}" maxlength="15"></label>
        </div>
        <label>Email<input name="email" required type="email" autocomplete="email" maxlength="120"></label>
      </fieldset>
      <fieldset>
        <legend>Delivery address</legend>
        <label>Address<textarea name="address" required rows="2" autocomplete="street-address" maxlength="300"></textarea></label>
        <div class="row3">
          <label>City<input name="city" required autocomplete="address-level2" maxlength="60"></label>
          <label>State
            <select name="state" required autocomplete="address-level1">
              <?php foreach ($states as $s): ?><option><?= e($s) ?></option><?php endforeach; ?>
            </select>
          </label>
          <label>PIN code<input name="pincode" required inputmode="numeric" pattern="[1-9][0-9]{5}" maxlength="6" autocomplete="postal-code"></label>
        </div>
        <label>Order notes <span class="muted">(optional: engraving text, gift message, delivery time)</span><textarea name="notes" rows="2" maxlength="500"></textarea></label>
      </fieldset>
      <label class="check"><input type="checkbox" name="agree" required> I agree to the <a href="<?= e(url('policies.php#terms')) ?>" target="_blank">Terms</a> and <a href="<?= e(url('policies.php#returns')) ?>" target="_blank">Return Policy</a>.</label>
      <p class="form__error" data-error hidden></p>
      <button class="btn btn--gold btn--block btn--lg" type="submit" data-pay-btn>
        <?= razorpay_enabled() ? 'Pay Securely' : 'Place Order' ?> <span data-pay-amount></span>
      </button>
      <?php if (!razorpay_enabled()): ?>
        <p class="muted small center">Online payment is being activated. Place your order now and our team will call you within a few hours to confirm it and share a secure payment link.</p>
      <?php else: ?>
        <p class="muted small center">You’ll be redirected to Razorpay’s secure window to pay by UPI, card, net banking or wallet.</p>
      <?php endif; ?>
    </form>

    <aside class="summary">
      <h2>Your Order</h2>
      <div class="mini-list" data-mini-list></div>
      <dl>
        <div><dt>Subtotal</dt><dd data-sum-sub>—</dd></div>
        <div><dt>Shipping</dt><dd data-sum-ship>—</dd></div>
        <div class="summary__total"><dt>Total</dt><dd data-sum-total>—</dd></div>
      </dl>
      <p class="secure-note"><svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg> 256-bit encrypted · Payments by Razorpay</p>
    </aside>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
