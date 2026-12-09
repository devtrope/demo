<?php

require '../vendor/autoload.php';

\Ludens\Routing\RoutesRegisterer::register();
\Ludens\Core\Application::run(\Ludens\Http\Request::capture());
