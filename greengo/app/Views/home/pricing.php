<section class="page-hero reveal">
  <h1>Transparent rate card</h1>
  <p>Recyclables earn ₹/kg into your wallet. Non-recyclable wet waste is a service fee billed monthly.</p>
</section>

<section class="section">
  <div class="table-wrap reveal">
    <table class="data-table">
      <thead>
        <tr>
          <th>Category</th>
          <th>Type</th>
          <th>Unit</th>
          <th>Current rate</th>
          <th>Settlement</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
          <tr>
            <td><?= e($cat['name']) ?></td>
            <td><?= e($cat['type']) ?></td>
            <td><?= e($cat['unit']) ?></td>
            <td><?= $cat['current_rate'] !== null ? money($cat['current_rate']) : '—' ?></td>
            <td><?= (int)$cat['is_recyclable'] ? 'Instant wallet credit' : 'Monthly bill accrual' ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
