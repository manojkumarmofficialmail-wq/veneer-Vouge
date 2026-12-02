<?php
require __DIR__ . '/includes/bootstrap.php';
$active = 'contact';
$pageTitle = 'Contact — ' . SITE_NAME;
$sent = false; $error = '';
$subjects = ['General enquiry', 'Corporate gifting enquiry', 'Custom portrait commission', 'Custom / temple order', 'Order support'];
$pre = (string)($_GET['subject'] ?? '');
if (!in_array($pre, $subjects, true)) $pre = 'General enquiry';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = fn($k, $m) => trim(mb_substr(strip_tags((string)($_POST[$k] ?? '')), 0, $m));
    $d = ['name' => $f('name', 80), 'email' => $f('email', 120), 'phone' => $f('phone', 15), 'subject' => $f('subject', 80), 'message' => $f('message', 2000)];
    $pre = in_array($d['subject'], $subjects, true) ? $d['subject'] : 'General enquiry';
    if (!csrf_ok($_POST['csrf'] ?? null)) $error = 'Your session expired. Please try again.';
    elseif (($_POST['website'] ?? '') !== '') $sent = true; // honeypot: silently accept bots
    elseif (mb_strlen($d['name']) < 2 || (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) && strlen($d['phone']) < 10) || mb_strlen($d['message']) < 5)
        $error = 'Please enter your name, a valid e-mail or phone number, and a message.';
    else {
        db()->prepare('INSERT INTO enquiries (created_at, name, email, phone, subject, message) VALUES (?,?,?,?,?,?)')
            ->execute([date('c'), $d['name'], $d['email'], $d['phone'], $pre, $d['message']]);
        notify('Enquiry: ' . $pre, "From: {$d['name']} ({$d['phone']}, {$d['email']})\n\n{$d['message']}");
        $sent = true;
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="wrap">
    <p class="eyebrow">Contact</p>
    <h1>Let’s find your <em>perfect piece</em>.</h1>
    <p class="muted">Custom sizes, bulk mementos, temple orders, NRI shipping: we reply within one working day.</p>
  </div>
</section>
<section class="section section--tight">
  <div class="wrap contact">
    <div class="contact__info reveal">
      <a class="contact__card" href="tel:<?= e(BIZ_PHONE_RAW) ?>"><span>Call</span><strong><?= e(BIZ_PHONE) ?></strong></a>
      <a class="contact__card" href="<?= e(whatsapp_link('Hello Veneer & Vogue!')) ?>" target="_blank" rel="noopener"><span>WhatsApp</span><strong>Chat with us</strong></a>
      <a class="contact__card" href="mailto:<?= e(BIZ_EMAIL) ?>"><span>E-mail</span><strong><?= e(BIZ_EMAIL) ?></strong></a>
      <div class="contact__card"><span>Gallery</span><strong><?= e(BIZ_ADDRESS_1) ?>,<br><?= e(BIZ_ADDRESS_2) ?></strong><small class="muted"><?= e(BIZ_HOURS) ?></small></div>
      <div class="map"><iframe title="Map to Veneer & Vogue" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=<?= rawurlencode('Kulathara, Karamana, Thiruvananthapuram 695002') ?>&z=15&output=embed"></iframe></div>
    </div>
    <div class="reveal">
      <?php if ($sent): ?>
        <div class="card-panel center">
          <div class="success-mark" aria-hidden="true"><svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="m15 27 7 7 15-15"/></svg></div>
          <h2>Thank you!</h2><p class="muted">We’ve received your message and will get back to you within one working day.</p>
          <a class="btn btn--dark" href="<?= e(url('shop.php')) ?>">Browse the collection</a>
        </div>
      <?php else: ?>
        <form method="post" class="form card-panel">
          <?= csrf_field() ?>
          <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
          <div class="row2">
            <label>Your name<input name="name" required maxlength="80" value="<?= e($_POST['name'] ?? '') ?>"></label>
            <label>Phone<input name="phone" type="tel" maxlength="15" value="<?= e($_POST['phone'] ?? '') ?>"></label>
          </div>
          <label>E-mail<input name="email" type="email" maxlength="120" value="<?= e($_POST['email'] ?? '') ?>"></label>
          <label>Subject
            <select name="subject"><?php foreach ($subjects as $s): ?><option <?= $s === $pre ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select>
          </label>
          <label>Message<textarea name="message" rows="5" required maxlength="2000" placeholder="Tell us what you’re looking for: size, quantity, occasion, budget…"><?= e($_POST['message'] ?? '') ?></textarea></label>
          <?php if ($error): ?><p class="form__error"><?= e($error) ?></p><?php endif; ?>
          <button class="btn btn--gold btn--block">Send message</button>
          <p class="muted small center">For portrait commissions, send the photo on WhatsApp after submitting.</p>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
