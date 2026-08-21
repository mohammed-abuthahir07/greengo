<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?= e($title ?? 'GreenLoop') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>?v=26">
</head>
<body class="theme-western portal-body">
  <div class="bg-grain" aria-hidden="true"></div>
  <div class="sidebar-overlay" data-sidebar-overlay aria-hidden="true"></div>
  <div class="portal-shell">
    <?php \App\Core\View::partial('partials/portal_sidebar', ['layout_portal' => $layout_portal ?? 'customer', 'user' => $user ?? null]); ?>
    <div class="portal-main">
      <header class="portal-top">
        <div class="portal-top-left">
          <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Open menu" aria-controls="portal-sidebar" aria-expanded="false">☰</button>
          <div class="portal-title">
            <p class="eyebrow"><?= e(ucfirst($layout_portal ?? 'portal')) ?></p>
            <h1><?= e($title ?? 'Dashboard') ?></h1>
          </div>
        </div>
        <div class="portal-top-actions">
          <span class="user-chip">
            <span class="user-avatar" aria-hidden="true"><?= e(strtoupper(substr((string)($user['full_name'] ?? 'U'), 0, 1))) ?></span>
            <span class="user-name"><?= e($user['full_name'] ?? '') ?></span>
          </span>
          <a class="btn btn-ghost btn-sm portal-logout" href="<?= url('/logout') ?>">Log out</a>
        </div>
      </header>

      <?php if ($msg = flash('success')): ?>
        <div class="toast toast-success" data-toast role="status"><?= e($msg) ?><button type="button" class="toast-close" data-toast-close aria-label="Dismiss">×</button></div>
      <?php endif; ?>
      <?php if ($msg = flash('error')): ?>
        <div class="toast toast-error" data-toast role="alert"><?= e($msg) ?><button type="button" class="toast-close" data-toast-close aria-label="Dismiss">×</button></div>
      <?php endif; ?>

      <div class="portal-content reveal-group" id="main-content">
        <?= $content ?>
      </div>
    </div>
  </div>
  <script defer src="<?= asset('js/app.js') ?>?v=8"></script>
</body>
</html>
