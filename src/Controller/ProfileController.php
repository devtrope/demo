<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Http\Response;

class ProfileController
{
    public function index(): Response
    {
        return Response::text('This is the profile page');
    }

    public function edit(): Response
    {
        return Response::text('This is the profile edition page');
    }
}
