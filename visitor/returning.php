<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!rate_limit('visitor_recovery', 8, 900)) {
        flash('danger', 'Too many attempts. Please wait and try again.');
        redirect('visitor/returning.php');
    }
    $code = strtoupper(trim((string)($_POST['recovery_code'] ?? '')));
    $stmt = db()->prepare('SELECT visitor_id, visitor_name FROM vps_visitors WHERE recovery_code_hash = ? LIMIT 1');
    $stmt->execute([hash('sha256', $code)]);
    $visitor = $stmt->fetch();
    if (!$visitor) {
        flash('danger', 'The recovery code was not recognized.');
        redirect('visitor/returning.php');
    }
    rotate_session();
    $_SESSION['visitor_id'] = (int)$visitor['visitor_id'];
    $_SESSION['visitor_name'] = $visitor['visitor_name'];
    redirect('visitor/history.php');
}
page_header('Returning visitor');
?>
<div class="card mx-auto shadow-sm" style="max-width:560px"><div class="card-body p-4">
<h1 class="h3">Welcome back</h1><p class="text-secondary">Enter the recovery code you received during registration.</p>
<form method="post"><?= csrf_field() ?>
<label class="form-label" for="recovery_code">Recovery code</label>
<input class="form-control mb-3" id="recovery_code" name="recovery_code" maxlength="40" required autocomplete="off">
<button class="btn btn-primary">Find my photos</button>
</form></div></div>
<?php page_footer(); ?>
