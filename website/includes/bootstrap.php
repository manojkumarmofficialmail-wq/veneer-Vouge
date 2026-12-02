<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/products.php';
require_once __DIR__ . '/partials.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
}
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

/* ---------------- tiny helpers ---------------- */
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return SITE_BASE . ltrim($path, '/'); }
function img(string $file): string { return url('assets/img/products/' . $file); }
function inr(int|float $n): string {
    // Indian digit grouping: 1,23,45,678
    $n = (int)round($n);
    $s = (string)abs($n);
    if (strlen($s) > 3) {
        $last3 = substr($s, -3);
        $rest  = substr($s, 0, -3);
        $rest  = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $s = $rest . ',' . $last3;
    }
    return '₹' . ($n < 0 ? '-' : '') . $s;
}
function razorpay_enabled(): bool { return RAZORPAY_KEY_ID !== '' && RAZORPAY_KEY_SECRET !== ''; }
function whatsapp_link(string $text = ''): string {
    return 'https://wa.me/' . BIZ_PHONE_RAW . ($text ? '?text=' . rawurlencode($text) : '');
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function csrf_ok(?string $t): bool { return is_string($t) && hash_equals($_SESSION['csrf'], $t); }

function shipping_for(int $subtotal): int {
    return ($subtotal >= FREE_SHIPPING_ABOVE || $subtotal === 0) ? 0 : SHIPPING_FLAT;
}

/* ---------------- database (SQLite) ---------------- */
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $dir = dirname(DB_PATH);
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA journal_mode = WAL');
    $pdo->exec('CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        ref TEXT UNIQUE NOT NULL,
        created_at TEXT NOT NULL,
        status TEXT NOT NULL,
        name TEXT, email TEXT, phone TEXT,
        address TEXT, city TEXT, state TEXT, pincode TEXT, notes TEXT,
        items_json TEXT NOT NULL,
        subtotal INTEGER NOT NULL, shipping INTEGER NOT NULL, total INTEGER NOT NULL,
        rzp_order_id TEXT, rzp_payment_id TEXT, paid_at TEXT
    )');
    $pdo->exec('CREATE TABLE IF NOT EXISTS enquiries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        created_at TEXT NOT NULL,
        name TEXT, email TEXT, phone TEXT, subject TEXT, message TEXT
    )');
    return $pdo;
}

function notify(string $subject, string $body): void {
    if (!NOTIFY_EMAIL) return;
    @mail(NOTIFY_EMAIL, '[' . SITE_NAME . '] ' . $subject, $body,
        'From: no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "\r\nContent-Type: text/plain; charset=UTF-8");
}

function json_out(array $data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}
