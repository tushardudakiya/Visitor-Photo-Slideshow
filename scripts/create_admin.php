<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only\n");
}
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$username = trim((string)($argv[1] ?? ''));
if ($username === '' || strlen($username) > 100) {
    fwrite(STDERR, "Usage: php scripts/create_admin.php <username>\n");
    exit(1);
}
fwrite(STDOUT, "Enter a password (at least 12 characters): ");
$password = trim((string)fgets(STDIN));
fwrite(STDOUT, "Confirm password: ");
$confirmation = trim((string)fgets(STDIN));
if (strlen($password) < 12 || !hash_equals($password, $confirmation)) {
    fwrite(STDERR, "Password is too short or the confirmation does not match.\n");
    exit(1);
}
$stmt = db()->prepare('INSERT INTO vps_admins (username, password_hash) VALUES (?, ?)');
$stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
fwrite(STDOUT, "Administrator account created.\n");
