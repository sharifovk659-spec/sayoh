<?php
declare(strict_types=1);

require __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/site_data.php';

$pdo = db();
if ($pdo === null) {
    fwrite(STDERR, "MySQL дастрас нест.\n");
    exit(1);
}

$catImages = require __DIR__ . '/../data/category_images.php';
$stmt = $pdo->prepare('UPDATE categories SET image = :img WHERE slug = :slug');

foreach ($catImages as $slug => $info) {
    $path = categoryImagePath($slug);
    $stmt->execute([':img' => $path, ':slug' => $slug]);
    echo "✓ {$slug} -> {$path}\n";
}

echo "\nТамом шуд.\n";
