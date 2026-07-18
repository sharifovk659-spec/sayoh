<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * @param array{name: string, phone: string, address: string, comment: string, payment: string} $customer
 * @param array<int, array{id: int|string, name: string, price: float|int, qty: int}> $items
 */
function saveOrder(array $customer, array $items, float $deliveryFee): ?int
{
    $pdo = db();
    if ($pdo === null || $items === []) {
        return null;
    }

    $subtotal = 0.0;
    foreach ($items as $item) {
        $subtotal += (float) $item['price'] * (int) $item['qty'];
    }
    $total = $subtotal + $deliveryFee;

    $payment = $customer['payment'] === 'card' ? 'card' : 'cash';

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'INSERT INTO orders (name, phone, address, comment, payment_method, subtotal, delivery_fee, total)
             VALUES (:name, :phone, :address, :comment, :payment, :subtotal, :delivery, :total)'
        );
        $stmt->execute([
            ':name'     => $customer['name'],
            ':phone'    => $customer['phone'],
            ':address'  => $customer['address'],
            ':comment'  => $customer['comment'] ?: null,
            ':payment'  => $payment,
            ':subtotal' => $subtotal,
            ':delivery' => $deliveryFee,
            ':total'    => $total,
        ]);

        $orderId = (int) $pdo->lastInsertId();

        $itemStmt = $pdo->prepare(
            'INSERT INTO order_items (order_id, item_id, name, price, qty)
             VALUES (:order_id, :item_id, :name, :price, :qty)'
        );

        foreach ($items as $item) {
            $itemStmt->execute([
                ':order_id' => $orderId,
                ':item_id'  => is_numeric($item['id']) ? (int) $item['id'] : null,
                ':name'     => $item['name'],
                ':price'    => $item['price'],
                ':qty'      => $item['qty'],
            ]);
        }

        $pdo->commit();
        return $orderId;
    } catch (PDOException) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return null;
    }
}
