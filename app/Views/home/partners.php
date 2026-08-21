<section class="partners-page">
  <section class="page-hero rates-hero partners-hero reveal">
    <div class="rates-hero-copy">
      <p class="eyebrow">Field partners</p>
      <h1>Our collectors</h1>
      <p>These are the people who pick up from your gate. The list is live from the same roster admin uses, so new collectors show here as soon as they are added.</p>
      <div class="rates-chips">
        <span>Zone-based assignment</span>
        <span>Weigh at the door</span>
        <span>On-duty partners accept jobs first</span>
      </div>
    </div>
    <div class="partners-metrics">
      <article class="partner-metric">
        <strong data-count="<?= (int)$collectorStats['total'] ?>">0</strong>
        <span>Collectors</span>
      </article>
      <article class="partner-metric is-live">
        <strong data-count="<?= (int)$collectorStats['on_duty'] ?>">0</strong>
        <span>On duty now</span>
      </article>
      <article class="partner-metric">
        <strong data-count="<?= (int)$collectorStats['zones'] ?>">0</strong>
        <span>Zones covered</span>
      </article>
    </div>
  </section>

  <section class="section partners-section">
    <div class="wrap">
      <div class="section-head reveal">
        <h2>Live roster</h2>
        <p>Name, zone, vehicle, and rating — the same details households see when a pickup is assigned.</p>
      </div>

      <?php if (empty($collectors)): ?>
        <div class="panel reveal">
          <div class="empty-state">
            <div class="empty-visual" aria-hidden="true"></div>
            <h3>No collectors yet</h3>
            <p>When an admin adds a collector, they will show here with their zone and vehicle.</p>
          </div>
        </div>
      <?php else: ?>
        <div class="collector-grid">
          <?php foreach ($collectors as $i => $collector): ?>
            <?php $onDuty = (int)($collector['is_on_duty'] ?? 0) === 1; ?>
            <article class="collector-card<?= $onDuty ? ' is-on' : '' ?> reveal" data-delay="<?= min($i, 8) * 60 ?>">
              <div class="collector-card-top">
                <span class="collector-avatar" aria-hidden="true"><?= e(strtoupper(substr((string)$collector['full_name'], 0, 1))) ?></span>
                <span class="duty-pill<?= $onDuty ? ' is-on' : '' ?>">
                  <span class="duty-dot" aria-hidden="true"></span>
                  <?= $onDuty ? 'On duty' : 'Off duty' ?>
                </span>
              </div>
              <h3><?= e($collector['full_name']) ?></h3>
              <p class="collector-zone"><?= e($collector['zone_name'] ?: 'No zone assigned') ?></p>
              <?php if (!empty($collector['zone_city'])): ?>
                <p class="collector-city"><?= e($collector['zone_city']) ?></p>
              <?php endif; ?>
              <ul class="collector-meta">
                <li class="is-vehicle"><?= e($collector['vehicle_type'] ?: 'Vehicle not set') ?></li>
                <li class="is-rating">★ <?= number_format((float)($collector['rating_avg'] ?? 5), 1) ?></li>
              </ul>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="partners-join reveal">
        <div class="partners-join-copy">
          <p class="eyebrow">Join the roster</p>
          <h2>Become a collector</h2>
          <p>Accept zone jobs, weigh at the door, and keep households moving. Sign in with the collector account an admin created for you.</p>
        </div>
        <a class="btn btn-copper" href="<?= url('/login') ?>">Collector sign in</a>
      </div>
    </div>
  </section>
</section>
