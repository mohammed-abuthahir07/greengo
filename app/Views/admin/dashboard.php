<div class="kpi-grid kpi-grid-quad">
  <article class="kpi reveal"><p class="eyebrow">Pickups</p><strong data-count="<?= (int)$pickupStats['total'] ?>"><?= (int)$pickupStats['total'] ?></strong></article>
  <article class="kpi reveal" data-delay="60"><p class="eyebrow">Collected</p><strong data-count="<?= (int)$pickupStats['collected'] ?>"><?= (int)$pickupStats['collected'] ?></strong></article>
  <article class="kpi reveal" data-delay="120"><p class="eyebrow">Open / active</p><strong data-count="<?= (int)$pickupStats['requested'] + (int)$pickupStats['active'] ?>"><?= (int)$pickupStats['requested'] + (int)$pickupStats['active'] ?></strong></article>
  <article class="kpi kpi-wallet reveal" data-delay="180"><p class="eyebrow">Paid to wallets</p><strong><?= money($paidOut) ?></strong></article>
</div>
<div class="panel reveal">
  <h2>Users by role</h2>
  <?php if (empty($roleCounts)): ?>
    <div class="empty-state">
      <div class="empty-visual" aria-hidden="true"></div>
      <h3>No users</h3>
      <p>Role counts will appear once accounts exist.</p>
    </div>
  <?php else: ?>
  <div class="role-grid">
    <?php foreach ($roleCounts as $r): ?>
      <article class="role-stat">
        <p class="eyebrow"><?= e(human_label((string)$r['role'])) ?></p>
        <strong><?= (int)$r['total'] ?></strong>
      </article>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
