<?php

use Ludens\Core\Application;
use Ludens\Http\Request;

require '../vendor/autoload.php';

$app = Application::boot(dirname(__DIR__));
$app->run(Request::capture())->send();
