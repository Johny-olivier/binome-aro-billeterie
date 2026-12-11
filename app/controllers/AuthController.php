<?php

namespace app\controllers;

use app\models\PreferenceModel;
use app\models\TokenModel;
use app\models\UserModel;
use flight\Engine;
use Flight;

class AuthController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function loginForm(): void
    {
        if (is_logged_in()) {
            $this->redirectAfterLogin();
        }
        page('auth/login', [
            'page_title' => 'Connexion',
            'errors' => [],
            'values' => ['email' => ''],
        ]);
    }

    public function login(): void
    {
        csrf_check();

        $email = post_string('email');
        $password = (string) ($_POST['password'] ?? '');
        $values = ['email' => $email];

        $attempts = array_values(array_filter(
            $_SESSION['_login_attempts'] ?? [],
            static fn ($timestamp) => (int) $timestamp > time() - 600
        ));
        if (count($attempts) >= 5) {
            page('auth/login', [
                'page_title' => 'Connexion',
                'errors' => ['global' => 'Trop de tentatives. Réessayez dans quelques minutes.'],
                'values' => $values,
            ]);
            return;
        }

        $errors = [];
        if ($email === '' || !is_valid_email($email)) {
            $errors['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if ($password === '') {
            $errors['password'] = 'Saisissez votre mot de passe.';
        }

        if ($errors === []) {
            $userModel = new UserModel(Flight::db());
            $user = $userModel->findByEmail($email);

            if ($user !== null && password_verify($password, $user['password'])) {
                unset($_SESSION['_login_attempts']);
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['login_time'] = time();
                $_SESSION['last_activity'] = time();
                $_SESSION['email_verified_at'] = $user['email_verified_at'] ?? null;
                $preferences = (new PreferenceModel(Flight::db()))->get((int) $user['id']);
                $_SESSION['user_locale'] = $preferences['locale'];
                audit('login_success', 'user', (int) $user['id'], 'Connexion réussie.');

                flash('success', 'Bienvenue ' . $user['name'] . ' !');
                $this->redirectAfterLogin();
                return;
            }

            $attempts[] = time();
            $_SESSION['_login_attempts'] = $attempts;
            audit('login_failed', 'user', $user['id'] ?? null, 'Connexion refusée.', $user['id'] ?? null, $user['name'] ?? 'Visiteur');
            usleep(300000);
            $errors['global'] = 'Adresse e-mail ou mot de passe incorrect.';
        }

        page('auth/login', ['page_title' => 'Connexion', 'errors' => $errors, 'values' => $values]);
    }

    public function registerForm(): void
    {
        if (is_logged_in()) {
            $this->redirectAfterLogin();
        }
        page('auth/register', [
            'page_title' => 'Inscription',
            'errors' => [],
            'values' => ['name' => '', 'email' => ''],
        ]);
    }

    public function register(): void
    {
        csrf_check();

        $name = post_string('name');
        $email = post_string('email');
        $password = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['password_confirm'] ?? '');
        $values = ['name' => $name, 'email' => $email];

        $errors = [];
        $nameLength = mb_strlen($name);
        if ($nameLength < 2 || $nameLength > 80) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 80 caractères.';
        }
        if ($email === '' || !is_valid_email($email)) {
            $errors['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if ($password !== $confirmation) {
            $errors['password_confirm'] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($errors === []) {
            $userModel = new UserModel(Flight::db());
            if ($userModel->emailExists($email)) {
                $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
            } else {
                $id = $userModel->create($name, $email, $password, 'utilisateur');
                $userModel->createPreferenceRow($id);
                $this->sendVerification($id, $email);
                audit('user_registered', 'user', $id, 'Inscription avec adresse non vérifiée.', $id, $name);
                flash('success', 'Compte créé. Vérifiez votre adresse e-mail, puis connectez-vous.');
                Flight::redirect('/login');
                return;
            }
        }

        page('auth/register', ['page_title' => 'Inscription', 'errors' => $errors, 'values' => $values]);
    }


    public function forgotForm(): void
    {
        if (is_logged_in()) {
            $this->redirectAfterLogin();
        }
        page('auth/forgot', [
            'page_title' => 'Mot de passe oublié',
            'errors' => [],
            'values' => ['email' => ''],
        ]);
    }

    public function forgot(): void
    {
        csrf_check();
        $email = post_string('email');
        $userModel = new UserModel(Flight::db());
        $user = $email !== '' ? $userModel->findByEmail($email) : null;

        if ($user !== null) {
            $tokens = new TokenModel(Flight::db(), 'reset');
            if ($tokens->countRecent((int) $user['id'], 60) < 3) {
                $token = $tokens->create((int) $user['id'], 30);
                send_simulated_email(
                    $email,
                    'Réinitialisation de votre mot de passe Gargotte',
                    $this->link('/reset-password?token=' . $token)
                );
                audit('password_reset_requested', 'user', (int) $user['id'], 'Demande de réinitialisation reçue.', (int) $user['id'], $user['name']);
            }
        }

        flash('success', 'Si un compte correspond à cette adresse, un lien de réinitialisation vient d’être envoyé.');
        Flight::redirect('/login');
    }

    public function resetForm(): void
    {
        $token = trim((string) (Flight::request()->query->token ?? ''));
        $row = (new TokenModel(Flight::db(), 'reset'))->findValid($token);
        page('auth/reset', [
            'page_title' => 'Nouveau mot de passe',
            'errors' => $row === null ? ['global' => 'Ce lien a expiré ou a déjà été utilisé. Demandez un nouveau lien.'] : [],
            'token' => $row === null ? '' : $token,
        ]);
    }

    public function reset(): void
    {
        csrf_check();
        $token = trim((string) ($_POST['token'] ?? ''));
        $new = (string) ($_POST['new_password'] ?? '');
        $confirmation = (string) ($_POST['new_password_confirm'] ?? '');
        $tokens = new TokenModel(Flight::db(), 'reset');
        $row = $tokens->findValid($token);
        $errors = [];

        if ($row === null) {
            $errors['global'] = 'Ce lien a expiré ou a déjà été utilisé. Demandez un nouveau lien.';
        }
        if (mb_strlen($new) < 8) {
            $errors['new_password'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }
        if ($new !== $confirmation) {
            $errors['new_password_confirm'] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($errors !== []) {
            Flight::response()->status(422);
            page('auth/reset', [
                'page_title' => 'Nouveau mot de passe',
                'errors' => $errors,
                'token' => $row === null ? '' : $token,
            ]);
            return;
        }

        $userId = (int) $row['user_id'];
        $userModel = new UserModel(Flight::db());
        $user = $userModel->findById($userId);
        $userModel->updatePassword($userId, $new);
        $tokens->markUsed((int) $row['id']);
        $tokens->invalidateUser($userId);
        audit('password_reset_completed', 'user', $userId, 'Mot de passe réinitialisé.', $userId, $user['name'] ?? 'Visiteur');
        flash('success', 'Votre mot de passe a été modifié. Vous pouvez vous connecter.');
        Flight::redirect('/login');
    }

    public function verifyEmail(): void
    {
        $token = trim((string) (Flight::request()->query->token ?? ''));
        $tokens = new TokenModel(Flight::db(), 'verification');
        $row = $tokens->findValid($token);

        if ($row === null) {
            flash('error', 'Ce lien de vérification a expiré ou a déjà été utilisé. Connectez-vous pour en recevoir un nouveau.');
            Flight::redirect('/login');
            return;
        }

        $userId = (int) $row['user_id'];
        $userModel = new UserModel(Flight::db());
        $user = $userModel->findById($userId);
        $userModel->markEmailVerified($userId);
        $tokens->markUsed((int) $row['id']);
        $tokens->invalidateUser($userId);
        audit('email_verified', 'user', $userId, 'Adresse e-mail vérifiée.', $userId, $user['name'] ?? 'Visiteur');
        if ((int) ($_SESSION['user_id'] ?? 0) === $userId) {
            $_SESSION['email_verified_at'] = date('Y-m-d H:i:s');
        }
        flash('success', 'Votre adresse e-mail est désormais vérifiée.');
        if (is_logged_in()) {
            $this->redirectAfterLogin();
        }
        Flight::redirect('/login');
    }

    public function verifyNotice(): void
    {
        require_login();
        $user = (new UserModel(Flight::db()))->findById((int) current_user()['id']);
        if ($user !== null && !empty($user['email_verified_at'])) {
            Flight::redirect('/admin/profile');
            return;
        }
        page('auth/verify-notice', [
            'page_title' => 'Vérifier votre e-mail',
            'active' => 'profile',
            'breadcrumbs' => [['label' => 'Vérification e-mail']],
            'utilisateur' => $user,
        ]);
    }

    public function resendVerification(): void
    {
        require_login();
        csrf_check();
        $user = (new UserModel(Flight::db()))->findById((int) current_user()['id']);
        if ($user === null || !empty($user['email_verified_at'])) {
            Flight::redirect('/admin/profile');
            return;
        }
        $this->sendVerification((int) $user['id'], (string) $user['email']);
        audit('verification_requested', 'user', (int) $user['id'], 'Renvoi du lien de vérification.');
        flash('success', 'Un nouveau lien de vérification vient d’être envoyé.');
        Flight::redirect('/admin/verification-email');
    }

    public function logout(): void
    {
        csrf_check();
        audit('logout', 'user', (int) ($_SESSION['user_id'] ?? 0) ?: null, 'Déconnexion.');
        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'Vous êtes déconnecté.');
        Flight::redirect('/login');
    }

    private function redirectAfterLogin(): void
    {
        if (empty($_SESSION['email_verified_at'])) {
            Flight::redirect('/admin/verification-email');
            exit;
        }
        Flight::redirect(is_manager() ? '/admin/dashboard' : '/admin/orders');
        exit;
    }

    private function sendVerification(int $userId, string $email): void
    {
        $tokens = new TokenModel(Flight::db(), 'verification');
        $token = $tokens->create($userId, 1440);
        send_simulated_email(
            $email,
            'Vérifiez votre adresse e-mail Gargotte',
            $this->link('/verify-email?token=' . $token)
        );
    }

    private function link(string $path): string
    {
        $host = trim((string) ($_SERVER['HTTP_HOST'] ?? 'localhost:8000'));
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $scheme . '://' . $host . $path;
    }
}
