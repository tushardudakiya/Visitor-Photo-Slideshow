<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $photoId = filter_input(INPUT_POST, 'photo_id', FILTER_VALIDATE_INT);
    $action = (string)($_POST['action'] ?? '');
    if ($photoId && in_array($action, ['hide','restore','delete'], true)) {
        if ($action === 'hide') {
            $stmt = db()->prepare("UPDATE vps_photos SET status='hidden' WHERE photo_id=?");
            $stmt->execute([$photoId]);
        } elseif ($action === 'restore') {
            $stmt = db()->prepare("UPDATE vps_photos AS p SET status='active' WHERE p.photo_id=? AND p.deleted_at IS NULL AND EXISTS (SELECT 1 FROM vps_consents c WHERE c.consent_id=p.consent_id AND c.is_granted=1 AND c.revoked_at IS NULL) AND NOT EXISTS (SELECT 1 FROM vps_consents r WHERE r.visitor_id=p.visitor_id AND r.purpose='public_display' AND r.is_granted=0 AND r.revoked_at IS NOT NULL AND r.revoked_at >= (SELECT c2.granted_at FROM vps_consents c2 WHERE c2.consent_id=p.consent_id))");
            $stmt->execute([$photoId]);
        } else {
            $stmt = db()->prepare("SELECT stored_name FROM vps_photos WHERE photo_id=?");
            $stmt->execute([$photoId]);
            $stored = $stmt->fetchColumn();
            if ($stored) {
                $update = db()->prepare("UPDATE vps_photos SET status='deleted', deleted_at=NOW() WHERE photo_id=?");
                $update->execute([$photoId]);
                require_once BASE_PATH . '/includes/uploads.php';
                delete_stored_photo((string)$stored);
            }
        }
        flash('success', 'Photo status updated.');
    }
    redirect('admin/dashboard.php');
}
$counts = db()->query("SELECT COUNT(*) total, SUM(status='active' AND deleted_at IS NULL) active, SUM(status='deletion_requested') requests FROM vps_photos")->fetch();
$photos = db()->query("SELECT p.photo_id,p.original_name,p.status,p.uploaded_at,v.visitor_name FROM vps_photos p JOIN vps_visitors v ON v.visitor_id=p.visitor_id WHERE p.deleted_at IS NULL ORDER BY p.uploaded_at DESC LIMIT 100")->fetchAll();
page_header('Admin dashboard');
?>
<div class="d-flex justify-content-between align-items-center mb-3"><div><h1 class="h3 mb-0">Admin dashboard</h1><div class="text-secondary small">Signed in as <?= e($_SESSION['admin_username'] ?? '') ?></div></div><div class="d-flex gap-2"><a class="btn btn-outline-primary" href="<?= e(app_url('admin/visitors.php')) ?>">Visitors</a><a class="btn btn-outline-primary" href="<?= e(app_url('admin/settings.php')) ?>">Settings</a><a class="btn btn-outline-secondary" href="<?= e(app_url('admin/logout.php')) ?>">Log out</a></div></div>
<div class="row g-3 mb-4">
<?php foreach (['Total photos'=>$counts['total']??0,'Active photos'=>$counts['active']??0,'Removal requests'=>$counts['requests']??0] as $label=>$number): ?><div class="col-md-4"><div class="card"><div class="card-body"><div class="text-secondary"><?= e($label) ?></div><div class="display-6 fw-bold"><?= (int)$number ?></div></div></div></div><?php endforeach; ?>
</div>
<div class="card"><div class="card-body"><h2 class="h5">Recent photos</h2><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Photo</th><th>Visitor</th><th>Status</th><th>Uploaded</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($photos as $photo): ?><tr><td><?= e($photo['original_name']) ?></td><td><?= e($photo['visitor_name']) ?></td><td><?= e($photo['status']) ?></td><td><?= e($photo['uploaded_at']) ?></td><td><form method="post" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="photo_id" value="<?= (int)$photo['photo_id'] ?>">
<?php if ($photo['status']==='active'): ?><button class="btn btn-sm btn-outline-warning" name="action" value="hide">Hide</button><?php else: ?><button class="btn btn-sm btn-outline-success" name="action" value="restore">Restore</button><?php endif; ?>
<button class="btn btn-sm btn-outline-danger" name="action" value="delete" data-confirm="Permanently delete this photo file?">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<?php page_footer(); ?>
