<?php

namespace app\controllers;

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

                flash('success', 'Bienvenue ' . $user['name'] . ' !');
                $this->redirectAfterLogin();
                return;
            }

            $attempts[] = time();
            $_SESSION['_login_attempts'] = $attempts;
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
                $userModel->create($name, $email, $password, 'utilisateur');
                flash('success', 'Compte créé. Vous pouvez vous connecter.');
                Flight::redirect('/login');
                return;
            }
        }

        page('auth/register', ['page_title' => 'Inscription', 'errors' => $errors, 'values' => $values]);
    }

    public function logout(): void
    {
        csrf_check();
        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'Vous êtes déconnecté.');
        Flight::redirect('/login');
    }

    private function redirectAfterLogin(): void
    {
        Flight::redirect(is_manager() ? '/admin/dashboard' : '/admin/orders');
        exit;
    }
}
