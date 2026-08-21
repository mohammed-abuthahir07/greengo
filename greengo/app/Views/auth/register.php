<section class="auth-shell">
  <div class="auth-card reveal">
    <p class="brand-hero compact">GreenLoop</p>
    <h1>Create account</h1>
    <form method="post" action="<?= url('/register') ?>" class="form-stack">
      <?= csrf_field() ?>
      <label>Full name<input name="full_name" required></label>
      <label>Phone<input name="phone" required></label>
      <label>Email<input type="email" name="email"></label>
      <label>Password<input type="password" name="password" required minlength="6"></label>
      <label>Address line<input name="line1" required></label>
      <div class="form-row">
        <label>City<input name="city" required value="Chennai"></label>
        <label>Pincode<input name="pincode" required></label>
      </div>
      <label>Zone
        <select name="zone_id">
          <option value="">Select zone</option>
          <?php foreach ($zones as $z): ?>
            <option value="<?= (int)$z['id'] ?>"><?= e($z['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Language
        <select name="language">
          <option value="en">English</option>
          <option value="ta">Tamil</option>
        </select>
      </label>
      <label>Referral code (optional)<input name="referral_code"></label>
      <button class="btn btn-primary" type="submit">Register</button>
    </form>
  </div>
</section>
