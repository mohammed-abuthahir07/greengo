<section class="auth-shell">
  <div class="auth-card reveal">
    <p class="brand-hero compact">GreenLoop</p>
    <h1>Sign in</h1>
    <p class="lede">Customers, collectors, and admins use the same gate — role decides your portal.</p>
    <form method="post" action="<?= url('/login') ?>" class="form-stack">
      <?= csrf_field() ?>
      <label>Phone<input type="text" name="phone" required placeholder="9000000002"></label>
      <label>Password<input type="password" name="password" required placeholder="password123"></label>
      <button class="btn btn-primary" type="submit">Continue</button>
    </form>
    <p class="hint">Demo — Customer 9000000002 · Collector 9000000004 · Admin 9000000001 · password: password123</p>
    <p><a href="<?= url('/register') ?>">Create a customer account</a></p>
  </div>
</section>
