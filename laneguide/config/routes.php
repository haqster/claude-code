<?php

// Returns [controller, method] based on the request path and method
function resolveRoute(string $method, string $path): array {
    $routes = [
        'GET' => [
            '/'                 => ['HomeController',  'index'],
            '/login'            => ['AuthController',  'showLogin'],
            '/register'         => ['AuthController',  'showRegister'],
            '/forgot-password'  => ['AuthController',  'showForgotPassword'],
            '/logout'           => ['AuthController',  'logout'],
        ],
        'POST' => [
            '/login'            => ['AuthController',  'login'],
            '/register'         => ['AuthController',  'register'],
            '/forgot-password'  => ['AuthController',  'forgotPassword'],
        ],
    ];

    return $routes[$method][$path] ?? ['HomeController', 'notFound'];
}
