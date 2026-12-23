<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\VideoRepository;
use App\Service\AuthService;
use App\Service\CsrfService;
use App\Service\FlashService;
use Ludens\Http\Attribute\WithMiddleware;
use Ludens\Http\Request;
use Ludens\Http\Response;
use App\Middleware\AuthMiddleware;
use App\Repository\TopicRepository;

#[WithMiddleware(AuthMiddleware::class)]
final class CatalogueController extends BaseController
{
    private const array TYPES = ['tous', 'gratuites', 'payantes', 'achetees'];

    private const array TRIS = ['recent', 'prix_asc', 'prix_desc', 'note'];

    public function __construct(
        AuthService $auth,
        FlashService $flash,
        CsrfService $csrf,
        private VideoRepository $videos,
        private TopicRepository $themes,
    ) {
        parent::__construct($auth, $flash, $csrf);
    }

    public function index(Request $request): Response
    {
        $user = $this->requireUser();

        $q = $request->query('q');
        $search = is_string($q) ? trim($q) : '';
        $type = $request->query('type');
        $type = is_string($type) && \in_array($type, self::TYPES, true) ? $type : 'tous';
        $tri = $request->query('tri');
        $tri = is_string($tri) && \in_array($tri, self::TRIS, true) ? $tri : 'recent';

        $themes = $request->query('themes');
        $themeIds = is_array($themes)
            ? array_values(array_filter(array_map(fn (mixed $theme): int => is_numeric($theme) ? (int) $theme : 0, $themes)))
            : [];

        return $this->view('catalogue.index', [
            'videos' => $this->videos->catalogue((int) $user->getId(), $search, $type, $themeIds, $tri),
            'themes' => $this->themes->all(),
            'filters' => [
                'q' => $search,
                'type' => $type,
                'tri' => $tri,
                'themes' => $themeIds,
            ],
        ]);
    }
}
