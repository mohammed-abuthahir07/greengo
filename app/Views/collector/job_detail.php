<div class="panel reveal">
  <h2>Job #<?= (int)$pickup['id'] ?> · <?= e($pickup['house_code']) ?></h2>
  <div class="job-meta">
    <?= status_badge($pickup['status']) ?>
  </div>
  <p><?= e($pickup['customer_name']) ?> · <?= e($pickup['customer_phone']) ?></p>
  <p><?= e($pickup['line1'] . ', ' . $pickup['city'] . ' ' . $pickup['pincode']) ?></p>

  <?php if (in_array($pickup['status'], ['ASSIGNED', 'EN_ROUTE'], true)): ?>
    <form method="post" action="<?= url('/collector/jobs/' . $pickup['id'] . '/complete') ?>" class="form-stack" data-weight-form>
      <?= csrf_field() ?>
      <h3>Weight entry</h3>
      <p class="hint">Enter kg per category. Live ₹ uses the current rate card for this zone.</p>
      <?php foreach ($categories as $cat): ?>
        <div class="weight-row">
          <div>
            <strong><?= e($cat['name']) ?></strong>
            <small><?= (int)$cat['is_recyclable'] ? 'Instant credit' : 'Added to monthly bill' ?> · <?= money($cat['current_rate'] ?? 0) ?>/kg</small>
          </div>
          <input type="number" step="0.001" min="0" name="weights[<?= (int)$cat['id'] ?>]" value="0"
                 data-rate="<?= e((string)($cat['current_rate'] ?? 0)) ?>" data-weight-input>
          <output data-line-total>₹0.00</output>
        </div>
      <?php endforeach; ?>
      <div class="total-bar">Estimated recyclable credit: <strong data-grand-total>₹0.00</strong></div>
      <button class="btn btn-copper btn-block" type="submit" data-confetti>Confirm collection</button>
    </form>
  <?php else: ?>
    <h3>Collected items</h3>
    <?php if (empty($items)): ?>
      <div class="empty-state">
        <div class="empty-visual" aria-hidden="true"></div>
        <h3>No items recorded</h3>
        <p>Collection details will appear here after confirmation.</p>
      </div>
    <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Category</th><th>Weight</th><th>Rate</th><th>Amount</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= e($item['category_name']) ?></td>
            <td><?= number_format((float)$item['weight_kg'], 3) ?> kg</td>
            <td><?= money($item['rate_per_unit_used']) ?></td>
            <td><?= money($item['amount']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
