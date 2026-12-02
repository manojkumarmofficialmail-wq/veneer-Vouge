<?php
require __DIR__ . '/includes/bootstrap.php';
$active = 'about';
$pageTitle = 'Our Story — ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="wrap">
    <p class="eyebrow">Our Story</p>
    <h1>A family of <em>craftsmen</em>,<br>a gallery for the world.</h1>
  </div>
</section>

<section class="section section--tight">
  <div class="wrap about">
    <div class="about__img reveal"><img src="<?= e(img('teak-saraswathi.jpg')) ?>" alt="Teakwood Saraswathi" loading="lazy"></div>
    <div class="about__copy reveal">
      <p class="lead">Veneer &amp; Vogue Art Collective was founded in Karamana, Thiruvananthapuram, by <strong>Sudarsanan L. Asary</strong>, from a family whose hands have shaped wood for generations.</p>
      <p>In Kerala, the Asari community has long been the keeper of the carpenter’s and carver’s art, raising temple ceilings, palace doors and the intricate idols that devotees treasure for lifetimes. We started the collective with one simple belief: these heirloom crafts deserve a home in modern living rooms, offices and pooja rooms across India and beyond.</p>
      <p>Today we bring together sandalwood and teak carvers, bronze casters, stone sculptors, mural painters and young artists under one roof. You get honest materials, authentic workmanship and a direct line to the people who make it.</p>
      <div class="values">
        <div><strong>Authentic</strong><span>Real sandalwood, seasoned teak and classical bronze. Never resin or plastic.</span></div>
        <div><strong>Fair</strong><span>Artisans are paid fairly for their time and skill.</span></div>
        <div><strong>Personal</strong><span>Talk to us directly, on the phone, on WhatsApp or in our gallery.</span></div>
      </div>
      <p class="footer__badge footer__badge--dark"><span>MSME</span> Registered under Udyam, Ministry of MSME, Govt. of India · <?= e(BIZ_UDYAM) ?></p>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="wrap cta-band__inner reveal">
    <div><h2>Visit the <em>gallery</em></h2><p><?= e(BIZ_ADDRESS_1) ?>, <?= e(BIZ_ADDRESS_2) ?> · <?= e(BIZ_HOURS) ?></p></div>
    <div class="hero__cta"><a class="btn btn--gold" href="<?= e(url('contact.php')) ?>">Get directions</a></div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
