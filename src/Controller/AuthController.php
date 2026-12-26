<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;
use App\Model\Utilisateur;
use App\Repository\UserRepository;
use App\Repository\UtilisateurRepository;
use App\Service\AuthService;
use App\Service\CsrfService;
use App\Service\FlashService;
use App\Service\MailerService;
use DateTimeImmutable;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\Attribute\Route;

final class AuthController extends BaseController
{
    public function __construct(
        AuthService $auth,
        FlashService $flash,
        CsrfService $csrf,
        private UserRepository $users,
        private MailerService $mailer,
    ) {
        parent::__construct($auth, $flash, $csrf);
    }

    #[Route('GET', '/connexion')]
    public function connexion(): Response
    {
        if (null !== $this->auth->user()) {
            return Response::redirect('/catalogue');
        }
        return $this->view('auth.connexion');
    }

    #[Route('POST', '/connexion')]
    public function postConnexion(Request $request): Response
    {
        $identifiant = trim($this->inputString($request, 'identifiant'));
        $password = $this->inputString($request, 'password');

        $user = '' !== $identifiant ? $this->users->findByIdentifiant($identifiant) : null;
        if (null === $user || !password_verify($password, (string) $user->getPass())) {
            $this->flash->error('Identifiants incorrects, veuillez réessayer.');
            return Response::redirect('/connexion');
        }
        if (true !== $user->getConfirm()) {
            $this->flash->error('Votre inscription n\'est pas encore confirmée.');
            return Response::redirect('/connexion');
        }

        $this->auth->login($user);
        $this->flash->success(sprintf('Content de vous revoir %s !', $user->getFirstName()));
        return Response::redirect('/catalogue');
    }

    #[Route('GET', '/inscription')]
    public function inscription(): Response
    {
        if (null !== $this->auth->user()) {
            return Response::redirect('/catalogue');
        }
        return $this->view('auth.inscription');
    }

