<?php

require '../vendor/autoload.php';

\Ludens\Core\Application::run(\Ludens\Http\Request::capture())->send();
