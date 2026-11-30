<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit; }

$stmt = db()->prepare("SELECT p.*, c.is_granted, c.granted_at, c.revoked_at
    FROM vps_photos p
    INNER JOIN vps_consents c ON c.consent_id = p.consent_id
    WHERE p.photo_id = ? AND p.deleted_at IS NULL LIMIT 1");
$stmt->execute([$id]);
$photo = $stmt->fetch();
if (!$photo) { http_response_code(404); exit; }

$isOwner = visitor_id() && visitor_id() === (int)$photo['visitor_id'];
$isAdmin = !empty($_SESSION['admin_id']);
$revoked = db()->prepare("SELECT 1 FROM vps_consents r WHERE r.visitor_id = ? AND r.purpose = 'public_display' AND r.is_granted = 0 AND r.revoked_at IS NOT NULL AND r.revoked_at >= ? LIMIT 1");
$revoked->execute([(int)$photo['visitor_id'], $photo['granted_at'] ?? null]);
$hasLaterRevocation = (bool)$revoked->fetchColumn();
$isPublic = $photo['status'] === 'active' && (int)$photo['is_granted'] === 1 && $photo['revoked_at'] === null && !$hasLaterRevocation;

if (!$isOwner && !$isAdmin && !$isPublic) { http_response_code(403); exit; }

$filename = (string)$photo['stored_name'];
if (!preg_match('/\A[a-f0-9]{40}\.(jpg|jpeg|png|webp)\z/', $filename)) { http_response_code(404); exit; }
$path = storage_dir() . DIRECTORY_SEPARATOR . $filename;
if (!is_file($path) || !is_readable($path)) { http_response_code(404); exit; }

header('Content-Type: ' . $photo['mime_type']);
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
