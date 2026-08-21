<section class="hero">
  <div class="hero-copy reveal">
    <p class="brand-hero">GreenLoop</p>
    <h1>Turn sorted waste into wallet credit.</h1>
    <p class="lede">Request a pickup like ordering food. Recyclables pay instantly. Wet waste bills monthly — clean, auditable, civic-ready.</p>
    <div class="hero-cta">
      <a class="btn btn-primary" href="<?= url('/register') ?>">Start a pickup</a>
      <a class="btn btn-ghost" href="<?= url('/how-it-works') ?>">See how it works</a>
    </div>
  </div>
  <div class="hero-visual reveal" data-delay="120">
    <div class="hero-illustration" aria-hidden="true">
      <div class="orbit orbit-1"></div>
      <div class="orbit orbit-2"></div>
      <div class="hero-core">
        <span>₹</span>
        <small>Wallet</small>
      </div>
      <div class="float-chip chip-a">Newspaper</div>
      <div class="float-chip chip-b">Plastic</div>
      <div class="float-chip chip-c">Copper</div>
    </div>
  </div>
</section>

<section class="stats-strip reveal">
  <div class="stat">
    <strong data-count="<?= (int)$stats['kg_recycled'] ?>">0</strong>
    <span>kg recycled</span>
  </div>
  <div class="stat">
    <strong data-count="<?= (int)$stats['paid_out'] ?>" data-prefix="₹">0</strong>
    <span>paid to households</span>
  </div>
  <div class="stat">
    <strong data-count="<?= (int)$stats['co2_saved'] ?>">0</strong>
    <span>kg CO₂ avoided</span>
  </div>
  <div class="stat">
    <strong data-count="<?= (int)$stats['households'] ?>">0</strong>
    <span>active homes</span>
  </div>
</section>

<section class="section">
  <div class="section-head reveal">
    <h2>Three steps. One clean loop.</h2>
    <p>Segregate at home, request a collector, get paid for recyclables.</p>
  </div>
  <div class="steps">
    <article class="step reveal" data-delay="0">
      <span class="step-num">01</span>
      <h3>Segregate</h3>
      <p>Dry recyclables vs wet/non-recyclable — we show you what belongs where.</p>
    </article>
    <article class="step reveal" data-delay="100">
      <span class="step-num">02</span>
      <h3>Request pickup</h3>
      <p>Instant, next-day, or recurring. Track your collector once assigned.</p>
    </article>
    <article class="step reveal" data-delay="200">
      <span class="step-num">03</span>
      <h3>Earn & settle</h3>
      <p>Wallet credit on recyclables now. Wet waste totals into a month-end bill.</p>
    </article>
  </div>
</section>

<?php if (!empty($promotions)): ?>
<section class="section section-alt">
  <div class="section-head reveal">
    <h2>Live offers</h2>
    <p>Loyalty and seasonal bonuses that reward consistent segregation.</p>
  </div>
  <div class="promo-row">
    <?php foreach ($promotions as $i => $promo): ?>
      <article class="promo-tile reveal" data-delay="<?= $i * 80 ?>">
        <p class="eyebrow"><?= e($promo['type']) ?></p>
        <h3><?= e($promo['title']) ?></h3>
        <p><?= e($promo['description']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="section cta-band reveal">
  <h2>Ready to close the loop?</h2>
  <p>Join the pilot as a household or collector partner.</p>
  <div class="hero-cta">
    <a class="btn btn-primary" href="<?= url('/register') ?>">Create customer account</a>
    <a class="btn btn-ghost" href="<?= url('/partners') ?>">Become a collector</a>
  </div>
</section>
