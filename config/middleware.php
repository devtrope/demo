<?php

use Ludens\Http\Middleware\ErrorHandlingMiddleware;
use Ludens\Http\Middleware\SecurityHeadersMiddleware;

return [
    'global' => [
        SecurityHeadersMiddleware::class,
        ErrorHandlingMiddleware::class,
    ],
];