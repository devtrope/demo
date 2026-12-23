<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\FormuleRepository;
use App\Repository\VideoRepository;
use App\Service\AuthService;
use App\Service\CsrfService;
use App\Service\FlashService;
use Ludens\Http\Response;
use Ludens\Routing\Attribute\DefaultController;
use Ludens\Routing\Attribute\Route;

#[DefaultController]
final class HomeController extends BaseController
{
    public function __construct(
        AuthService $auth,
        FlashService $flash,
        CsrfService $csrf,
        private VideoRepository $videos,
        private FormuleRepository $formules,
    ) {
        parent::__construct($auth, $flash, $csrf);
    }

    public function index(): Response
    {
        if (null !== $this->auth->user()) {
            return $this->redirect('/catalogue');
        }
        return $this->view('home.index', [
            'latest' => $this->videos->latestFree(),
            'videos' => $this->videos->catalogue(0, tri: 'note', limit: 3),
            'formules' => $this->formules->all(),
        ]);
    }

    #[Route('GET', '/cgu')]
    public function cgu(): Response
    {
        return $this->view('home.cgu');
    }

    #[Route('GET', '/cgv')]
    public function cgv(): Response
    {
        return $this->view('home.cgv');
    }
}
