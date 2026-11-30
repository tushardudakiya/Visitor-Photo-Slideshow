<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';
$visitorId = require_visitor();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO vps_consents (visitor_id, purpose, is_granted, policy_version, granted_at, revoked_at) VALUES (?, 'public_display', 0, '1.0', NULL, NOW())");
        $stmt->execute([$visitorId]);
        $update = $pdo->prepare("UPDATE vps_photos SET status = 'hidden' WHERE visitor_id = ? AND deleted_at IS NULL AND status = 'active'");
        $update->execute([$visitorId]);
        $pdo->commit();
        flash('success', 'Public-display consent has been withdrawn. Your photos are no longer shown in the slideshow. You may contact the event administrator for deletion.');
    } catch (Throwable $e) {
        $pdo->rollBack();
        error_log('Consent withdrawal failure: ' . $e->getMessage());
        flash('danger', 'Your request could not be processed.');
    }
    redirect('visitor/privacy.php');
}
page_header('Privacy and consent');
?>
<div class="card"><div class="card-body p-4">
<h1 class="h3">Privacy and public display</h1>
<p>Photos are collected so visitors can share event memories on a public Smart TV or computer slideshow. Public display requires explicit permission. Uploaded images are stored separately from the database, and the database stores their metadata.</p>
<h2 class="h5 mt-4">Withdraw public-display consent</h2>
<p>Withdrawing consent stops your currently active photos from appearing in future slideshow responses. This does not automatically erase stored files; deletion requests are handled separately.</p>
<form method="post" onsubmit="return confirm('Withdraw public-display consent for all your active photos?');"><?= csrf_field() ?><button class="btn btn-outline-danger">Withdraw public-display consent</button></form>
</div></div>
<?php page_footer(); ?>
