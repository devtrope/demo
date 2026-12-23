<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Model\Commentaire;
use App\Model\Utilisateur;
use App\Model\Video;
use App\Repository\AchatRepository;
use App\Repository\AbonnementRepository;
use App\Repository\CommentaireRepository;
use App\Repository\NoteRepository;
use App\Repository\VideoRepository;
use App\Service\AuthService;
use App\Service\CsrfService;
use App\Service\FlashService;
use App\Service\PaymentService;
use InvalidArgumentException;
use Ludens\Http\Attribute\WithMiddleware;
use Ludens\Http\Exception\NotFoundException;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\Attribute\Route;

#[WithMiddleware(AuthMiddleware::class)]
final class VideoController extends BaseController
{
    public function __construct(
        AuthService $auth,
        FlashService $flash,
        CsrfService $csrf,
        private VideoRepository $videos,
        private CommentaireRepository $commentaires,
        private NoteRepository $notes,
        private AbonnementRepository $abonnements,
        private AchatRepository $achats,
        private PaymentService $payments,
    ) {
        parent::__construct($auth, $flash, $csrf);
    }

    /**
     * Les paramètres de route sont volontairement non typés : le routeur du
     * framework ne supporte pas les types scalaires natifs.  La conversion en
     * int est faite par le routeur grâce au {id:int} du chemin.
     *
     * @param int $id
     */
    #[Route('GET', '/video/{id:int}')]
    public function watch($id): Response
    {
        $user = $this->requireUser();
        $video = $this->videos->find($id);
        if (null === $video) {
            throw new NotFoundException('Vidéo introuvable');
        }
        if (!$this->canAccess($user, $video)) {
            $this->flash->error('Ce contenu est payant : achetez-le à l\'unité ou souscrivez un abonnement pour le regarder.');
            return $this->redirect('/video/' . $id . '/payer');
        }

        return $this->view('video.watch', [
            'video' => $video,
            ...$this->commentaireData($video, $user),
        ]);
    }

    /**
     * @param int $id
     */
    #[Route('GET', '/video/{id:int}/payer')]
    public function payer($id): Response
    {
        $video = $this->videos->find($id);
        if (null === $video) {
            throw new NotFoundException('Vidéo introuvable');
        }
        if ($this->canAccess($this->requireUser(), $video)) {
            return $this->redirect('/video/' . $id);
        }
        return $this->view('video.payer', ['video' => $video]);
    }

    /**
     * @param int $id
     */
    #[Route('POST', '/video/{id:int}/payer')]
    public function postPayer($id, Request $request): Response
    {
        $video = $this->videos->find($id);
        if (null === $video) {
            throw new NotFoundException('Vidéo introuvable');
        }

        try {
            $this->payments->payVideo(
                $this->requireUser(),
                $video,
                $this->inputString($request, 'numero'),
                $this->inputString($request, 'expiration'),
                $this->inputString($request, 'cvc')
            );
        } catch (InvalidArgumentException $e) {
            $this->flash->error($e->getMessage());
            return $this->redirect('/video/' . $id . '/payer');
        }

        $this->flash->success('Votre paiement a bien été pris en compte !');
        return $this->redirect('/video/' . $id);
    }

    /**
     * @param int $id
     */
    #[Route('POST', '/video/{id:int}/commentaires')]
    public function ajouterCommentaire($id, Request $request): Response
    {
        $user = $this->requireUser();
        $video = $this->videos->find($id);
        if (null === $video) {
            throw new NotFoundException('Vidéo introuvable');
        }
        if (!$this->canAccess($user, $video)) {
            return $this->redirect('/video/' . $id . '/payer');
        }

        $content = trim($this->inputString($request, 'content'));
        $note = $request->input('note');
        $note = is_numeric($note) ? (int) $note : null;
        if (null !== $note && ($note < 1 || $note > 5)) {
            $note = null;
        }

        if ('' === $content && null === $note) {
            $this->flash->error('Écrivez un commentaire ou choisissez une note.');
            return $this->redirect('/video/' . $id);
        }

        if ('' !== $content) {
            $this->commentaires->save(
                (new Commentaire())->setUtilisateur($user)->setVideo($video)->setCommentaire($content)
            );
        }
        if (null !== $note) {
            $this->notes->saveNote($id, (int) $user->getId(), $note);
        }

        if ($this->wantsAjax($request)) {
            return $this->view('video._commentaires', [
                'video' => $video,
                ...$this->commentaireData($video, $user),
            ]);
        }

        $this->flash->success('Votre avis a bien été ajouté, merci !');
        return $this->redirect('/video/' . $id);
    }

    /**
     * @param int $id
     * @param int $commentaireId
     */
    #[Route('POST', '/video/{id:int}/commentaires/{commentaireId:int}/supprimer')]
    public function supprimerCommentaire($id, $commentaireId, Request $request): Response
    {
        $user = $this->requireUser();
        $video = $this->videos->find($id);
        if (null === $video) {
            throw new NotFoundException('Vidéo introuvable');
        }
        $this->commentaires->delete($commentaireId, (int) $user->getId());

        if ($this->wantsAjax($request)) {
            return $this->view('video._commentaires', [
                'video' => $video,
                ...$this->commentaireData($video, $user),
            ]);
        }

        $this->flash->success('Votre commentaire a été supprimé.');
        return $this->redirect('/video/' . $id);
    }

    private function canAccess(Utilisateur $user, Video $video): bool
    {
        if (true === $video->getGratuite()) {
            return true;
        }
        $userId = (int) $user->getId();
        return $this->abonnements->hasActiveForUser($userId) || $this->achats->exists($userId, (int) $video->getId());
    }

    /**
     * @return array<string, mixed>
     */
    private function commentaireData(Video $video, Utilisateur $user): array
    {
        $videoId = (int) $video->getId();
        return [
            'commentaires' => $this->commentaires->forVideo($videoId),
            'noteUtilisateur' => $this->notes->noteForUser($videoId, (int) $user->getId()),
            'statistiques' => $this->notes->statistics($videoId),
        ];
    }

    private function wantsAjax(Request $request): bool
    {
        return '1' === $this->inputString($request, 'ajax');
    }
}
