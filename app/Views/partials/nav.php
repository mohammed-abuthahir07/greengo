<?php
$current = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/';
$base = rtrim((string)config('app.url'), '/');
if ($base !== '' && ($current === $base || str_starts_with($current, $base . '/'))) {
    $current = substr($current, strlen($base)) ?: '/';
}
$current = '/' . trim($current, '/');
if ($current !== '/') {
    $current = rtrim($current, '/') ?: '/';
}
$navActive = static function (string $path) use ($current): string {
    $path = '/' . trim($path, '/');
    if ($path === '/') {
        return $current === '/' ? 'is-active' : '';
    }
    return ($current === $path || str_starts_with($current, $path . '/')) ? 'is-active' : '';
};
?>
<header class="site-header">
  <a class="brand" href="<?= url('/') ?>">
    <span class="brand-mark" aria-hidden="true"></span>
    <span class="brand-text">GreenLoop</span>
  </a>
  <button class="nav-toggle" type="button" data-nav-toggle aria-label="Menu" aria-controls="site-nav" aria-expanded="false">☰</button>
  <nav class="site-nav" data-nav id="site-nav">
    <a class="<?= $navActive('/') ?>" href="<?= url('/') ?>">Home</a>
    <a class="<?= $navActive('/how-it-works') ?>" href="<?= url('/how-it-works') ?>">How it works</a>
    <a class="<?= $navActive('/pricing') ?>" href="<?= url('/pricing') ?>">Rates</a>
    <a class="<?= $navActive('/offers') ?>" href="<?= url('/offers') ?>">Offers</a>
    <?php if (\App\Core\Auth::check()): ?>
      <a class="<?= $navActive('/partners') ?>" href="<?= url('/partners') ?>">Collectors</a>
    <?php endif; ?>
    <a class="<?= $navActive('/contact') ?>" href="<?= url('/contact') ?>">Contact</a>
    <?php if (\App\Core\Auth::check()): ?>
      <a class="nav-cta" href="<?= url(role_home(\App\Core\Auth::role())) ?>">Dashboard</a>
    <?php else: ?>
      <a class="nav-login <?= $navActive('/login') ?>" href="<?= url('/login') ?>">Sign in</a>
      <a class="nav-cta" href="<?= url('/register') ?>">Get started</a>
    <?php endif; ?>
  </nav>
</header>
