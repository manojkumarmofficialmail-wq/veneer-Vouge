<?php
require __DIR__ . '/../includes/bootstrap.php';
header('X-Robots-Tag: noindex, nofollow');

// ---- auth ----
if (isset($_GET['logout'])) { unset($_SESSION['admin']); header('Location: ' . url('admin/')); exit; }
$loginError = '';
if (($_POST['action'] ?? '') === 'login') {
    usleep(400000); // slow down brute force
    if (csrf_ok($_POST['csrf'] ?? null) && hash_equals(ADMIN_PASSWORD, (string)($_POST['password'] ?? ''))) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        header('Location: ' . url('admin/')); exit;
    }
    $loginError = 'Incorrect password.';
}
$authed = !empty($_SESSION['admin']);

// ---- actions ----
$statuses = ['PENDING_PAYMENT', 'PAID', 'CONFIRMED', 'SHIPPED', 'DELIVERED', 'CANCELLED', 'PAYMENT_FAILED'];
if ($authed && ($_POST['action'] ?? '') === 'status' && csrf_ok($_POST['csrf'] ?? null)) {
    $s = (string)($_POST['status'] ?? '');
    if (in_array($s, $statuses, true)) db()->prepare('UPDATE orders SET status = ? WHERE ref = ?')->execute([$s, (string)$_POST['ref']]);
    header('Location: ' . url('admin/') . '?tab=orders'); exit;
}
if ($authed && isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="orders-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Ref', 'Date', 'Status', 'Name', 'Phone', 'Email', 'Address', 'City', 'State', 'PIN', 'Items', 'Subtotal', 'Shipping', 'Total', 'Razorpay Payment', 'Notes']);
    foreach (db()->query('SELECT * FROM orders ORDER BY id DESC') as $o) {
        $items = implode('; ', array_map(fn($i) => $i['name'] . ' x' . $i['qty'], json_decode($o['items_json'], true)));
        fputcsv($out, [$o['ref'], $o['created_at'], $o['status'], $o['name'], $o['phone'], $o['email'], $o['address'], $o['city'], $o['state'], $o['pincode'], $items, $o['subtotal'], $o['shipping'], $o['total'], $o['rzp_payment_id'], $o['notes']]);
    }
    exit;
}

$tab = ($_GET['tab'] ?? 'orders') === 'enquiries' ? 'enquiries' : 'orders';
?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Admin — <?= e(SITE_NAME) ?></title>
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head><body class="admin">
<?php if (!$authed): ?>
  <main class="admin-login">
    <form method="post" class="card-panel form">
      <h1>Veneer &amp; Vogue <em>Admin</em></h1>
      <?= csrf_field() ?><input type="hidden" name="action" value="login">
      <label>Password<input type="password" name="password" required autofocus></label>
      <?php if ($loginError): ?><p class="form__error"><?= e($loginError) ?></p><?php endif; ?>
      <button class="btn btn--dark btn--block">Sign in</button>
    </form>
  </main>
<?php else:
  $orders = db()->query('SELECT * FROM orders ORDER BY id DESC LIMIT 500')->fetchAll();
  $enqs = db()->query('SELECT * FROM enquiries ORDER BY id DESC LIMIT 500')->fetchAll();
  $paidTotal = array_sum(array_map(fn($o) => in_array($o['status'], ['PAID','CONFIRMED','SHIPPED','DELIVERED'], true) ? $o['total'] : 0, $orders));
  $pending = count(array_filter($orders, fn($o) => $o['status'] === 'PENDING_PAYMENT'));
?>
  <header class="admin-bar">
    <strong>Veneer &amp; Vogue · Admin</strong>
    <nav><a class="<?= $tab === 'orders' ? 'is-active' : '' ?>" href="?tab=orders">Orders (<?= count($orders) ?>)</a><a class="<?= $tab === 'enquiries' ? 'is-active' : '' ?>" href="?tab=enquiries">Enquiries (<?= count($enqs) ?>)</a><a href="?export=1">Export CSV</a><a href="<?= e(url()) ?>" target="_blank">View site</a><a href="?logout=1">Log out</a></nav>
  </header>
  <main class="admin-main">
    <div class="admin-stats">
      <div><span>Orders</span><strong><?= count($orders) ?></strong></div>
      <div><span>Awaiting payment</span><strong><?= $pending ?></strong></div>
      <div><span>Revenue (paid)</span><strong><?= inr($paidTotal) ?></strong></div>
      <div><span>Payments</span><strong><?= razorpay_enabled() ? 'Razorpay live' : 'Offline mode' ?></strong></div>
    </div>
    <?php if ($tab === 'orders'): ?>
      <div class="table-wrap"><table class="admin-table">
        <thead><tr><th>Ref / Date</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$orders): ?><tr><td colspan="5" class="center muted">No orders yet.</td></tr><?php endif; ?>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td><strong><?= e($o['ref']) ?></strong><br><small><?= e(date('d M Y, H:i', strtotime($o['created_at']))) ?></small></td>
            <td><?= e($o['name']) ?><br><a href="tel:<?= e($o['phone']) ?>"><?= e($o['phone']) ?></a> · <a href="https://wa.me/<?= e(preg_replace('/\D/', '', strlen(preg_replace('/\D/', '', $o['phone'])) === 10 ? '91' . $o['phone'] : $o['phone'])) ?>" target="_blank">WhatsApp</a><br><small><?= e($o['email']) ?></small><br><small><?= e($o['address'] . ', ' . $o['city'] . ', ' . $o['state'] . ' ' . $o['pincode']) ?></small><?php if ($o['notes']): ?><br><small class="note">“<?= e($o['notes']) ?>”</small><?php endif; ?></td>
            <td><?php foreach (json_decode($o['items_json'], true) as $i): ?><?= e($i['name']) ?> × <?= (int)$i['qty'] ?><br><?php endforeach; ?></td>
            <td><strong><?= inr($o['total']) ?></strong><?php if ($o['rzp_payment_id']): ?><br><small><?= e($o['rzp_payment_id']) ?></small><?php endif; ?></td>
            <td>
              <form method="post" class="status-form"><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="ref" value="<?= e($o['ref']) ?>">
                <select name="status" onchange="this.form.submit()" class="st st--<?= e(strtolower($o['status'])) ?>">
                  <?php foreach ($statuses as $s): ?><option <?= $s === $o['status'] ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
                </select>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php else: ?>
      <div class="table-wrap"><table class="admin-table">
        <thead><tr><th>Date</th><th>From</th><th>Subject</th><th>Message</th></tr></thead>
        <tbody>
        <?php if (!$enqs): ?><tr><td colspan="4" class="center muted">No enquiries yet.</td></tr><?php endif; ?>
        <?php foreach ($enqs as $q): ?>
          <tr><td><small><?= e(date('d M Y, H:i', strtotime($q['created_at']))) ?></small></td>
              <td><?= e($q['name']) ?><br><a href="tel:<?= e($q['phone']) ?>"><?= e($q['phone']) ?></a><br><small><?= e($q['email']) ?></small></td>
              <td><?= e($q['subject']) ?></td><td><?= nl2br(e($q['message'])) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </main>
<?php endif; ?>
</body></html>
