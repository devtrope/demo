<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

class LegaleController
{
    #[Route(path: '/mentions-legales')]
    #[Route(path: '/mentions-legales/{name}')]
    public function terms(?string $name = null): Response
    {
        if (null !== $name) {
            return Response::text('Hello ' . $name);
        }
        return Response::text('Mentions Légales');
    }
}