    #[Route('POST', '/inscription')]
    public function postInscription(Request $request): Response
    {
        $nom = trim($this->inputString($request, 'nom'));
        $prenom = trim($this->inputString($request, 'prenom'));
        $pseudo = trim($this->inputString($request, 'pseudo'));
        $mail = trim($this->inputString($request, 'mail'));
        $pass = $this->inputString($request, 'password');
        $pass2 = $this->inputString($request, 'password_confirm');

        $errors = [];
        if ('' === $nom || '' === $prenom) {
            $errors[] = 'Le nom et le prénom sont obligatoires.';
        }
        if (1 !== preg_match('/^[a-zA-Z0-9_.-]{5,50}$/', $pseudo)) {
            $errors[] = 'Le pseudo doit contenir au moins 5 caractères (lettres, chiffres, . _ -).';
        }
        if (false === filter_var($mail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'L\'adresse mail n\'est pas valide.';
        }
        if (strlen($pass) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if ($pass !== $pass2) {
            $errors[] = 'Les mots de passe ne correspondent pas.';
        }
        if ([] === $errors && $this->users->pseudoExists($pseudo)) {
            $errors[] = 'Ce pseudo est déjà utilisé.';
        }
        if ([] === $errors && $this->users->mailExists($mail)) {
            $errors[] = 'Cette adresse mail est déjà utilisée.';
        }

        if ([] !== $errors) {
            foreach ($errors as $error) {
                $this->flash->error($error);
            }
            return Response::redirect('/inscription');
        }

        $code = (string) random_int(1000, 9999);
        $user = (new User())
            ->setName($nom)
            ->setFirstName($prenom)
            ->setUsername($pseudo)
            ->setMail($mail)
            ->setPass(password_hash($pass, PASSWORD_DEFAULT))
            ->setConfirmKey($code)
            ->setConfirm(false);
        $this->users->save($user);

        $_SESSION['confirmation_user_id'] = $user->getId();
        $this->mailer->sendConfirmationCode($user, $code);

        return Response::redirect('/confirmation');
    }

    #[Route('GET', '/confirmation')]
    public function confirmation(): Response
    {
        if (!isset($_SESSION['confirmation_user_id'])) {
            return Response::redirect('/inscription');
        }
        return $this->view('auth.confirmation');
    }

    #[Route('POST', '/confirmation')]
    public function postConfirmation(Request $request): Response
    {
        $confirmationId = $_SESSION['confirmation_user_id'] ?? null;
        $userId = is_numeric($confirmationId) ? (int) $confirmationId : 0;
        $user = $userId > 0 ? $this->users->find($userId) : null;
        if (null === $user) {
            unset($_SESSION['confirmation_user_id']);
            return Response::redirect('/inscription');
        }

        $code = trim($this->inputString($request, 'code'));
        if (!hash_equals((string) $user->getConfirmKey(), $code)) {
            $this->flash->error('Le code rentré est incorrect.');
            return Response::redirect('/confirmation');
        }

        $this->users->confirmAccount((int) $user->getId());
        $this->auth->login($user);
        unset($_SESSION['confirmation_user_id']);
        $this->flash->success('Votre compte est confirmé, bienvenue parmi nous !');
        return Response::redirect('/catalogue');
    }

    #[Route('POST', '/deconnexion')]
    public function deconnexion(): Response
    {
        $this->auth->logout();
        return Response::redirect('/');
    }

    #[Route('GET', '/mot-de-passe-oublie')]
    public function forgot(): Response
    {
        return $this->view('auth.forgot');
    }

    #[Route('POST', '/mot-de-passe-oublie')]
    public function postForgot(Request $request): Response
    {
        $mail = trim($this->inputString($request, 'mail'));
        $user = '' !== $mail ? $this->users->findByMail($mail) : null;

        if (null !== $user) {
            $code = (string) random_int(10000000, 99999999);
            $this->users->requestPasswordReset((int) $user->getId(), hash('sha256', $code), new DateTimeImmutable('+1 hour'));
            $this->mailer->sendPasswordResetCode($user, $code);
        }

        $_SESSION['reset_mail'] = $mail;
        $this->flash->success('Si un compte correspond à cette adresse, un code de réinitialisation vient d\'être envoyé.');
        return Response::redirect('/reinitialisation');
    }

    #[Route('GET', '/reinitialisation')]
    public function reset(): Response
    {
        if (!isset($_SESSION['reset_mail'])) {
            return Response::redirect('/mot-de-passe-oublie');
        }
        return $this->view('auth.reset');
    }

    #[Route('POST', '/reinitialisation')]
    public function postReset(Request $request): Response
    {
        if (!isset($_SESSION['reset_mail'])) {
            return Response::redirect('/mot-de-passe-oublie');
        }

        $resetMail = $_SESSION['reset_mail'];
        $user = $this->users->findByMail(is_string($resetMail) ? $resetMail : '');
        $code = trim($this->inputString($request, 'code'));
        $pass = $this->inputString($request, 'password');
        $pass2 = $this->inputString($request, 'password_confirm');

        if (null === $user || !hash_equals((string) $user->getResetKey(), hash('sha256', $code))) {
            $this->flash->error('Le code rentré est incorrect.');
            return Response::redirect('/reinitialisation');
        }
        $expires = $user->getResetExpires();
        if (null === $expires || $expires < new DateTimeImmutable()) {
            $this->flash->error('Ce code a expiré, veuillez en demander un nouveau.');
            return Response::redirect('/mot-de-passe-oublie');
        }
        if (strlen($pass) < 8 || $pass !== $pass2) {
            $this->flash->error('Les mots de passe doivent contenir au moins 8 caractères et être identiques.');
            return Response::redirect('/reinitialisation');
        }

        $this->users->resetPassword((int) $user->getId(), password_hash($pass, PASSWORD_DEFAULT));
        unset($_SESSION['reset_mail']);
        $this->flash->success('Votre mot de passe a été réinitialisé, vous pouvez vous connecter.');
        return Response::redirect('/connexion');
    }
}
