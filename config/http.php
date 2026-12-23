<?php

return [

    'middleware' => [
        App\Middleware\SessionMiddleware::class,
        App\Middleware\CsrfMiddleware::class,
    ],

];
