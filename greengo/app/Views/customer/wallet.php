<div class="kpi-grid">
  <article class="kpi reveal">
    <p class="eyebrow">Available balance</p>
    <strong data-wallet><?= money($wallet['balance'] ?? 0) ?></strong>
  </article>
</div>
<div class="panel reveal">
  <h2>Ledger</h2>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>When</th><th>Type</th><th>Amount</th><th>Balance</th><th>Note</th></tr></thead>
      <tbody>
      <?php foreach ($transactions as $t): ?>
        <tr>
          <td><?= e($t['created_at']) ?></td>
          <td><?= e($t['type']) ?></td>
          <td><?= money($t['amount']) ?></td>
          <td><?= money($t['balance_after']) ?></td>
          <td><?= e($t['description'] ?? $t['reference']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
