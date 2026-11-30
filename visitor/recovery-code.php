<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';
require_visitor();
$code = $_SESSION['new_recovery_code'] ?? '';
unset($_SESSION['new_recovery_code']);
page_header('Save your recovery code');
?>
<div class="card shadow-sm mx-auto" style="max-width:650px"><div class="card-body p-4">
<h1 class="h3">Save your recovery code</h1>
<p>Your recovery code identifies your visitor record next time. It is shown only once. Store it somewhere safe.</p>
<?php if ($code !== ''): ?>
<div class="recovery-code mb-3" id="recoveryCode"><?= e($code) ?></div>
<button class="btn btn-primary" type="button" id="copyCode">Copy recovery code</button>
<?php else: ?>
<div class="alert alert-warning">The code is no longer available in this session. Continue to upload photos or register a new visitor if you lost it.</div>
<?php endif; ?>
<a class="btn btn-outline-secondary ms-2" href="<?= e(app_url('visitor/upload.php')) ?>">Continue to photo upload</a>
</div></div>
<?php page_footer(); ?>
