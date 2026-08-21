<div class="kpi-grid">
  <article class="kpi kpi-wallet reveal">
    <p class="eyebrow">Available balance</p>
    <strong data-wallet><?= money($wallet['balance'] ?? 0) ?></strong>
    <span>Credited from recyclable collections</span>
  </article>
</div>
<div class="panel reveal">
  <h2>Ledger</h2>
  <?php if (empty($transactions)): ?>
    <div class="empty-state">
      <div class="empty-visual" aria-hidden="true"></div>
      <h3>No transactions</h3>
      <p>Wallet credits appear here after a collector confirms recyclable weights.</p>
    </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>When</th><th>Type</th><th>Amount</th><th>Balance</th><th>Note</th></tr></thead>
      <tbody>
      <?php foreach ($transactions as $t): ?>
        <tr>
          <td><?= e($t['created_at']) ?></td>
          <td><?= e(human_label((string)$t['type'])) ?></td>
          <td><?= money($t['amount']) ?></td>
          <td><?= money($t['balance_after']) ?></td>
          <td><?= e($t['description'] ?? $t['reference']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
