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
<body class="theme-western">
  <div class="bg-grain" aria-hidden="true"></div>
  <?php \App\Core\View::partial('partials/nav'); ?>

  <?php if ($msg = flash('success')): ?>
    <div class="toast toast-success" data-toast role="status"><?= e($msg) ?><button type="button" class="toast-close" data-toast-close aria-label="Dismiss">×</button></div>
  <?php endif; ?>
  <?php if ($msg = flash('error')): ?>
    <div class="toast toast-error" data-toast role="alert"><?= e($msg) ?><button type="button" class="toast-close" data-toast-close aria-label="Dismiss">×</button></div>
  <?php endif; ?>

  <main id="main-content">
    <?= $content ?>
  </main>

  <?php \App\Core\View::partial('partials/footer'); ?>
  <script defer src="<?= asset('js/app.js') ?>?v=8"></script>
</body>
</html>
