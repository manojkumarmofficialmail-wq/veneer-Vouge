<?php
/**
 * Called by checkout.js after Razorpay Checkout succeeds.
 * POST JSON: { csrf, ref, razorpay_order_id, razorpay_payment_id, razorpay_signature }
 */
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Method not allowed'], 405);
if (!razorpay_enabled()) json_out(['error' => 'Payments not enabled'], 400);
$in = json_decode(file_get_contents('php://input') ?: '', true) ?: [];
if (!csrf_ok($in['csrf'] ?? null)) json_out(['error' => 'Session expired'], 403);

$ref = (string)($in['ref'] ?? '');
$oid = (string)($in['razorpay_order_id'] ?? '');
$pid = (string)($in['razorpay_payment_id'] ?? '');
$sig = (string)($in['razorpay_signature'] ?? '');

$st = db()->prepare('SELECT * FROM orders WHERE ref = ?');
$st->execute([$ref]);
$order = $st->fetch();
if (!$order || !in_array($ref, $_SESSION['my_orders'] ?? [], true) || $order['rzp_order_id'] !== $oid) {
    json_out(['error' => 'Order mismatch'], 400);
}

$expected = hash_hmac('sha256', $oid . '|' . $pid, RAZORPAY_KEY_SECRET);
if (!hash_equals($expected, $sig)) {
    db()->prepare("UPDATE orders SET status = 'PAYMENT_FAILED' WHERE ref = ?")->execute([$ref]);
    json_out(['error' => 'Payment verification failed. If money was deducted, it will be refunded automatically, or call us.'], 400);
}

db()->prepare("UPDATE orders SET status = 'PAID', rzp_payment_id = ?, paid_at = ? WHERE ref = ? AND status != 'PAID'")
    ->execute([$pid, date('c'), $ref]);
notify("PAID: order {$ref} — " . inr($order['total']), "Payment {$pid} received for order {$ref}.\nCustomer: {$order['name']} {$order['phone']}\nSee /admin/ for details.");

json_out(['ok' => true, 'redirect' => url('order-success.php?ref=' . $ref)]);
