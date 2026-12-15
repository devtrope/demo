<?php

use Ludens\Core\Application;
use Ludens\Core\ConfigurationLoader;

require '../vendor/autoload.php';

$configuration = new ConfigurationLoader();
$app = new Application($configuration->load(dirname(__DIR__)));
$app->run(\Ludens\Http\Request::capture())->send();
