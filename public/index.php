<?php

use Ludens\Core\Application;
use Ludens\Core\Configuration;

require '../vendor/autoload.php';

$configuration = new Configuration([
    'controllerDirectory' => dirname(__DIR__) . '/src/Controller/',
    'controllerNamespace' => '\\App\\Controller\\',
    'defaultMethod' => 'index',
    'templatesDirectory' => dirname(__DIR__) . '/templates/'
]);
$app = new Application($configuration);
$app->run(\Ludens\Http\Request::capture())->send();
