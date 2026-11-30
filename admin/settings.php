<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $duration = filter_input(INPUT_POST, 'duration', FILTER_VALIDATE_INT);
    $refresh = filter_input(INPUT_POST, 'refresh', FILTER_VALIDATE_INT);
    if (!$duration || $duration < 2 || $duration > 60 || !$refresh || $refresh < 5 || $refresh > 120) {
        flash('danger', 'Duration must be 2–60 seconds and refresh interval 5–120 seconds.');
        redirect('admin/settings.php');
    }
    $stmt = db()->prepare('INSERT INTO vps_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    $stmt->execute(['slideshow_duration_seconds', (string)$duration]);
    $stmt->execute(['slideshow_refresh_seconds', (string)$refresh]);
    flash('success', 'Slideshow settings saved.');
    redirect('admin/settings.php');
}

page_header('Slideshow settings');
?>
<div class="card mx-auto" style="max-width:620px"><div class="card-body p-4">
<h1 class="h3">Slideshow settings</h1>
<form method="post">
<?= csrf_field() ?>
<label class="form-label" for="duration">Photo duration (seconds)</label>
<input class="form-control mb-3" id="duration" name="duration" type="number" min="2" max="60" value="<?= (int)setting('slideshow_duration_seconds', '8') ?>" required>
<label class="form-label" for="refresh">New-photo refresh interval (seconds)</label>
<input class="form-control mb-3" id="refresh" name="refresh" type="number" min="5" max="120" value="<?= (int)setting('slideshow_refresh_seconds', '10') ?>" required>
<button class="btn btn-primary">Save settings</button>
<a class="btn btn-outline-secondary" href="<?= e(app_url('admin/dashboard.php')) ?>">Back</a>
</form></div></div>
<?php page_footer(); ?>
