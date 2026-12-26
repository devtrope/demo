<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Model\Type;
use App\Repository\SubscriptionRepository;
use App\Repository\TypeRepository;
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
final class AbonnementController extends BaseController
{
    public function __construct(
        AuthService $auth,
        FlashService $flash,
        CsrfService $csrf,
        private TypeRepository $formules,
        private SubscriptionRepository $abonnements,
        private PaymentService $payments,
    ) {
        parent::__construct($auth, $flash, $csrf);
    }

    public function index(): Response
    {
        $user = $this->requireUser();
        return $this->view('abonnement.index', [
            'formules' => $this->formules->all(),
            'abonnement' => $this->abonnements->activeForUser((int) $user->getId()),
            'abonnementActif' => $this->abonnements->hasActiveForUser((int) $user->getId()),
        ]);
    }

    /**
     * @param Type $formule
     */
    #[Route('POST', '/abonnement/{formule:App\Model\Type}/essai')]
    public function essai(Type $formule): Response
    {
        $user = $this->requireUser();
        if (($formule->getTrial() ?? 0) <= 0) {
            $this->flash->error('Cette formule ne propose pas de période d\'essai.');
            return $this->redirect('/abonnement');
        }
        if ($this->abonnements->hasAlreadyTrial((int) $user->getId(), $formule->getId())) {
            $this->flash->error('Vous avez déjà beneficié de la période d\'essai de cette formule.');
            return $this->redirect('/abonnement');
        }

        $this->payments->startTrial($user, $formule);
        $this->flash->success(sprintf('Votre essai gratuit de %d jours a commencé !', $formule->getTrial()));
        return $this->redirect('/abonnement');
    }

    /**
     * @param Type $formule
     */
    #[Route('GET', '/abonnement/{formule:App\Model\Type}/payer')]
    public function payer(Type $formule): Response
    {
        return $this->view('abonnement.payer', ['formule' => $formule]);
    }

    /**
     * @param Type $formule
     */
    #[Route('POST', '/abonnement/{formule:App\Model\Type}/payer')]
    public function postPayer(Type $formule, Request $request): Response
    {
        try {
            $this->payments->payFormule(
                $this->requireUser(),
                $formule,
                $this->inputString($request, 'numero'),
                $this->inputString($request, 'expiration'),
                $this->inputString($request, 'cvc')
            );
        } catch (InvalidArgumentException $e) {
            $this->flash->error($e->getMessage());
            return $this->redirect('/abonnement/' . $formule->getId() . '/payer');
        }

        $this->flash->success('Votre paiement a bien été pris en compte, votre abonnement est actif !');
        return $this->redirect('/abonnement');
    }

    #[Route('POST', '/abonnement/resilier')]
    public function resilier(): Response
    {
        $this->abonnements->stopActiveForUser((int) $this->requireUser()->getId());
        $this->flash->success('Votre abonnement a été résilié.');
        return $this->redirect('/abonnement');
    }
}
