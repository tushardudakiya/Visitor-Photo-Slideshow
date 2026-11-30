<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';
require_visitor();
$result = $_SESSION['upload_result'] ?? null;
unset($_SESSION['upload_result']);
page_header('Upload result');
?>
<div class="card mx-auto" style="max-width:700px"><div class="card-body p-4">
<h1 class="h3">Upload completed</h1>
<?php if (!$result): ?><p>No recent upload result was found.</p><?php else: ?>
<div class="alert alert-success"><?= (int)$result['success'] ?> photo(s) uploaded successfully and are eligible for the slideshow.</div>
<?php if (!empty($result['errors'])): ?><div class="alert alert-warning"><strong>Some files were not uploaded:</strong><ul class="mb-0"><?php foreach ($result['errors'] as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php endif; ?>
<a class="btn btn-primary" href="<?= e(app_url('visitor/history.php')) ?>">View my photos</a>
<a class="btn btn-outline-secondary" href="<?= e(app_url('slideshow/index.php')) ?>">Open slideshow</a>
</div></div>
<?php page_footer(); ?>
