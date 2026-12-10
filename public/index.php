<?php

use Ludens\Core\Application;

require '../vendor/autoload.php';

$app = Application::getInstance();
$app->loadConfiguration([
    'controllerDirectory' => dirname(__DIR__) . '/src/Controller/',
    'controllerNamespace' => '\\App\\Controller\\',
    'defaultMethod' => 'index'
]);
$app->run(\Ludens\Http\Request::capture())->send();
