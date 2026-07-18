<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function saveContactMessage(string $name, string $phone, string $message): ?int
{
    $pdo = db();
    if ($pdo === null) {
        return null;
    }

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO contact_messages (name, phone, message) VALUES (:name, :phone, :message)'
        );
        $stmt->execute([
            ':name'    => $name,
            ':phone'   => $phone,
            ':message' => $message ?: null,
        ]);
        return (int) $pdo->lastInsertId();
    } catch (PDOException) {
        return null;
    }
}
