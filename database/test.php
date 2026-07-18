<?php
declare(strict_types=1);

require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/order.php';
require __DIR__ . '/../includes/booking.php';
require __DIR__ . '/../includes/contact.php';

echo 'DB: ' . (dbOk() ? 'OK' : 'FAIL') . PHP_EOL;

$orderId = saveOrder(
    ['name' => 'Test', 'phone' => '+992900000000', 'address' => 'Dushanbe', 'comment' => '', 'payment' => 'cash'],
    [['id' => 1, 'name' => 'Palov', 'price' => 75, 'qty' => 1]],
    15
);
echo 'Order #' . ($orderId ?? 'FAIL') . PHP_EOL;

$bookingId = saveReservation([
    'name' => 'Test', 'phone' => '+992900000000', 'date' => '2026-06-25',
    'time' => '18:00', 'guests' => '2', 'section' => 'Зал', 'comment' => '',
]);
echo 'Booking #' . ($bookingId ?? 'FAIL') . PHP_EOL;

$msgId = saveContactMessage('Test', '+992900000000', 'Hello');
echo 'Contact #' . ($msgId ?? 'FAIL') . PHP_EOL;
