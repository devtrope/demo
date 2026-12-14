<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

class LegaleController
{
    #[Route(path: '/mentions-legales')]
    public function terms(): Response
    {
        return Response::text('Mentions Légales');
    }
}
