<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

require_once __DIR__ . '/Autoload.php';

require_once __DIR__ . '/config.php';

use Core\Application;

// Create and run the application
$app = Application::getInstance();
$app->run();

// require_once __DIR__ . '/routes.php';