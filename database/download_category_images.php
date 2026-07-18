<?php
declare(strict_types=1);

$dir = __DIR__ . '/../assets/images/categories';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$images = require __DIR__ . '/../data/category_images.php';

foreach ($images as $slug => $info) {
    $path = $dir . '/' . $info['file'];
    if (is_file($path) && filesize($path) > 1000) {
        echo "skip {$info['file']}\n";
        continue;
    }
    $data = @file_get_contents($info['url']);
    if ($data === false || strlen($data) < 1000) {
        echo "FAIL {$slug}\n";
        continue;
    }
    file_put_contents($path, $data);
    echo "OK {$info['file']} (" . strlen($data) . " bytes)\n";
}
