<?php
/**
 * POST JSON: { csrf, customer:{name,email,phone,address,city,state,pincode,notes}, items:{productId: qty} }
 * Prices are ALWAYS taken from includes/products.php — never from the browser.
 */
require __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Method not allowed'], 405);
$in = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($in)) json_out(['error' => 'Invalid request'], 400);
if (!csrf_ok($in['csrf'] ?? null)) json_out(['error' => 'Your session expired. Please refresh the page and try again.'], 403);

// Basic rate-limit: max 8 orders per session per hour
$_SESSION['order_times'] = array_values(array_filter($_SESSION['order_times'] ?? [], fn($t) => $t > time() - 3600));
if (count($_SESSION['order_times']) >= 8) json_out(['error' => 'Too many attempts. Please call us to complete your order.'], 429);

/* ---------- validate customer ---------- */
$c = $in['customer'] ?? [];
$clean = fn($k, $max) => trim(mb_substr(strip_tags((string)($c[$k] ?? '')), 0, $max));
$cust = [
    'name' => $clean('name', 80), 'email' => $clean('email', 120), 'phone' => $clean('phone', 15),
    'address' => $clean('address', 300), 'city' => $clean('city', 60), 'state' => $clean('state', 60),
    'pincode' => $clean('pincode', 6), 'notes' => $clean('notes', 500),
];
$errors = [];
if (mb_strlen($cust['name']) < 2) $errors[] = 'name';
if (!filter_var($cust['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'email';
if (!preg_match('/^[0-9+\s-]{10,15}$/', $cust['phone'])) $errors[] = 'mobile number';
if (mb_strlen($cust['address']) < 5) $errors[] = 'address';
if ($cust['city'] === '') $errors[] = 'city';
if (!preg_match('/^[1-9][0-9]{5}$/', $cust['pincode'])) $errors[] = 'PIN code';
if ($errors) json_out(['error' => 'Please check your ' . implode(', ', $errors) . '.'], 422);

/* ---------- price the cart on the server ---------- */
$items = [];
$subtotal = 0;
foreach ((array)($in['items'] ?? []) as $id => $qty) {
    $p = vv_product((string)$id);
    $qty = (int)$qty;
    if (!$p || $qty < 1) continue;
    $qty = min($qty, MAX_QTY_PER_ITEM);
    $items[] = ['id' => $p['id'], 'name' => $p['name'], 'code' => $p['code'], 'price' => $p['price'], 'qty' => $qty];
    $subtotal += $p['price'] * $qty;
}
if (!$items) json_out(['error' => 'Your cart is empty.'], 422);
$shipping = shipping_for($subtotal);
$total = $subtotal + $shipping;

/* ---------- save order ---------- */
$ref = 'VV-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$st = db()->prepare('INSERT INTO orders (ref, created_at, status, name, email, phone, address, city, state, pincode, notes, items_json, subtotal, shipping, total)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
$st->execute([$ref, date('c'), 'PENDING_PAYMENT', $cust['name'], $cust['email'], $cust['phone'], $cust['address'],
              $cust['city'], $cust['state'], $cust['pincode'], $cust['notes'], json_encode($items, JSON_UNESCAPED_UNICODE),
              $subtotal, $shipping, $total]);
$_SESSION['order_times'][] = time();
$_SESSION['my_orders'][] = $ref;

$lines = implode("\n", array_map(fn($i) => "- {$i['name']} ({$i['code']}) x{$i['qty']} = " . inr($i['price'] * $i['qty']), $items));
$summary = "Order {$ref}\nTotal: " . inr($total) . "\n\n{$lines}\n\nCustomer: {$cust['name']}, {$cust['phone']}, {$cust['email']}\n"
         . "{$cust['address']}, {$cust['city']}, {$cust['state']} {$cust['pincode']}\nNotes: {$cust['notes']}";

/* ---------- offline mode (no Razorpay keys yet) ---------- */
if (!razorpay_enabled()) {
    notify("New order {$ref} (payment pending)", $summary);
    json_out(['mode' => 'offline', 'ref' => $ref, 'redirect' => url('order-success.php?ref=' . $ref)]);
}

/* ---------- Razorpay: create an Order ---------- */
$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_USERPWD => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode(['amount' => $total * 100, 'currency' => CURRENCY, 'receipt' => $ref,
                                       'notes' => ['order_ref' => $ref]]),
    CURLOPT_TIMEOUT => 20,
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$rzp = json_decode((string)$resp, true);
if ($code !== 200 || empty($rzp['id'])) {
    error_log('Razorpay order create failed: ' . $resp);
    notify("New order {$ref} (Razorpay error, follow up manually)", $summary);
    json_out(['mode' => 'offline', 'ref' => $ref, 'redirect' => url('order-success.php?ref=' . $ref),
              'warning' => 'Online payment is temporarily unavailable. Your order is saved and our team will contact you.']);
}
db()->prepare('UPDATE orders SET rzp_order_id = ? WHERE ref = ?')->execute([$rzp['id'], $ref]);

json_out([
    'mode' => 'razorpay',
    'ref' => $ref,
    'key' => RAZORPAY_KEY_ID,
    'amount' => $total * 100,
    'currency' => CURRENCY,
    'order_id' => $rzp['id'],
    'name' => SITE_LEGAL,
    'description' => 'Order ' . $ref,
    'prefill' => ['name' => $cust['name'], 'email' => $cust['email'], 'contact' => preg_replace('/\D/', '', $cust['phone'])],
]);
