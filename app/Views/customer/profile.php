<div class="panel reveal narrow">
  <h2>Profile & preferences</h2>
  <form method="post" action="<?= url('/app/profile') ?>" class="form-stack">
    <?= csrf_field() ?>
    <label>Full name<input name="full_name" value="<?= e($user['full_name']) ?>" required></label>
    <label>Email<input name="email" type="email" value="<?= e($user['email'] ?? '') ?>"></label>
    <label>Language
      <select name="language">
        <option value="en" <?= $user['language'] === 'en' ? 'selected' : '' ?>>English</option>
        <option value="ta" <?= $user['language'] === 'ta' ? 'selected' : '' ?>>Tamil</option>
      </select>
    </label>
    <label class="check">
      <input type="checkbox" name="wallet_offset_opt_in" value="1" <?= (int)$user['wallet_offset_opt_in'] ? 'checked' : '' ?>>
      Use wallet credit to pay the monthly wet-waste bill
    </label>
    <p class="hint">Referral code: <strong><?= e($user['referral_code'] ?? '') ?></strong></p>
    <button class="btn btn-primary" type="submit">Save</button>
  </form>

  <h3>Addresses</h3>
  <?php foreach ($addresses as $a): ?>
    <div class="list-item">
      <strong><?= e($a['house_code']) ?></strong>
      <p><?= e($a['line1'] . ', ' . $a['city'] . ' ' . $a['pincode']) ?></p>
      <small><?= e($a['zone_name'] ?? 'No zone') ?></small>
    </div>
  <?php endforeach; ?>
  <?php if (!$addresses): ?>
    <div class="empty-state">
      <div class="empty-visual" aria-hidden="true"></div>
      <h3>No addresses</h3>
      <p>Your household address will appear here once it is on file.</p>
    </div>
  <?php endif; ?>
</div>
