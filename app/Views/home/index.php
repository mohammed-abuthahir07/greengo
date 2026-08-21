<div class="home">
<section class="hero">
  <div class="wrap hero-grid">
    <div class="hero-copy reveal">
      <p class="eyebrow">Tamil Nadu civic collection pilot</p>
      <h1>Turn sorted waste into wallet credit.</h1>
      <p class="lede">Request a pickup like ordering food. Recyclables pay instantly. Wet waste is billed monthly — clean, auditable, and civic-ready.</p>
      <div class="hero-cta">
        <a class="btn btn-primary" href="<?= url('/register') ?>">Start a pickup</a>
        <a class="btn btn-ghost" href="<?= url('/how-it-works') ?>">See how it works</a>
      </div>
      <div class="hero-trust">
        <span>Zone-based collectors</span>
        <span>Live ₹ / kg rate card</span>
        <span>Pay bills with wallet credit</span>
      </div>
    </div>
    <div class="hero-visual reveal reveal-right" data-delay="120">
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
  </div>
</section>

<section class="wrap">
  <div class="stats-strip reveal">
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
  </div>
</section>

<section class="section">
  <div class="wrap">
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
        <p>Wallet credit on recyclables now. Wet waste is added to a month-end bill.</p>
      </article>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>The loop, from request to credit.</h2>
      <p>GreenLoop already runs this flow for households, collectors, and admins.</p>
    </div>
    <div class="loop-flow">
      <div class="loop-node reveal" data-delay="0"><strong>1</strong><span>Request pickup</span></div>
      <div class="loop-node reveal" data-delay="70"><strong>2</strong><span>Zone assignment</span></div>
      <div class="loop-node reveal" data-delay="140"><strong>3</strong><span>Collector weighs</span></div>
      <div class="loop-node reveal" data-delay="210"><strong>4</strong><span>Rate card value</span></div>
      <div class="loop-node reveal" data-delay="280"><strong>5</strong><span>Wallet credit</span></div>
      <div class="loop-node reveal" data-delay="350"><strong>6</strong><span>Pickup complete</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Pickup when you need it.</h2>
      <p>Same request form. Three timings that match how households actually dispose of waste.</p>
    </div>
    <div class="feature-grid">
      <article class="feature-card reveal" data-delay="0">
        <p class="eyebrow">Instant</p>
        <h3>On-demand</h3>
        <p>Raise a pickup now. On-duty collectors in your ward can accept from the job queue.</p>
      </article>
      <article class="feature-card reveal" data-delay="80">
        <p class="eyebrow">Next day</p>
        <h3>Scheduled morning</h3>
        <p>Book for the next day so bags are ready at the gate without waiting around.</p>
      </article>
      <article class="feature-card reveal" data-delay="160">
        <p class="eyebrow">Recurring</p>
        <h3>Weekly Monday</h3>
        <p>Set a repeating slot for wet and dry streams — built for apartment routines.</p>
      </article>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>What we weigh at the door.</h2>
      <p>Collectors enter kg per category. Recyclables credit the wallet. Wet waste is added to the monthly bill.</p>
    </div>
    <div class="material-grid">
      <article class="material-card reveal" data-delay="0"><span class="material-dot"></span><h3>Newspaper</h3><p>Dry recyclable · Instant credit</p></article>
      <article class="material-card reveal" data-delay="50"><span class="material-dot"></span><h3>Cardboard</h3><p>Dry recyclable · Instant credit</p></article>
      <article class="material-card reveal" data-delay="100"><span class="material-dot"></span><h3>Plastic</h3><p>Dry recyclable · Instant credit</p></article>
      <article class="material-card reveal" data-delay="150"><span class="material-dot"></span><h3>Glass</h3><p>Dry recyclable · Instant credit</p></article>
      <article class="material-card reveal" data-delay="200"><span class="material-dot"></span><h3>Copper</h3><p>Dry recyclable · Instant credit</p></article>
      <article class="material-card reveal" data-delay="250"><span class="material-dot"></span><h3>E-waste</h3><p>E-waste · Instant credit</p></article>
      <article class="material-card material-card-wet reveal" data-delay="300"><span class="material-dot"></span><h3>Wet / non-recyclable</h3><p>Service fee · Monthly bill</p></article>
    </div>
    <p class="section-link reveal"><a class="btn btn-ghost" href="<?= url('/pricing') ?>">See the live rate card</a></p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="split-explain">
      <article class="split-card split-earn reveal">
        <p class="eyebrow">Recyclables</p>
        <h2>Earn in your wallet.</h2>
        <p>When the collector confirms weights, GreenLoop applies the active zone rate card and credits recyclable value instantly. Track every credit in the household ledger.</p>
        <a href="<?= url('/register') ?>">Create a household account</a>
      </article>
      <article class="split-card split-bill reveal reveal-right" data-delay="120">
        <p class="eyebrow">Wet waste</p>
        <h2>Bill it like a utility.</h2>
        <p>Non-recyclable kg adds up all month. Admin runs billing and can offset the invoice with wallet balance if you enable it in Profile.</p>
        <a href="<?= url('/how-it-works') ?>">See how billing works</a>
      </article>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Built for every role in the loop.</h2>
      <p>One platform. Your role decides whether you land in the household app, collector hub, or operations console.</p>
    </div>
    <div class="audience-grid">
      <article class="audience-card reveal" data-delay="0">
        <p class="eyebrow">Households</p>
        <h3>Customers</h3>
        <ul class="checklist">
          <li>House code for every address</li>
          <li>Request, track, and rate pickups</li>
          <li>Wallet, bills, offers, disputes</li>
        </ul>
        <a class="btn btn-primary btn-sm" href="<?= url('/register') ?>">Get started</a>
      </article>
      <article class="audience-card reveal" data-delay="90">
        <p class="eyebrow">Field partners</p>
        <h3>Collectors</h3>
        <ul class="checklist">
          <li>Go on duty and view jobs in your zone</li>
          <li>Accept jobs and weigh on-site</li>
          <li>Live ₹ preview before confirmation</li>
        </ul>
        <a class="btn btn-ghost btn-sm" href="<?= url(\App\Core\Auth::check() ? '/partners' : '/login') ?>">Become a collector</a>
      </article>
      <article class="audience-card reveal" data-delay="180">
        <p class="eyebrow">Civic ops</p>
        <h3>Admin & fleet</h3>
        <ul class="checklist">
          <li>Zones, users, and rate versions</li>
          <li>Promotions, billing, disputes</li>
          <li>Collection reports by category</li>
        </ul>
        <a class="btn btn-ghost btn-sm" href="<?= url('/login') ?>">Sign in</a>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Civic-ready by design.</h2>
      <p>GreenLoop is built for auditable household collection — not a one-off scrap visit.</p>
    </div>
    <div class="trust-grid">
      <article class="trust-item reveal" data-delay="0"><h3>House codes</h3><p>Every address gets a unique code so collectors identify the right gate, every time.</p></article>
      <article class="trust-item reveal" data-delay="70"><h3>Zone routing</h3><p>Pickups go to on-duty collectors in the household’s ward — not a city-wide free-for-all.</p></article>
      <article class="trust-item reveal" data-delay="140"><h3>Versioned rates</h3><p>₹/kg is published on a rate card. New versions never silently rewrite old collections.</p></article>
      <article class="trust-item reveal" data-delay="210"><h3>Disputes</h3><p>If a weight looks wrong, raise a report against that pickup and operations can resolve it.</p></article>
    </div>
  </div>
