<?php
/**
 * Optional safety net: Razorpay Dashboard → Settings → Webhooks
 *   URL:    https://YOUR-DOMAIN/api/razorpay-webhook.php
 *   Secret: same as RAZORPAY_WEBHOOK_SECRET in includes/config.php
 *   Events: payment.captured, order.paid
 * Marks orders as PAID even if the customer closes the browser before verify-payment.php runs.
 */
require __DIR__ . '/../includes/bootstrap.php';

if (RAZORPAY_WEBHOOK_SECRET === '') json_out(['error' => 'Webhook not configured'], 404);
$body = file_get_contents('php://input') ?: '';
$sig  = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
if (!hash_equals(hash_hmac('sha256', $body, RAZORPAY_WEBHOOK_SECRET), $sig)) json_out(['error' => 'Bad signature'], 400);

$evt = json_decode($body, true) ?: [];
$payment = $evt['payload']['payment']['entity'] ?? null;
if ($payment && in_array($evt['event'] ?? '', ['payment.captured', 'order.paid'], true)) {
    $st = db()->prepare("UPDATE orders SET status = 'PAID', rzp_payment_id = ?, paid_at = ? WHERE rzp_order_id = ? AND status != 'PAID'");
    $st->execute([$payment['id'], date('c'), $payment['order_id'] ?? '']);
}
json_out(['ok' => true]);
