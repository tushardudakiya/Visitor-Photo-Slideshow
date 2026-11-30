<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['visitor_name'] ?? ''));
    if ($name === '' || mb_strlen($name) > 100) {
        flash('danger', 'Enter a name containing 1 to 100 characters.');
        redirect('visitor/index.php');
    }
    $code = 'VPS-' . strtoupper(bin2hex(random_bytes(2))) . '-' . strtoupper(bin2hex(random_bytes(4))) . '-' . strtoupper(bin2hex(random_bytes(2)));
    $stmt = db()->prepare('INSERT INTO vps_visitors (visitor_name, recovery_code_hash) VALUES (?, ?)');
    $stmt->execute([$name, hash('sha256', $code)]);
    rotate_session();
    $_SESSION['visitor_id'] = (int)db()->lastInsertId();
    $_SESSION['visitor_name'] = $name;
    $_SESSION['new_recovery_code'] = $code;
    redirect('visitor/recovery-code.php');
}
page_header('Welcome');
?>
<section class="hero p-4 p-md-5 rounded-4 mb-4">
  <span class="eyebrow">EVENT PHOTO WALL</span>
  <h1 class="display-5 fw-bold mt-2">Your moments belong on the big screen.</h1>
  <p class="lead mb-4">Share event photos and, with your permission, let them join the live slideshow.</p>
  <form method="post" class="row g-2 align-items-end">
    <?= csrf_field() ?>
    <div class="col-md-8"><label class="form-label" for="visitor_name">Your name</label><input class="form-control form-control-lg" id="visitor_name" name="visitor_name" maxlength="100" required></div>
    <div class="col-md-4"><button class="btn btn-light btn-lg w-100">Register and continue</button></div>
  </form>
</section>
<div class="row g-3">
  <div class="col-md-6"><div class="card h-100"><div class="card-body"><h2 class="h5">Returning visitor?</h2><p class="text-secondary">Use your recovery code to find your earlier photos.</p><a class="btn btn-outline-primary" href="<?= e(app_url('visitor/returning.php')) ?>">Enter recovery code</a></div></div></div>
  <div class="col-md-6"><div class="card h-100"><div class="card-body"><h2 class="h5">Public slideshow</h2><p class="text-secondary">Only uploaded photos with valid public-display consent are eligible.</p><a class="btn btn-outline-primary" href="<?= e(app_url('slideshow/index.php')) ?>">Open TV display</a></div></div></div>
</div>
<?php page_footer(); ?>
