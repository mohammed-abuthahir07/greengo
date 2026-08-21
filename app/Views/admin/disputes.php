<div class="panel reveal">
  <h2>Disputes</h2>
  <?php foreach ($disputes as $d): ?>
    <div class="list-item">
      <div class="panel-head">
        <strong><?= e($d['full_name']) ?> · <?= e($d['phone']) ?></strong>
        <?= status_badge($d['status']) ?>
      </div>
      <p><?= e($d['reason']) ?></p>
      <small>Pickup #<?= e((string)($d['pickup_request_id'] ?? '—')) ?> · <?= e($d['created_at']) ?></small>
      <?php if ($d['status'] === 'OPEN' || $d['status'] === 'IN_REVIEW'): ?>
        <form method="post" action="<?= url('/admin/disputes/' . $d['id']) ?>" class="form-stack form-inline">
          <?= csrf_field() ?>
          <select name="status">
            <option value="RESOLVED">Resolve</option>
            <option value="REJECTED">Reject</option>
            <option value="IN_REVIEW">In review</option>
          </select>
          <input name="resolution_note" placeholder="Resolution note" required>
          <button class="btn btn-primary btn-sm" type="submit">Update</button>
        </form>
      <?php else: ?>
        <p class="hint"><?= e($d['resolution_note'] ?? '') ?></p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  <?php if (!$disputes): ?>
    <div class="empty-state">
      <div class="empty-visual" aria-hidden="true"></div>
      <h3>No disputes</h3>
      <p>Open customer reports will appear here for review.</p>
    </div>
  <?php endif; ?>
</div>
