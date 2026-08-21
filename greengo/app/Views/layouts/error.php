<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Error') ?></title>
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="theme-western">
  <main class="error-page">
    <h1><?= e((string)($code ?? 500)) ?></h1>
    <p><?= e($message ?? 'Something went wrong.') ?></p>
    <a class="btn btn-primary" href="<?= url('/') ?>">Back home</a>
  </main>
</body>
</html>
