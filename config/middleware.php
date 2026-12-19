<?php

use Ludens\Http\Middleware\AuthMiddleware;
use Ludens\Http\Middleware\JsonMiddleware;

return [
    'global' => [
        AuthMiddleware::class,
        JsonMiddleware::class
    ],
];