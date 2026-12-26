<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Model\Comment;
use App\Model\User;
use App\Model\Video;
use App\Repository\CommentRepository;
use App\Repository\PurchaseRepository;
use App\Repository\RatingRepository;
use App\Repository\SubscriptionRepository;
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
        private CommentRepository $commentaires,
        private RatingRepository $notes,
        private SubscriptionRepository $abonnements,
        private PurchaseRepository $achats,
        private PaymentService $payments,
    ) {
        parent::__construct($auth, $flash, $csrf);
    }

    /**
     * @param Video $video
     */
    #[Route('GET', '/video/{video:App\Model\Video}')]
    public function watch(Video $video): Response
    {
        $user = $this->requireUser();
        if (!$this->canAccess($user, $video)) {
            $this->flash->error('Ce contenu est payant : achetez-le à l\'unité ou souscrivez un abonnement pour le regarder.');
            return $this->redirect('/video/' . $video->getId() . '/payer');
        }

        return $this->view('video.watch', [
            'video' => $video,
            ...$this->commentaireData($video, $user),
        ]);
    }

    /**
     * @param Video $video
     */
    #[Route('GET', '/video/{video:App\Model\Video}/payer')]
    public function payer(Video $video): Response
    {
        if ($this->canAccess($this->requireUser(), $video)) {
            return $this->redirect('/video/' . $video->getId());
        }
        return $this->view('video.payer', ['video' => $video]);
    }

    /**
     * @param Video $video
     */
    #[Route('POST', '/video/{video:App\Model\Video}/payer')]
    public function postPayer(Video $video, Request $request): Response
    {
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
            return $this->redirect('/video/' . $video->getId() . '/payer');
        }

        $this->flash->success('Votre paiement a bien été pris en compte !');
        return $this->redirect('/video/' . $video->getId());
    }

    /**
     * @param Video $video
     */
    #[Route('POST', '/video/{video:App\Model\Video}/commentaires')]
    public function ajouterCommentaire(Video $video, Request $request): Response
    {
        $user = $this->requireUser();
        if (!$this->canAccess($user, $video)) {
            return $this->redirect('/video/' . $video->getId() . '/payer');
        }

        $content = trim($this->inputString($request, 'content'));
        $note = $request->input('note');
        $note = is_numeric($note) ? (int) $note : null;
        if (null !== $note && ($note < 1 || $note > 5)) {
            $note = null;
        }

        if ('' === $content && null === $note) {
            $this->flash->error('Écrivez un commentaire ou choisissez une note.');
            return $this->redirect('/video/' . $video->getId());
        }

        if ('' !== $content) {
            $this->commentaires->save(
                (new Comment())->setUser($user)->setVideo($video)->setComment($content)
            );
        }
        if (null !== $note) {
            $this->notes->saveNote($video->getId(), (int) $user->getId(), $note);
        }

        if ($this->wantsAjax($request)) {
            return $this->view('video._commentaires', [
                'video' => $video,
                ...$this->commentaireData($video, $user),
            ]);
        }

        $this->flash->success('Votre avis a bien été ajouté, merci !');
        return $this->redirect('/video/' . $video->getId());
    }

    /**
     * @param Video $video
     * @param int $commentaireId
     */
    #[Route('POST', '/video/{video:App\Model\Video}/commentaires/{commentaireId:int}/supprimer')]
    public function supprimerCommentaire(Video $video, int $commentaireId, Request $request): Response
    {
        $user = $this->requireUser();
        $this->commentaires->delete($commentaireId, (int) $user->getId());

        if ($this->wantsAjax($request)) {
            return $this->view('video._commentaires', [
                'video' => $video,
                ...$this->commentaireData($video, $user),
            ]);
        }

        $this->flash->success('Votre commentaire a été supprimé.');
        return $this->redirect('/video/' . $video->getId());
    }

    private function canAccess(User $user, Video $video): bool
    {
        if (true === $video->getFree()) {
            return true;
        }
        $userId = (int) $user->getId();
        return $this->abonnements->hasActiveForUser($userId) || $this->achats->exists($userId, (int) $video->getId());
    }

    /**
     * @return array<string, mixed>
     */
    private function commentaireData(Video $video, User $user): array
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
