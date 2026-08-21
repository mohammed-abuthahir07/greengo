<header class="site-header">
  <a class="brand" href="<?= url('/') ?>">
    <span class="brand-mark" aria-hidden="true"></span>
    <span class="brand-text">GreenLoop</span>
  </a>
  <button class="nav-toggle" type="button" data-nav-toggle aria-label="Menu">☰</button>
  <nav class="site-nav" data-nav>
    <a href="<?= url('/how-it-works') ?>">How it works</a>
    <a href="<?= url('/pricing') ?>">Rates</a>
    <a href="<?= url('/offers') ?>">Offers</a>
    <a href="<?= url('/partners') ?>">Collectors</a>
    <a href="<?= url('/impact') ?>">Impact</a>
    <a href="<?= url('/contact') ?>">Contact</a>
    <?php if (\App\Core\Auth::check()): ?>
      <a class="btn btn-primary btn-sm" href="<?= url(role_home(\App\Core\Auth::role())) ?>">Dashboard</a>
    <?php else: ?>
      <a href="<?= url('/login') ?>">Sign in</a>
      <a class="btn btn-primary btn-sm" href="<?= url('/register') ?>">Get started</a>
    <?php endif; ?>
  </nav>
</header>
