# Veneer & Vogue Art Collective: E-commerce Website

A handcrafted-art storefront for **Veneer and Vogue Art Collective**, Karamana, Thiruvananthapuram.
It is plain PHP 8.1+ with HTML/CSS/JS and has no framework or build step. It runs on any shared hosting (Hostinger, cPanel, etc.).

## Features
- Home page with hero, collections, featured pieces, story, corporate gifting, portrait commissions, testimonials and CTA
- Shop with live filter, search (name, material, catalogue no.) and price sort
- Product pages with gallery and zoom, quantity, Add to cart / Buy now, WhatsApp enquiry, JSON-LD SEO
- Cart (saved in the browser) and checkout with validation
- **Razorpay-ready payments**: prices are always recalculated on the server, signatures are verified, and a webhook acts as a safety net
- Orders and contact enquiries are saved to SQLite, with e-mail notifications
- Password-protected **admin** (`/admin/`): order list, status updates, enquiries, CSV export
- Policies page (shipping, returns, cancellation, privacy, terms), which Razorpay needs for KYC approval
- Mobile-first, accessible, reduced-motion aware, floating WhatsApp button

## Folder map
```
index.php, shop.php, product.php, cart.php, checkout.php, order-success.php
about.php, contact.php, policies.php
includes/config.php     ← business details, shipping, Razorpay keys, admin password
includes/products.php   ← ALL products, prices, descriptions, categories
api/                    ← create-order, verify-payment, razorpay-webhook
admin/                  ← order dashboard
assets/                 ← css, js, images (assets/img/products/*.jpg)
data/                   ← SQLite database (auto-created, web access blocked)
```

## Deploy (Hostinger / cPanel)
1. Upload everything inside `website/` to `public_html/` (or a sub-folder; if you use a sub-folder, set `SITE_BASE` in `includes/config.php`, e.g. `'/shop/'`).
2. In hPanel → PHP Configuration, choose **PHP 8.1 or newer** and make sure `pdo_sqlite` and `curl` are enabled (both are on by default).
3. Make sure the `data/` folder is writable (755 or 775).
4. Edit `includes/config.php`: set `SITE_URL` and **change `ADMIN_PASSWORD`**.
5. Turn on SSL, then uncomment the HTTPS redirect in `.htaccess`.

## Turning on Razorpay
1. Create or activate the Razorpay account. Razorpay will review the site, and the Policies and Contact pages are already in place for that.
2. Dashboard → Account & Settings → API Keys → generate **Test** keys first.
3. Paste them into `includes/config.php`:
   ```php
   const RAZORPAY_KEY_ID     = 'rzp_test_xxxxxxxx';
   const RAZORPAY_KEY_SECRET = 'xxxxxxxxxxxxxxxx';
   ```
4. Place a test order (card `4111 1111 1111 1111`, any future expiry, any CVV, or test UPI `success@razorpay`).
5. (Recommended) Dashboard → Webhooks → add `https://YOUR-DOMAIN/api/razorpay-webhook.php`, with events `payment.captured` and `order.paid` and a secret. Put the same secret in `RAZORPAY_WEBHOOK_SECRET`.
6. Swap to **Live** keys once it all works.

While the keys are empty, the site runs in **offline mode**: orders are saved as `PENDING_PAYMENT`, the owner is e-mailed, and the customer is told the team will call to share a payment link.

## Editing products & prices
Open `includes/products.php`. Each product is one array entry: change `price`, `mrp` (strike-through price, `0` to hide), `stock` (`ready` / `order`), `featured`, the text, or the image list. Add new photos to `assets/img/products/`.
> **All prices are placeholders.** Confirm the real prices with the client before launch. (Scroll Crest Memento ₹1,650 is the one real price, from the shop tag.)

## Before launch: checklist
- [ ] Real prices in `products.php`
- [ ] Real customer reviews in the testimonials section of `index.php` (the current ones are samples)
- [ ] The client approves the "Our Story" text in `about.php`
- [ ] Permission to use the catalogue photographs (see below)
- [ ] `ADMIN_PASSWORD` changed, SSL on, `SITE_URL` set
- [ ] Razorpay test order, then live keys

## About the catalogue photographs
Many idol photos (catalogue numbers like 1-462, 2-409, 5-416, 7-422) were photographed from a printed catalogue of another manufacturer. Use them only if the client is an authorised reseller with permission. Otherwise, replace them with the client's own photos (same file names) before going live.
