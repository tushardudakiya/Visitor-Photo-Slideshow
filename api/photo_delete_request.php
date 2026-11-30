<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$visitorId = require_visitor();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }
verify_csrf();
$photoId = filter_input(INPUT_POST, 'photo_id', FILTER_VALIDATE_INT);
if (!$photoId) { flash('danger', 'Invalid photo.'); redirect('visitor/history.php'); }
$stmt = db()->prepare("UPDATE vps_photos SET status = 'deletion_requested' WHERE photo_id = ? AND visitor_id = ? AND deleted_at IS NULL");
$stmt->execute([$photoId, $visitorId]);
flash($stmt->rowCount() ? 'success' : 'warning', $stmt->rowCount() ? 'Your removal request was recorded.' : 'The photo was not found or no longer needs a request.');
redirect('visitor/history.php');
