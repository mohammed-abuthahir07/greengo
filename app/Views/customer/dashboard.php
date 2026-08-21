<div class="kpi-grid">
  <article class="kpi kpi-wallet reveal">
    <p class="eyebrow">Wallet</p>
    <strong><?= money($wallet['balance'] ?? 0) ?></strong>
    <span>Available credit</span>
  </article>
  <article class="kpi reveal" data-delay="80">
    <p class="eyebrow">Wet waste this month</p>
    <strong><?= money($accrual['total_amount'] ?? 0) ?></strong>
    <span><?= number_format((float)($accrual['total_weight'] ?? 0), 2) ?> kg so far</span>
  </article>
  <article class="kpi reveal" data-delay="160">
    <p class="eyebrow">House code</p>
    <strong><?= e($address['house_code'] ?? '—') ?></strong>
    <span><?= e($address['line1'] ?? '') ?></span>
  </article>
</div>

<div class="quick-actions reveal">
  <a class="quick-action" href="<?= url('/app/pickup') ?>">
    <strong>Request pickup</strong>
    <span>Instant, next-day, or recurring</span>
  </a>
  <a class="quick-action" href="<?= url('/app/wallet') ?>">
    <strong>Wallet</strong>
    <span>Credits and ledger</span>
  </a>
  <a class="quick-action" href="<?= url('/app/bills') ?>">
    <strong>Bills</strong>
    <span>Monthly wet-waste invoices</span>
  </a>
</div>

<div class="panel reveal">
  <div class="panel-head">
    <h2>Recent pickups</h2>
    <a class="btn btn-primary btn-sm" href="<?= url('/app/pickup') ?>">Request pickup</a>
  </div>
  <?php if (empty($pickups)): ?>
    <div class="empty-state">
      <div class="empty-visual" aria-hidden="true"></div>
      <h3>No pickups yet</h3>
      <p>Request a collection to start earning wallet credit for recyclables.</p>
      <a class="btn btn-primary btn-sm" href="<?= url('/app/pickup') ?>">Request pickup</a>
    </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>ID</th><th>Type</th><th>Status</th><th>Collector</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($pickups as $p): ?>
        <tr>
          <td>#<?= (int)$p['id'] ?></td>
          <td><?= e(human_label((string)$p['request_type'])) ?></td>
          <td><?= status_badge($p['status']) ?></td>
          <td><?= e($p['collector_name'] ?? '—') ?></td>
          <td>
            <?php if (in_array($p['status'], ['ASSIGNED','EN_ROUTE'], true)): ?>
              <a href="<?= url('/app/tracking/' . $p['id']) ?>">Track</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
