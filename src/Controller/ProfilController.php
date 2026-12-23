<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Repository\AchatRepository;
use App\Repository\AbonnementRepository;
use App\Repository\CommentaireRepository;
use App\Repository\PaiementRepository;
use App\Repository\UtilisateurRepository;
use App\Service\AuthService;
use App\Service\AvatarUploader;
use App\Service\CsrfService;
use App\Service\FlashService;
use InvalidArgumentException;
use Ludens\Http\Attribute\WithMiddleware;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\Attribute\Route;

#[WithMiddleware(AuthMiddleware::class)]
final class ProfilController extends BaseController
{
    public function __construct(
        AuthService $auth,
        FlashService $flash,
        CsrfService $csrf,
        private UtilisateurRepository $users,
        private AbonnementRepository $abonnements,
        private AchatRepository $achats,
        private CommentaireRepository $commentaires,
        private PaiementRepository $paiements,
        private AvatarUploader $avatars,
    ) {
        parent::__construct($auth, $flash, $csrf);
    }

    public function index(): Response
    {
        $user = $this->requireUser();
        $userId = (int) $user->getId();
        $achats = $this->achats->forUser($userId);

        return $this->view('profil.index', [
            'abonnement' => $this->abonnements->activeForUser($userId),
            'achats' => $achats,
            'totalAchats' => array_sum(array_map(fn (array $achat): int => is_numeric($achat['prix']) ? (int) $achat['prix'] : 0, $achats)),
            'paiements' => $this->paiements->forUser($userId),
            'commentaires' => $this->commentaires->forUser($userId),
            'nbCommentaires' => $this->commentaires->countForUser($userId),
        ]);
    }

    #[Route('POST', '/profil/mail')]
    public function updateMail(Request $request): Response
    {
        $user = $this->requireUser();
        $userId = (int) $user->getId();
        $mail = trim($this->inputString($request, 'mail'));

        if (false === filter_var($mail, FILTER_VALIDATE_EMAIL)) {
            $this->flash->error('L\'adresse mail rentrée n\'est pas valide.');
            return $this->redirect('/profil');
        }
        if ($this->users->mailBelongsToAnotherUser($mail, $userId)) {
            $this->flash->error('Cette adresse mail est déjà utilisée par un autre compte.');
            return $this->redirect('/profil');
        }

        $this->users->updateMail($userId, $mail);
        $this->flash->success('Votre adresse mail a été mise à jour.');
        return $this->redirect('/profil');
    }

    #[Route('POST', '/profil/photo')]
    public function updatePhoto(): Response
    {
        $user = $this->requireUser();

        try {
            $files = $_FILES['avatar'] ?? [];
            if (!is_array($files)) {
                $files = [];
            }
            $pic = $this->avatars->upload($files, $user);
            $this->users->updatePic((int) $user->getId(), $pic);
            $this->flash->success('Votre photo de profil a été mise à jour.');
        } catch (InvalidArgumentException $e) {
            $this->flash->error($e->getMessage());
        }

        return $this->redirect('/profil');
    }

    #[Route('POST', '/profil/supprimer')]
    public function supprimer(): Response
    {
        $user = $this->requireUser();
        $this->users->deleteUser((int) $user->getId());
        $this->auth->logout();
        return $this->redirect('/');
    }
}
