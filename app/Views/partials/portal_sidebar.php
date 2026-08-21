<?php
$portal = $layout_portal ?? 'customer';
$links = [
    'customer' => [
        ['/app', 'Dashboard'],
        ['/app/pickup', 'Request pickup'],
        ['/app/wallet', 'Wallet'],
        ['/app/bills', 'Bills'],
        ['/app/offers', 'Offers'],
        ['/app/disputes', 'Disputes'],
        ['/app/profile', 'Profile'],
    ],
    'collector' => [
        ['/collector', 'Hub'],
        ['/collector/jobs', 'Job queue'],
        ['/collector/earnings', 'Earnings'],
    ],
    'admin' => [
        ['/admin', 'Dashboard'],
        ['/admin/zones', 'Zones'],
        ['/admin/rates', 'Rate cards'],
        ['/admin/users', 'Users'],
        ['/admin/promotions', 'Promotions'],
        ['/admin/billing', 'Billing'],
        ['/admin/disputes', 'Disputes'],
        ['/admin/reports', 'Reports'],
    ],
];
$items = $links[$portal] ?? $links['customer'];
$current = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$portalLabel = match ($portal) {
    'customer' => 'Household portal',
    'collector' => 'Collector hub',
    'admin' => 'Operations console',
    default => 'Portal',
};
?>
<aside class="portal-sidebar" id="portal-sidebar" data-sidebar>
  <button class="sidebar-close" type="button" data-sidebar-close aria-label="Close menu">×</button>
  <a class="brand" href="<?= url('/') ?>">
    <span class="brand-mark" aria-hidden="true"></span>
    <span class="brand-text">GreenLoop</span>
  </a>
  <p class="eyebrow sidebar-kicker"><?= e($portalLabel) ?></p>
  <nav aria-label="Portal">
    <?php foreach ($items as [$href, $label]): ?>
      <?php
        $full = rtrim((string)config('app.url'), '/') . $href;
        $active = str_ends_with($current, $href) || $current === $full;
      ?>
      <a class="<?= $active ? 'active' : '' ?>" href="<?= url($href) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="sidebar-footer">
    <?php if (!empty($user['full_name'])): ?>
      <p class="hint"><?= e($user['full_name']) ?></p>
    <?php endif; ?>
    <a class="btn btn-ghost btn-sm" href="<?= url('/logout') ?>">Log out</a>
  </div>
</aside>
