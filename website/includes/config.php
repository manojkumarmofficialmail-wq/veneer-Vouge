<?php
/**
 * ------------------------------------------------------------------
 *  VENEER AND VOGUE ART COLLECTIVE — SITE CONFIGURATION
 *  Edit the values below. Everything else reads from here.
 * ------------------------------------------------------------------
 */

// If the site lives in a sub-folder (e.g. example.com/shop/), set '/shop/'.
const SITE_BASE = '/';

const SITE_NAME    = 'Veneer & Vogue';
const SITE_LEGAL   = 'Veneer and Vogue Art Collective';
const SITE_TAGLINE = 'Heirloom Handicrafts from Kerala';
const SITE_URL     = 'https://www.veneerandvogue.in';   // change to the real domain

const BIZ_PHONE        = '+91 94462 44244';
const BIZ_PHONE_RAW    = '919446244244';                 // used for tel: and WhatsApp links
const BIZ_EMAIL        = 'sudarsantvpm@gmail.com';
const BIZ_ADDRESS_1    = 'TC 50/448(1), Sukrutham, Kulathara';
const BIZ_ADDRESS_2    = 'Karamana, Thiruvananthapuram, Kerala 695002';
const BIZ_UDYAM        = 'UDYAM-KL-12-0146236';
const BIZ_HOURS        = 'Mon – Sat, 10:00 am – 7:00 pm';

// ---------------- Shop settings ----------------
const CURRENCY                = 'INR';
const SHIPPING_FLAT           = 350;     // ₹ charged below the free-shipping threshold
const FREE_SHIPPING_ABOVE     = 5000;    // ₹ order subtotal for free shipping
const MAX_QTY_PER_ITEM        = 10;

// ---------------- Razorpay ----------------
// Leave the keys empty until the client's Razorpay account is approved.
// While empty, orders are saved as "PENDING_PAYMENT" and the customer is told
// the team will contact them to complete payment. Fill both keys (test keys
// first: rzp_test_...) and online payment switches on automatically.
const RAZORPAY_KEY_ID         = '';
const RAZORPAY_KEY_SECRET     = '';
const RAZORPAY_WEBHOOK_SECRET = '';      // optional: set the same value in Razorpay Dashboard → Webhooks

// ---------------- Admin ----------------
// CHANGE THIS before going live. Admin panel: /admin/
const ADMIN_PASSWORD = 'change-me-now';

// Where order/enquiry notification e-mails are sent (uses PHP mail()).
const NOTIFY_EMAIL = BIZ_EMAIL;

// SQLite database file (folder is protected by .htaccess).
define('DB_PATH', __DIR__ . '/../data/store.sqlite');
