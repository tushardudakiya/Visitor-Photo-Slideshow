<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/layout.php';
require_admin();
$visitors = db()->query("SELECT v.visitor_id, v.visitor_name, v.created_at, COUNT(p.photo_id) AS photo_count FROM vps_visitors v LEFT JOIN vps_photos p ON p.visitor_id=v.visitor_id AND p.deleted_at IS NULL GROUP BY v.visitor_id ORDER BY v.created_at DESC LIMIT 200")->fetchAll();
page_header('Visitors');
?>
<div class="card"><div class="card-body"><h1 class="h3">Visitors</h1><div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Name</th><th>Photos</th><th>Registered</th></tr></thead><tbody>
<?php foreach ($visitors as $visitor): ?><tr><td><?= (int)$visitor['visitor_id'] ?></td><td><?= e($visitor['visitor_name']) ?></td><td><?= (int)$visitor['photo_count'] ?></td><td><?= e($visitor['created_at']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<?php page_footer(); ?>
