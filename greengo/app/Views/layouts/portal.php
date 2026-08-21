<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'GreenLoop') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="theme-western portal-body">
  <div class="bg-grain" aria-hidden="true"></div>
  <div class="portal-shell">
    <?php \App\Core\View::partial('partials/portal_sidebar', ['layout_portal' => $layout_portal ?? 'customer', 'user' => $user ?? null]); ?>
    <div class="portal-main">
      <header class="portal-top">
        <div>
          <p class="eyebrow"><?= e(strtoupper($layout_portal ?? 'portal')) ?></p>
          <h1><?= e($title ?? 'Dashboard') ?></h1>
        </div>
        <div class="portal-top-actions">
          <span class="user-chip"><?= e($user['full_name'] ?? '') ?></span>
          <a class="btn btn-ghost" href="<?= url('/logout') ?>">Logout</a>
        </div>
      </header>

      <?php if ($msg = flash('success')): ?>
        <div class="toast toast-success" data-toast><?= e($msg) ?></div>
      <?php endif; ?>
      <?php if ($msg = flash('error')): ?>
        <div class="toast toast-error" data-toast><?= e($msg) ?></div>
      <?php endif; ?>

      <div class="portal-content reveal-group">
        <?= $content ?>
      </div>
    </div>
  </div>
  <canvas id="confetti-canvas" class="confetti-canvas" aria-hidden="true"></canvas>
  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
