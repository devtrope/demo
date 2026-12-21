<?php

declare(strict_types=1);

namespace Ludens\Http\Support;

enum HttpMethod
{
    case GET;
    case POST;
    case HEAD;
}
