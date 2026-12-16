<?php

use Ludens\Core\Application;
use Ludens\Core\ConfigurationLoader;
use Ludens\Http\Request;

require '../vendor/autoload.php';

$configuration = new ConfigurationLoader();
$app = new Application($configuration->load(path: dirname(__DIR__)));
$app->loadErrorHandling()->run(Request::capture())->send();
