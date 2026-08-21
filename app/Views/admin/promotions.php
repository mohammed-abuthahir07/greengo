<div class="two-col">
  <div class="panel reveal">
    <h2>Promotions</h2>
    <?php foreach ($promotions as $p): ?>
      <div class="list-item">
        <strong><?= e($p['title']) ?></strong>
        <p><?= e(human_label((string)$p['type'])) ?> · <?= e((string)$p['value']) ?></p>
        <small><?= e($p['starts_at']) ?> → <?= e($p['ends_at']) ?></small>
      </div>
    <?php endforeach; ?>
    <?php if (!$promotions): ?>
      <div class="empty-state">
        <div class="empty-visual" aria-hidden="true"></div>
        <h3>No offers</h3>
        <p>Created promotions will appear here with their schedule and value.</p>
      </div>
    <?php endif; ?>
  </div>
  <div class="panel reveal">
    <h2>Create promotion</h2>
    <form method="post" action="<?= url('/admin/promotions') ?>" class="form-stack">
      <?= csrf_field() ?>
      <label>Title<input name="title" required></label>
      <label>Description<textarea name="description" rows="3"></textarea></label>
      <label>Type
        <select name="type">
          <option value="WALLET_BONUS_PERCENT">Wallet bonus %</option>
          <option value="FLAT_BONUS">Flat bonus</option>
          <option value="BILL_DISCOUNT_PERCENT">Bill discount %</option>
          <option value="REFERRAL">Referral</option>
        </select>
      </label>
      <label>Value<input type="number" step="0.01" name="value" required></label>
      <label>Starts<input type="datetime-local" name="starts_at" required></label>
      <label>Ends<input type="datetime-local" name="ends_at" required></label>
      <label>Zone
        <select name="target_zone_id">
          <option value="">All</option>
          <?php foreach ($zones as $z): ?>
            <option value="<?= (int)$z['id'] ?>"><?= e($z['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <button class="btn btn-primary" type="submit">Create</button>
    </form>
  </div>
</div>
