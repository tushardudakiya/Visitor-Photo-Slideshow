<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
try {
    $sql = "SELECT p.photo_id FROM vps_photos p
            INNER JOIN vps_consents c ON c.consent_id = p.consent_id AND c.visitor_id = p.visitor_id
            WHERE p.status = 'active' AND p.deleted_at IS NULL
              AND c.purpose = 'public_display' AND c.is_granted = 1 AND c.revoked_at IS NULL
              AND NOT EXISTS (
                SELECT 1 FROM vps_consents r
                WHERE r.visitor_id = p.visitor_id AND r.purpose = 'public_display'
                  AND r.is_granted = 0 AND r.revoked_at IS NOT NULL
                  AND r.revoked_at >= c.granted_at
              )
            ORDER BY p.uploaded_at ASC";
    $rows = db()->query($sql)->fetchAll();
    $photos = array_map(fn($row) => ['id' => (int)$row['photo_id'], 'url' => app_url('api/image.php?id=' . (int)$row['photo_id'])], $rows);
    echo json_encode(['photos' => $photos, 'duration' => max(2, (int)setting('slideshow_duration_seconds', '8')), 'server_time' => time()], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    error_log('Slideshow API failure: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode(['error' => 'Slideshow data is temporarily unavailable.']);
}
