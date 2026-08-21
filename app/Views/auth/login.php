<section class="auth-shell">
  <div class="auth-layout">
    <aside class="auth-aside">
      <p class="eyebrow">GreenLoop</p>
      <h2>Waste pickup that pays you back.</h2>
      <p>One sign-in for households, collectors, and admins. Your role opens the right portal.</p>
      <ul class="auth-points">
        <li>Instant wallet credit on recyclables</li>
        <li>Zone-based collector assignment</li>
        <li>Monthly wet-waste billing</li>
      </ul>
    </aside>
    <div class="auth-card reveal">
      <div class="auth-card-head">
        <h1>Sign in</h1>
        <p>Use your registered phone number and password.</p>
      </div>
      <form method="post" action="<?= url('/login') ?>" class="form-stack">
        <?= csrf_field() ?>
        <label for="phone">Phone number
          <input id="phone" type="text" name="phone" required placeholder="10-digit mobile" autocomplete="username" inputmode="numeric">
        </label>
        <label for="password">Password
          <input id="password" type="password" name="password" required placeholder="Enter your password" autocomplete="current-password">
        </label>
        <button class="btn btn-primary btn-block" type="submit">Continue</button>
      </form>
      <p class="auth-switch">New household? <a href="<?= url('/register') ?>">Create a customer account</a></p>
    </div>
  </div>
</section>
