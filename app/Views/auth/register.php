<section class="auth-shell auth-shell-wide">
  <div class="auth-layout">
    <aside class="auth-aside">
      <p class="eyebrow">Join the pilot</p>
      <h2>Create your household account.</h2>
      <p>Register with your phone, add your address, and get a house code for pickups.</p>
      <ul class="auth-points">
        <li>Request instant, next-day, or weekly pickups</li>
        <li>Earn wallet credit when recyclables are weighed</li>
        <li>Pay wet-waste bills from your wallet</li>
      </ul>
    </aside>
    <div class="auth-card auth-card-wide reveal">
      <div class="auth-card-head">
        <h1>Create an account</h1>
        <p>Already registered? <a href="<?= url('/login') ?>">Sign in</a></p>
      </div>
      <form method="post" action="<?= url('/register') ?>" class="form-stack">
        <?= csrf_field() ?>
        <fieldset class="form-fieldset">
          <legend>Account</legend>
          <label for="full_name">Full name<input id="full_name" name="full_name" required autocomplete="name" placeholder="Your name"></label>
          <div class="form-row">
            <label for="phone">Phone<input id="phone" name="phone" required autocomplete="tel" placeholder="10-digit mobile"></label>
            <label for="email">Email (optional)<input id="email" type="email" name="email" autocomplete="email" placeholder="you@email.com"></label>
          </div>
          <label for="password">Password<input id="password" type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="At least 6 characters"></label>
        </fieldset>
        <fieldset class="form-fieldset">
          <legend>Pickup address</legend>
          <label for="line1">Address line<input id="line1" name="line1" required autocomplete="address-line1" placeholder="Street, building, landmark"></label>
          <div class="form-row">
            <label for="city">City<input id="city" name="city" required value="Chennai" autocomplete="address-level2"></label>
            <label for="pincode">PIN code<input id="pincode" name="pincode" required autocomplete="postal-code" placeholder="600017"></label>
          </div>
          <label for="zone_id">Zone
            <select id="zone_id" name="zone_id">
              <option value="">Select zone</option>
              <?php foreach ($zones as $z): ?>
                <option value="<?= (int)$z['id'] ?>"><?= e($z['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </fieldset>
        <div class="form-row">
          <label for="language">Language
            <select id="language" name="language">
              <option value="en">English</option>
              <option value="ta">Tamil</option>
            </select>
          </label>
          <label for="referral_code">Referral code (optional)<input id="referral_code" name="referral_code" placeholder="If you have one"></label>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Register</button>
      </form>
    </div>
  </div>
</section>
