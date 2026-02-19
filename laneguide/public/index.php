<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

// Autoload via Composer if available, otherwise manual
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
    $dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
    $dotenv->safeLoad();
} else {
    // Fallback: load .env manually
    if (file_exists(BASE_PATH . '/.env')) {
        foreach (file(BASE_PATH . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
            [$key, $value] = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

require BASE_PATH . '/config/app.php';
require BASE_PATH . '/config/database.php';
require BASE_PATH . '/config/routes.php';

// Controllers
require BASE_PATH . '/app/Controllers/HomeController.php';
require BASE_PATH . '/app/Controllers/AuthController.php';

// Models
require BASE_PATH . '/app/Models/User.php';

// Middleware
require BASE_PATH . '/app/Middleware/AuthMiddleware.php';

// Resolve route
$method = $_SERVER['REQUEST_METHOD'];
$path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

[$controllerName, $action] = resolveRoute($method, $path);

$controller = new $controllerName();
$controller->$action();
