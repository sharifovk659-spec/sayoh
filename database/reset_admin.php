<?php
declare(strict_types=1);
/**
 * Барқарор кардани пароли админ
 * Иҷро: php database/reset_admin.php
 */

require_once __DIR__ . '/../includes/config.php';

$username = 'admin';
$password = 'admin123';

$pdo = db();
if ($pdo === null) {
    fwrite(STDERR, "ХАТО: Ба база пайваст нашуд. MySQL-ро санҷед.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare(
    'INSERT INTO admins (username, password_hash) VALUES (:u, :p)
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)'
);
$stmt->execute([':u' => $username, ':p' => $hash]);

$check = $pdo->prepare('SELECT password_hash FROM admins WHERE username = :u');
$check->execute([':u' => $username]);
$row = $check->fetch();

if (!$row || !password_verify($password, $row['password_hash'])) {
    fwrite(STDERR, "ХАТО: Парол сабт нашуд.\n");
    exit(1);
}

echo "✓ Админ барқарор шуд\n";
echo "  Логин: {$username}\n";
echo "  Парол: {$password}\n";
echo "  URL: /admin/login.php\n";