</section>

<?php if (!empty($promotions)): ?>
<section class="section section-alt">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Live offers</h2>
      <p>Loyalty and seasonal bonuses that reward consistent segregation.</p>
    </div>
    <div class="promo-row">
      <?php
        $homeTypeLabels = [
            'WALLET_BONUS_PERCENT' => 'Wallet bonus',
            'FLAT_BONUS' => 'Flat bonus',
            'BILL_DISCOUNT_PERCENT' => 'Bill discount',
            'REFERRAL' => 'Referral',
        ];
        $homeKinds = [
            'WALLET_BONUS_PERCENT' => 'wallet',
            'FLAT_BONUS' => 'flat',
            'BILL_DISCOUNT_PERCENT' => 'bill',
            'REFERRAL' => 'referral',
        ];
      ?>
      <?php foreach ($promotions as $i => $promo): ?>
        <?php
          $type = (string)$promo['type'];
          $kind = $homeKinds[$type] ?? 'wallet';
          $label = $homeTypeLabels[$type] ?? ucwords(strtolower(str_replace('_', ' ', $type)));
          $raw = (float)$promo['value'];
          $num = abs($raw - round($raw)) < 0.001
            ? (string)(int)round($raw)
            : rtrim(rtrim(number_format($raw, 2, '.', ''), '0'), '.');
          $figure = str_contains($type, 'PERCENT') ? $num . '%' : '₹' . $num;
        ?>
        <article class="promo-tile is-<?= e($kind) ?> reveal" data-delay="<?= $i * 80 ?>">
          <div class="promo-body">
            <p class="eyebrow"><?= e($label) ?></p>
            <p class="promo-figure"><?= e($figure) ?></p>
            <h3><?= e($promo['title']) ?></h3>
            <p class="promo-copy"><?= e($promo['description']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Questions households ask first.</h2>
      <p>Straight answers from the same settlement rules the app uses.</p>
    </div>
    <div class="home-faq faq reveal">
      <details open><summary>When do I get paid for recyclables?</summary><p>Instantly into your in-app wallet when the collector confirms the weights.</p></details>
      <details><summary>When is wet waste billed?</summary><p>Weights add up all month. Invoices are generated when admin runs billing, typically at the start of the next month.</p></details>
      <details><summary>Can my wallet pay the bill?</summary><p>Yes — turn on wallet offset in Profile.</p></details>
      <details><summary>How is a collector assigned?</summary><p>Requests are fulfilled by on-duty collectors in your zone. You can track them once the job is assigned or en route.</p></details>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="cta-band reveal">
      <h2>Ready to close the loop?</h2>
      <p>Join the pilot as a household or collector partner.</p>
      <div class="hero-cta">
        <a class="btn btn-primary" href="<?= url('/register') ?>">Create a customer account</a>
        <a class="btn btn-ghost" href="<?= url(\App\Core\Auth::check() ? '/partners' : '/login') ?>">Become a collector</a>
      </div>
    </div>
  </div>
</section>
</div>
