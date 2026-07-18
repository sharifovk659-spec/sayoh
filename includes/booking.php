<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * @param array{
 *   name: string,
 *   phone: string,
 *   date: string,
 *   time: string,
 *   guests: string,
 *   section: string,
 *   comment: string
 * } $data
 */
function saveReservation(array $data): ?int
{
    $pdo = db();
    if ($pdo === null) {
        return null;
    }

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO bookings (name, phone, reservation_date, reservation_time, guests, section, message)
             VALUES (:name, :phone, :date, :time, :guests, :section, :message)'
        );
        $stmt->execute([
            ':name'    => $data['name'],
            ':phone'   => $data['phone'],
            ':date'    => $data['date'] ?: null,
            ':time'    => $data['time'] ?: null,
            ':guests'  => $data['guests'] ?: null,
            ':section' => $data['section'] ?: null,
            ':message' => $data['comment'] ?: null,
        ]);
        return (int) $pdo->lastInsertId();
    } catch (PDOException) {
        return null;
    }
}
