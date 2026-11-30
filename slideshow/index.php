<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Visitor Photo Slideshow</title>
<link href="<?= e(app_url('assets/css/slideshow.css')) ?>" rel="stylesheet">
</head>
<body class="tv-body">
<div id="stage" class="stage">
  <div class="tv-top"><span>EVENT MEMORIES</span><button id="fullscreenBtn" type="button">Full screen</button></div>
  <img id="slideImage" alt="Event visitor photo">
  <div id="emptyState" class="empty-state">Waiting for shared photos…</div>
  <div class="tv-bottom"><span>Visitor Photo Slideshow</span><span id="counter"></span></div>
</div>
<script>window.VPS_SLIDESHOW_API = <?= json_encode(app_url('api/slideshow_photos.php'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;window.VPS_REFRESH_MS = <?= max(5, (int)setting('slideshow_refresh_seconds', '10')) * 1000 ?>;</script>
<script src="<?= e(app_url('assets/js/slideshow.js')) ?>"></script>
</body></html>
