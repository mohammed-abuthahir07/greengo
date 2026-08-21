<div class="two-col">
  <div class="panel reveal">
    <h2>Raise a dispute</h2>
    <form method="post" action="<?= url('/app/disputes') ?>" class="form-stack">
      <?= csrf_field() ?>
      <label>Pickup
        <select name="pickup_request_id">
          <option value="">Select pickup</option>
          <?php foreach ($pickups as $p): ?>
            <option value="<?= (int)$p['id'] ?>">#<?= (int)$p['id'] ?> · <?= e($p['status']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Reason<textarea name="reason" required rows="4"></textarea></label>
      <button class="btn btn-primary" type="submit">Submit</button>
    </form>
  </div>
  <div class="panel reveal" data-delay="100">
    <h2>Your disputes</h2>
    <?php foreach ($disputes as $d): ?>
      <div class="list-item">
        <div><?= status_badge($d['status']) ?></div>
        <p><?= e($d['reason']) ?></p>
        <small><?= e($d['created_at']) ?></small>
      </div>
    <?php endforeach; ?>
    <?php if (!$disputes): ?><p>No disputes yet.</p><?php endif; ?>
  </div>
</div>
