<div class="kpi-grid">
  <article class="kpi reveal"><p class="eyebrow">Pickups</p><strong><?= (int)$pickupStats['total'] ?></strong></article>
  <article class="kpi reveal" data-delay="60"><p class="eyebrow">Collected</p><strong><?= (int)$pickupStats['collected'] ?></strong></article>
  <article class="kpi reveal" data-delay="120"><p class="eyebrow">Open / active</p><strong><?= (int)$pickupStats['requested'] + (int)$pickupStats['active'] ?></strong></article>
  <article class="kpi reveal" data-delay="180"><p class="eyebrow">Paid to wallets</p><strong><?= money($paidOut) ?></strong></article>
</div>
<div class="panel reveal">
  <h2>Users by role</h2>
  <div class="chip-row">
    <?php foreach ($roleCounts as $r): ?>
      <span class="user-chip"><?= e($r['role']) ?>: <?= (int)$r['total'] ?></span>
    <?php endforeach; ?>
  </div>
</div>
