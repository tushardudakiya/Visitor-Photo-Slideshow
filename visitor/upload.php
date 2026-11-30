<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';
require_once BASE_PATH . '/includes/uploads.php';
$visitorId = require_visitor();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (empty($_POST['public_consent'])) {
        flash('warning', 'You must explicitly agree to public display before uploading.');
        redirect('visitor/upload.php');
    }
    $files = $_FILES['photos'] ?? null;
    if (!$files || !isset($files['name']) || !is_array($files['name'])) {
        flash('danger', 'Select at least one photo.');
        redirect('visitor/upload.php');
    }
    $count = count($files['name']);
    $maxFiles = max(1, (int)env_value('MAX_PHOTOS_PER_UPLOAD', '10'));
    if ($count < 1 || $count > $maxFiles) {
        flash('danger', "Select between 1 and {$maxFiles} photos per upload.");
        redirect('visitor/upload.php');
    }

    $savedPaths = [];
    $success = 0;
    $errors = [];
    try {
        $pdo = db();
        $pdo->beginTransaction();
        $consent = $pdo->prepare("INSERT INTO vps_consents (visitor_id, purpose, is_granted, policy_version, granted_at) VALUES (?, 'public_display', 1, '1.0', NOW())");
        $consent->execute([$visitorId]);
        $consentId = (int)$pdo->lastInsertId();
        $insert = $pdo->prepare("INSERT INTO vps_photos (visitor_id, consent_id, original_name, stored_name, file_path, mime_type, file_size, file_hash, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')");

        foreach ($files['name'] as $i => $name) {
            $one = [
                'name' => $files['name'][$i] ?? '',
                'type' => $files['type'][$i] ?? '',
                'tmp_name' => $files['tmp_name'][$i] ?? '',
                'error' => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $files['size'][$i] ?? 0,
            ];
            try {
                $stored = validate_and_store_upload($one);
                $savedPaths[] = $stored['absolute_path'];
                $insert->execute([$visitorId, $consentId, $stored['original_name'], $stored['stored_name'], $stored['file_path'], $stored['mime_type'], $stored['file_size'], $stored['file_hash']]);
                $success++;
            } catch (Throwable $e) {
                $errors[] = basename((string)$name) . ': ' . $e->getMessage();
            }
        }
        if ($success === 0) {
            $pdo->rollBack();
            foreach ($savedPaths as $path) if (is_file($path)) @unlink($path);
            flash('danger', $errors[0] ?? 'No valid photos were uploaded.');
            redirect('visitor/upload.php');
        }
        $pdo->commit();
        $_SESSION['upload_result'] = ['success' => $success, 'errors' => $errors];
        redirect('visitor/success.php');
    } catch (Throwable $e) {
        if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
        foreach ($savedPaths as $path) if (is_file($path)) @unlink($path);
        error_log('Upload failure: ' . $e->getMessage());
        flash('danger', 'The upload could not be completed. Please try again.');
        redirect('visitor/upload.php');
    }
}

page_header('Upload photos');
$maxSize = (int)env_value('MAX_PHOTO_SIZE_MB', '5');
$maxFiles = (int)env_value('MAX_PHOTOS_PER_UPLOAD', '10');
?>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3">Share your photos, <?= e($_SESSION['visitor_name'] ?? 'visitor') ?></h1>
<p class="text-secondary">Allowed: JPG, PNG and WebP. Maximum <?= $maxSize ?> MB per photo and <?= $maxFiles ?> photos per request.</p>
<form method="post" enctype="multipart/form-data" id="uploadForm">
<?= csrf_field() ?>
<label class="form-label" for="photos">Choose photos</label>
<input class="form-control mb-3" type="file" id="photos" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required>
<div class="form-text mb-3" id="fileSummary">No photos selected.</div>
<div class="form-check mb-3">
<input class="form-check-input" type="checkbox" id="public_consent" name="public_consent" value="1" required>
<label class="form-check-label" for="public_consent">I voluntarily allow these photos to be displayed on the public event slideshow. I understand I can request removal or withdraw consent.</label>
</div>
<p class="small text-secondary">Photos are stored securely. Only valid images with active consent are eligible for public display.</p>
<button class="btn btn-primary" type="submit">Upload photos</button>
</form>
</div></div></div></div>
<?php page_footer(); ?>
