<?php
declare(strict_types=1);

define('ADMIN_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ADMIN_PATH . '/assets/uploads');
define('UPLOAD_URL', '/assets/uploads');

require_once ADMIN_PATH . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';
