<?php
$portal = $layout_portal ?? 'customer';
$links = [
    'customer' => [
        ['/app', 'Dashboard'],
        ['/app/pickup', 'Request Pickup'],
        ['/app/wallet', 'Wallet'],
        ['/app/bills', 'Bills'],
        ['/app/offers', 'Offers'],
        ['/app/disputes', 'Disputes'],
        ['/app/profile', 'Profile'],
    ],
    'collector' => [
        ['/collector', 'Hub'],
        ['/collector/jobs', 'Job Queue'],
        ['/collector/earnings', 'Earnings'],
    ],
    'admin' => [
        ['/admin', 'Dashboard'],
        ['/admin/zones', 'Zones'],
        ['/admin/rates', 'Rate Cards'],
        ['/admin/users', 'Users'],
        ['/admin/promotions', 'Promotions'],
        ['/admin/billing', 'Billing'],
        ['/admin/disputes', 'Disputes'],
        ['/admin/reports', 'Reports'],
    ],
];
$items = $links[$portal] ?? $links['customer'];
$current = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
?>
<aside class="portal-sidebar">
  <a class="brand" href="<?= url('/') ?>">
    <span class="brand-mark"></span>
    <span class="brand-text">GreenLoop</span>
  </a>
  <nav>
    <?php foreach ($items as [$href, $label]): ?>
      <?php
        $full = rtrim((string)config('app.url'), '/') . $href;
        $active = str_ends_with($current, $href) || $current === $full;
      ?>
      <a class="<?= $active ? 'active' : '' ?>" href="<?= url($href) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
</aside>
