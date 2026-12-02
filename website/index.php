<?php
require __DIR__ . '/includes/bootstrap.php';
$active = 'home';
$pageTitle = 'Veneer & Vogue — Heirloom Sandalwood, Teak & Bronze Handicrafts from Kerala';
$featured = array_values(array_filter($PRODUCTS, fn($p) => !empty($p['featured'])));
$hero = vv_product('sandalwood-ganesha-with-prabha');
require __DIR__ . '/includes/header.php';
?>
<script type="application/ld+json"><?= json_encode([
  '@context' => 'https://schema.org', '@type' => 'Store', 'name' => SITE_LEGAL, 'url' => SITE_URL,
  'telephone' => BIZ_PHONE, 'email' => BIZ_EMAIL, 'image' => SITE_URL . img('sandalwood-ganesha-prabha-1.jpg'),
  'address' => ['@type' => 'PostalAddress', 'streetAddress' => BIZ_ADDRESS_1, 'addressLocality' => 'Thiruvananthapuram',
                'addressRegion' => 'Kerala', 'postalCode' => '695002', 'addressCountry' => 'IN'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<!-- ============ HERO ============ -->
<section class="hx">
  <div class="hx__mesh" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="wrap hx__grid">
    <div class="hx__copy">
      <a class="pill-note" href="<?= e(url('shop.php')) ?>"><span>New</span> Free insured shipping above <?= inr(FREE_SHIPPING_ABOVE) ?> →</a>
      <h1 class="hx__title" data-split>
        <span class="w"><span>Heirlooms</span></span>
        <span class="w"><span>carved</span></span>
        <span class="w"><span><em>by hand,</em></span></span>
        <span class="w"><span>made</span></span>
        <span class="w"><span>to</span></span>
        <span class="w"><span><em>outlive</em></span></span>
        <span class="w"><span>us.</span></span>
      </h1>
      <p class="hx__lead fade-up">Sandalwood deities, teakwood masterpieces, temple bronzes and Kerala murals from the master artisans of Thiruvananthapuram, delivered anywhere in India.</p>
      <div class="hx__cta fade-up">
        <a class="btn btn--gold btn--xl" href="<?= e(url('shop.php')) ?>" data-magnetic>Explore the Collection <span class="btn__arrow">→</span></a>
        <a class="btn btn--glass" href="<?= e(url('product.php?id=custom-relief-portrait')) ?>" data-magnetic>Commission a Portrait</a>
      </div>
      <div class="hx__trust fade-up">
        <div class="avatars" aria-hidden="true">
          <img src="<?= e(img('memento-kathakali-boat.jpg')) ?>" alt=""><img src="<?= e(img('nettur-jewel-box-2.jpg')) ?>" alt=""><img src="<?= e(img('mural-rama-pattabhishekam-1.jpg')) ?>" alt="">
        </div>
        <span><strong>MSME-registered gallery</strong><br>Karamana, Thiruvananthapuram</span>
      </div>
    </div>

    <div class="hx__art" data-tilt>
      <div class="hx__frame">
        <img src="<?= e(img('sandalwood-ganesha-prabha-1.jpg')) ?>" alt="Sandalwood Ganesha with prabha, hand-carved" width="775" height="1105" fetchpriority="high">
        <span class="hx__shine" aria-hidden="true"></span>
      </div>
      <svg class="spin-badge" viewBox="0 0 200 200" aria-hidden="true">
        <defs><path id="circ" d="M100 100m-78 0a78 78 0 1 1 156 0a78 78 0 1 1-156 0"/></defs>
        <text><textPath href="#circ" textLength="486" lengthAdjust="spacing">HANDCRAFTED IN KERALA ✦ HEIRLOOM QUALITY ✦</textPath></text>
        <path d="M100 76l7 17 18 1-14 11 5 18-16-10-16 10 5-18-14-11 18-1z" class="spin-badge__star"/>
      </svg>
      <a class="glass-card hx__float hx__float--a" href="<?= e(url('product.php?id=' . $hero['id'])) ?>">
        <small>Featured piece</small>
        <strong><?= e($hero['name']) ?></strong>
        <span><?= inr($hero['price']) ?> <em>· No. <?= e($hero['code']) ?></em></span>
      </a>
      <div class="glass-card hx__float hx__float--b">
        <span class="dot-live"></span> <strong>100% hand-carved</strong><small>No resin · No moulds</small>
      </div>
    </div>
  </div>
  <a class="hx__scroll" href="#collections" aria-label="Scroll to collections"><span></span></a>
</section>

<!-- ============ GIANT MARQUEE ============ -->
<section class="mega-marquee" aria-hidden="true">
  <div class="mega-marquee__row" data-velocity="1">
    <?php for ($i = 0; $i < 3; $i++): ?><span>Sandalwood</span><b>✦</b><span class="o">Teakwood</span><b>✦</b><span>Bronze</span><b>✦</b><span class="o">Stone</span><b>✦</b><?php endfor; ?>
  </div>
  <div class="mega-marquee__row" data-velocity="-1">
    <?php for ($i = 0; $i < 3; $i++): ?><span class="o">Kerala Murals</span><b>✦</b><span>Nettur Petti</span><b>✦</b><span class="o">Mementos</span><b>✦</b><span>Portraits</span><b>✦</b><?php endfor; ?>
  </div>
</section>

<!-- ============ BENTO COLLECTIONS ============ -->
<section class="section" id="collections">
  <div class="wrap">
    <header class="section__head section__head--row reveal">
      <div>
        <p class="eyebrow">The Collections</p>
        <h2 class="display">Eight crafts.<br><em>One living legacy.</em></h2>
      </div>
      <p class="muted section__aside">From fragrant sandalwood to vivid mural pigment, each collection is rooted in a living Kerala tradition, and every piece is made by hand.</p>
    </header>
    <div class="bento">
      <?php $i = 0; foreach ($CATEGORIES as $key => $c): $count = count(vv_products_in($key)); ?>
        <a class="bento__item bento__item--<?= $i ?> reveal" href="<?= e(url('shop.php?cat=' . $key)) ?>" style="--d:<?= $i * 70 ?>ms" data-spotlight data-cursor-text="Explore">
          <img src="<?= e(img($c['cover'])) ?>" alt="" loading="lazy">
          <span class="bento__count"><?= str_pad((string)$count, 2, '0', STR_PAD_LEFT) ?></span>
          <span class="bento__body">
            <strong><?= e($c['name']) ?></strong>
            <span><?= e($c['blurb']) ?></span>
          </span>
          <span class="bento__go" aria-hidden="true">↗</span>
        </a>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ STATS ============ -->
<section class="stats">
  <div class="wrap stats__grid">
    <div class="stat reveal"><strong data-count="<?= count($PRODUCTS) ?>">0</strong><span>Heirloom pieces<br>in the gallery</span></div>
    <div class="stat reveal" style="--d:80ms"><strong data-count="8">0</strong><span>Living craft<br>traditions</span></div>
    <div class="stat reveal" style="--d:160ms"><strong data-count="100" data-suffix="%">0</strong><span>Carved, cast &amp;<br>painted by hand</span></div>
    <div class="stat reveal" style="--d:240ms"><strong data-count="28" data-suffix="+">0</strong><span>States we deliver<br>to, fully insured</span></div>
  </div>
</section>

<!-- ============ FEATURED RAIL ============ -->
<section class="section section--ivory">
  <div class="wrap">
    <header class="section__head section__head--row reveal">
      <div>
        <p class="eyebrow">Curator’s Selection</p>
        <h2 class="display">Pieces that <em>stop you</em><br>in the doorway.</h2>
      </div>
      <div class="rail-nav">
        <button class="rail-btn" data-rail-prev aria-label="Previous">←</button>
        <button class="rail-btn" data-rail-next aria-label="Next">→</button>
        <a class="link-arrow" href="<?= e(url('shop.php')) ?>">View all</a>
      </div>
    </header>
  </div>
  <div class="rail" data-rail>
    <?php foreach ($featured as $p) echo product_card($p); ?>
  </div>
  <div class="wrap"><div class="rail-progress"><span data-rail-progress></span></div></div>
</section>

<!-- ============ HOW IT'S MADE (stacking cards) ============ -->
<section class="section craft">
  <div class="wrap craft__grid">
    <div class="craft__intro">
      <p class="eyebrow eyebrow--light">The Craft</p>
      <h2 class="display">From the city of the <em>reclining Lord</em>, to your home.</h2>
      <p>Thiruvananthapuram takes its name from Anantha, the serpent on which Lord Vishnu rests. For centuries its artisan families have carved, cast and painted for its temples and palaces. We bring that heritage straight from the workshop to you.</p>
      <a class="btn btn--gold" href="<?= e(url('about.php')) ?>" data-magnetic>Read our story</a>
    </div>
    <div class="stack">
      <article class="stack__card" style="--i:0">
        <img src="<?= e(img('teak-dakshinamurthy-1.jpg')) ?>" alt="" loading="lazy">
        <div><span class="stack__no">01</span><h3>Selected timber &amp; metal</h3><p>Seasoned teak, aromatic sandalwood, black stone and classical bronze alloy, chosen piece by piece for grain and soundness.</p></div>
      </article>
      <article class="stack__card" style="--i:1">
        <img src="<?= e(img('bronze-yashoda-krishna.jpg')) ?>" alt="" loading="lazy">
        <div><span class="stack__no">02</span><h3>Carved &amp; cast by hand</h3><p>Weeks, sometimes months, of chisel work and lost-wax casting by master craftsmen. No moulds, no machines, no shortcuts.</p></div>
      </article>
      <article class="stack__card" style="--i:2">
        <img src="<?= e(img('nettur-jewel-box-3.jpg')) ?>" alt="" loading="lazy">
        <div><span class="stack__no">03</span><h3>Finished, crated &amp; insured</h3><p>Hand-polished, inspected, then packed in custom crates and shipped fully insured, with tracking, to your door.</p></div>
      </article>
    </div>
  </div>
</section>

<!-- ============ GIFTING (bento split) ============ -->
<section class="section">
  <div class="wrap gift2">
    <div class="gift2__copy reveal">
      <p class="eyebrow">Corporate &amp; Institutional Gifting</p>
      <h2 class="display">Mementos that <em>people keep</em>.</h2>
      <p class="muted">Hand-carved wooden mementos with Kathakali faces, snake boats, mandalas and sacred leaves, ready for your logo, an engraved name or a brass plaque.</p>
      <ul class="chips-list">
        <li>From 25 pieces</li><li>Laser engraving</li><li>Brass plaques</li><li>Heritage gift boxes</li><li>7–10 day dispatch</li>
      </ul>
      <div class="hx__cta">
        <a class="btn btn--dark" href="<?= e(url('shop.php?cat=mementos')) ?>" data-magnetic>Shop Mementos</a>
        <a class="btn btn--ghost-dark" href="<?= e(url('contact.php?subject=Corporate%20gifting%20enquiry')) ?>">Request a bulk quote</a>
      </div>
    </div>
    <div class="gift2__tiles">
      <a class="tile tile--tall reveal-img" href="<?= e(url('product.php?id=memento-kathakali-snake-boat')) ?>" data-cursor-text="View"><img src="<?= e(img('memento-kathakali-boat.jpg')) ?>" alt="Kathakali and snake-boat memento" loading="lazy"><span class="tile__tag">Kathakali &amp; Snake Boat · <?= inr(vv_product('memento-kathakali-snake-boat')['price']) ?></span></a>
      <a class="tile reveal-img" href="<?= e(url('product.php?id=memento-scroll-crest')) ?>" data-cursor-text="View"><img src="<?= e(img('memento-scroll-crest.jpg')) ?>" alt="Scroll crest memento" loading="lazy"><span class="tile__tag">Scroll Crest · <?= inr(vv_product('memento-scroll-crest')['price']) ?></span></a>
      <div class="tile tile--stat reveal"><strong>25+</strong><span>pieces unlock<br>bulk pricing</span></div>
    </div>
  </div>
</section>

<!-- ============ MURAL EXPAND ============ -->
<section class="expand" data-expand>
  <div class="expand__media">
    <img src="<?= e(img('mural-rama-pattabhishekam-2.jpg')) ?>" alt="" loading="lazy">
  </div>
  <div class="expand__copy">
    <p class="eyebrow eyebrow--light">Kerala Mural Art</p>
    <h2 class="display">Walls that <em>tell epics</em>.</h2>
    <a class="btn btn--gold" href="<?= e(url('shop.php?cat=paintings')) ?>" data-magnetic>Shop Murals &amp; Paintings</a>
  </div>
</section>

<!-- ============ PORTRAIT COMMISSION ============ -->
<section class="section commission2">
  <div class="wrap commission2__grid">
    <div class="commission2__img reveal-img" data-tilt>
      <img src="<?= e(img('relief-portrait-2.jpg')) ?>" alt="Hand-carved wooden relief portrait" loading="lazy">
    </div>
    <div class="reveal">
      <p class="eyebrow">Bespoke Commission</p>
      <h2 class="display">Their smile, <em>carved in wood</em> forever.</h2>
      <p class="muted">Send a photograph of a parent, a founder or a guru. Our craftsmen hand-carve it in relief on solid wood and set it in a carved frame: a tribute that outlasts every print.</p>
      <ol class="timeline-mini">
        <li><b>1</b><span>Send your photo</span></li>
        <li><b>2</b><span>Approve the quote</span></li>
        <li><b>3</b><span>Delivered in 4–6 weeks</span></li>
      </ol>
      <div class="hx__cta">
        <a class="btn btn--dark" href="<?= e(url('product.php?id=custom-relief-portrait')) ?>" data-magnetic>Start from <?= inr(vv_product('custom-relief-portrait')['price']) ?></a>
        <a class="btn btn--ghost-dark" href="<?= e(whatsapp_link('Hi, I would like to commission a wooden relief portrait.')) ?>" target="_blank" rel="noopener">Send photo on WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<!-- ============ TESTIMONIALS (SAMPLE — replace with real reviews before launch) ============ -->
<section class="section section--ivory quotes2">
  <div class="wrap">
    <header class="section__head reveal center-head">
      <p class="eyebrow">Kind Words</p>
      <h2 class="display">Treasured in homes <em>across India</em>.</h2>
    </header>
  </div>
  <div class="quote-marquee">
    <div class="quote-marquee__track">
      <?php for ($i = 0; $i < 2; $i++): ?>
      <blockquote><div class="stars">★★★★★</div><p>“The Nettur petti was the most talked-about gift at my sister’s wedding. The brass work is stunning in person.”</p><cite>Anjali R. · Kochi</cite></blockquote>
      <blockquote><div class="stars">★★★★★</div><p>“We ordered 60 Kathakali mementos for our annual summit. They arrived on time, beautifully packed, every one perfect.”</p><cite>HR Team · Technopark</cite></blockquote>
      <blockquote><div class="stars">★★★★★</div><p>“The relief portrait of my late father brought my mother to tears. The likeness is uncanny.”</p><cite>Suresh K. · Bengaluru</cite></blockquote>
      <blockquote><div class="stars">★★★★★</div><p>“Our teak Krishna is the first thing guests notice. Craftsmanship you can feel.”</p><cite>Meera &amp; Arun · Chennai</cite></blockquote>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- ============ CTA ============ -->
<section class="cta2">
  <div class="wrap">
    <div class="cta2__card reveal" data-spotlight>
      <div>
        <h2 class="display">Looking for something <em>specific?</em></h2>
        <p>Custom sizes, temple orders, bespoke deities or NRI shipping: talk to the gallery directly.</p>
      </div>
      <div class="hx__cta">
        <a class="btn btn--gold btn--xl" href="<?= e(whatsapp_link('Hello, I am looking for a custom piece.')) ?>" target="_blank" rel="noopener" data-magnetic>WhatsApp us</a>
        <a class="btn btn--glass" href="tel:<?= e(BIZ_PHONE_RAW) ?>">Call <?= e(BIZ_PHONE) ?></a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
