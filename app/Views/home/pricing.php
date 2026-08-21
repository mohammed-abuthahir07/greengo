<?php
$typeLabels = [
    'DRY_RECYCLABLE' => 'Dry recyclable',
    'WET_NON_RECYCLABLE' => 'Wet / non-recyclable',
    'HAZARDOUS' => 'Hazardous',
    'E_WASTE' => 'E-waste',
];
$recyclableCount = 0;
$billCount = 0;
foreach ($categories as $cat) {
    if ((int)$cat['is_recyclable']) {
        $recyclableCount++;
    } else {
        $billCount++;
    }
}
?>
<section class="rates-page">
  <section class="page-hero rates-hero reveal">
    <div class="rates-hero-copy">
      <p class="eyebrow">Published ₹ / kg</p>
      <h1>Live rate card</h1>
      <p>Recyclables credit your wallet as soon as the collector confirms the weight. Wet and non-recyclable waste is billed monthly, like a utility.</p>
      <div class="rates-chips">
        <span>Instant credit on recyclables</span>
        <span>Monthly bill on wet waste</span>
        <span>Versioned rates — old pickups stay unchanged</span>
      </div>
    </div>
    <div class="rates-hero-aside">
      <article class="rate-callout rate-callout-earn">
        <p class="eyebrow">Recyclables</p>
        <strong><?= (int)$recyclableCount ?> materials</strong>
        <span>Paid into your in-app wallet</span>
      </article>
      <article class="rate-callout rate-callout-bill">
        <p class="eyebrow">Wet waste</p>
        <strong><?= (int)$billCount ?> service <?= $billCount === 1 ? 'fee' : 'fees' ?></strong>
        <span>Added to the monthly invoice</span>
      </article>
    </div>
  </section>

  <section class="section rates-section">
    <div class="wrap">
      <div class="panel rates-card reveal">
        <div class="panel-head">
          <div>
            <h2>Current rates</h2>
            <p class="hint">Same figures collectors use at the door.</p>
          </div>
        </div>
        <?php if (empty($categories)): ?>
          <div class="empty-state">
            <div class="empty-visual" aria-hidden="true"></div>
            <h3>No rates yet</h3>
            <p>The live rate card will appear here once categories are published.</p>
          </div>
        <?php else: ?>
        <div class="table-wrap">
          <table class="data-table rates-table">
            <thead>
              <tr>
                <th>Material</th>
                <th>Type</th>
                <th>Rate</th>
                <th>Settlement</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($categories as $cat): ?>
              <?php $recyclable = (int)$cat['is_recyclable'] === 1; ?>
              <tr class="<?= $recyclable ? '' : 'is-wet' ?>">
                <td>
                  <span class="rate-cat">
                    <span class="rate-dot<?= $recyclable ? '' : ' is-wet' ?>" aria-hidden="true"></span>
                    <strong><?= e($cat['name']) ?></strong>
                  </span>
                </td>
                <td>
                  <span class="rate-type"><?= e($typeLabels[$cat['type']] ?? ucwords(strtolower(str_replace('_', ' ', (string)$cat['type'])))) ?></span>
                </td>
                <td>
                  <span class="rate-amount"><?= $cat['current_rate'] !== null ? money($cat['current_rate']) : '—' ?></span>
                  <small class="rate-unit">/ <?= e($cat['unit'] ?: 'kg') ?></small>
                </td>
                <td>
                  <span class="rate-settle <?= $recyclable ? 'is-credit' : 'is-bill' ?>">
                    <?= $recyclable ? 'Instant wallet credit' : 'Monthly service bill' ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
      <p class="rates-footnote reveal">New rate versions never rewrite past collections. Enable wallet offset in Profile if you want credit applied to the monthly bill.</p>
      <div class="rates-cta reveal">
        <a class="btn btn-primary" href="<?= url('/register') ?>">Create a household account</a>
        <a class="btn btn-ghost" href="<?= url('/how-it-works') ?>">See how billing works</a>
      </div>
    </div>
  </section>
</section>
