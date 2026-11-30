<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!rate_limit('admin_login', 8, 900)) {
        flash('danger', 'Too many login attempts. Wait and try again.');
        redirect('admin/login.php');
    }
    $stmt = db()->prepare('SELECT admin_id, username, password_hash FROM vps_admins WHERE username = ? LIMIT 1');
    $stmt->execute([trim((string)($_POST['username'] ?? ''))]);
    $admin = $stmt->fetch();
    if ($admin && password_verify((string)($_POST['password'] ?? ''), $admin['password_hash'])) {
        rotate_session();
        $_SESSION['admin_id'] = (int)$admin['admin_id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect('admin/dashboard.php');
    }
    flash('danger', 'Invalid username or password.');
    redirect('admin/login.php');
}
page_header('Administrator login');
?>
<div class="card mx-auto" style="max-width:480px"><div class="card-body p-4"><h1 class="h3">Administrator login</h1>
<form method="post"><?= csrf_field() ?><label class="form-label">Username</label><input class="form-control mb-3" name="username" autocomplete="username" required>
<label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" autocomplete="current-password" required>
<button class="btn btn-primary">Sign in</button></form></div></div>
<?php page_footer(); ?>
