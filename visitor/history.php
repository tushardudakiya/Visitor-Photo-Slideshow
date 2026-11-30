<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';
$visitorId = require_visitor();
$stmt = db()->prepare("SELECT photo_id, original_name, mime_type, file_size, status, uploaded_at FROM vps_photos WHERE visitor_id = ? AND deleted_at IS NULL ORDER BY uploaded_at DESC");
$stmt->execute([$visitorId]);
$photos = $stmt->fetchAll();
page_header('My photo history');
?>
<h1 class="h3">Your photo history</h1>
<p class="text-secondary">Signed in as <?= e($_SESSION['visitor_name'] ?? '') ?>.</p>
<div class="row g-3">
<?php foreach ($photos as $photo): ?>
<div class="col-6 col-md-4 col-lg-3"><div class="card h-100">
<img class="photo-thumb" src="<?= e(app_url('api/image.php?id=' . (int)$photo['photo_id'] . '&private=1')) ?>" alt="Your uploaded photo">
<div class="card-body"><div class="small fw-semibold text-truncate"><?= e($photo['original_name']) ?></div><div class="small text-secondary"><?= e($photo['status']) ?> · <?= e(date('d M Y', strtotime($photo['uploaded_at']))) ?></div>
<form method="post" action="<?= e(app_url('api/photo_delete_request.php')) ?>" class="mt-2"><?= csrf_field() ?><input type="hidden" name="photo_id" value="<?= (int)$photo['photo_id'] ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Request removal of this photo?">Request removal</button></form>
</div></div></div>
<?php endforeach; ?>
</div>
<?php if (!$photos): ?><div class="alert alert-info">You have not uploaded any photos yet.</div><?php endif; ?>
<a class="btn btn-primary mt-3" href="<?= e(app_url('visitor/upload.php')) ?>">Upload more photos</a>
<?php page_footer(); ?>
