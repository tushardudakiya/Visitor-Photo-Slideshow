<?php
declare(strict_types=1);
function page_header(string $title): void
{
    $flash = get_flash();
    ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · <?= e(env_value('APP_NAME', 'Visitor Photo Slideshow')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(app_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= e(app_url('visitor/index.php')) ?>">Visitor Photo Slideshow</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="<?= e(app_url('visitor/upload.php')) ?>">Upload</a>
        <a class="nav-link" href="<?= e(app_url('visitor/history.php')) ?>">My photos</a>
        <a class="nav-link" href="<?= e(app_url('visitor/privacy.php')) ?>">Privacy</a>
        <a class="nav-link" href="<?= e(app_url('slideshow/index.php')) ?>">TV slideshow</a>
        <a class="nav-link" href="<?= e(app_url('admin/login.php')) ?>">Admin</a>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if ($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
<?php
}

function page_footer(): void
{
    ?>
</main>
<footer class="py-4 text-center text-secondary small">Visitor Photo Slideshow · Built with Core PHP and MySQL</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(app_url('assets/js/main.js')) ?>"></script>
</body>
</html>
<?php
}
