<?php

namespace app\controllers;

use app\models\PreferenceModel;
use app\models\TokenModel;
use app\models\UserModel;
use flight\Engine;
use Flight;

class ProfileController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        require_login();
        $model = new UserModel(Flight::db());
        $user = $model->findById((int) current_user()['id']);
        if ($user === null) {
            flash('error', 'Votre compte est introuvable.');
            Flight::redirect('/logout');
            return;
        }

        $this->render($user);
    }

    public function update(): void
    {
        require_login();
        csrf_check();

        $model = new UserModel(Flight::db());
        $user = $model->findById((int) current_user()['id']);
        if ($user === null) {
            Flight::redirect('/logout');
            return;
        }

        $name = post_string('name');
        $email = post_string('email');
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $values = ['name' => $name, 'email' => $email];
        $errors = [];

        $length = mb_strlen($name);
        if ($length < 2 || $length > 80) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 80 caractères.';
        }
        if ($email === '' || !is_valid_email($email)) {
            $errors['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if ($model->emailExists($email, (int) $user['id'])) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }
        if ($email !== $user['email'] && !password_verify($currentPassword, $user['password'])) {
            $errors['current_password'] = 'Saisissez votre mot de passe actuel pour changer d’adresse e-mail.';
        }

        if ($errors !== []) {
            Flight::response()->status(422);
            $this->render($user, [
                'profile_values' => $values,
                'profile_errors' => $errors,
            ]);
            return;
        }

        $emailChanged = strcasecmp($email, (string) $user['email']) !== 0;
        $model->updateProfile((int) $user['id'], $name, $email);
        $_SESSION['user_name'] = $name;
        if ($emailChanged) {
            // L'ancienne adresse reste active jusqu'à la confirmation de la nouvelle.
            $token = (new TokenModel(Flight::db(), 'verification'))->create((int) $user['id'], 1440);
            $host = trim((string) ($_SERVER['HTTP_HOST'] ?? 'localhost:8000'));
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            send_simulated_email($email, 'Vérifiez votre nouvelle adresse e-mail Gargotte', $scheme . '://' . $host . '/verify-email?token=' . $token);
            audit('profile_updated', 'user', (int) $user['id'], 'Profil modifié, e-mail changé.');
            flash('success', 'Votre profil a été mis à jour. Un lien vient d’être envoyé à votre nouvelle adresse : votre adresse actuelle reste active jusqu’à la vérification.');
        } else {
            audit('profile_updated', 'user', (int) $user['id'], 'Profil modifié.');
            flash('success', 'Votre profil a été mis à jour.');
        }
        Flight::redirect('/admin/profile');
    }

    public function password(): void
    {
        require_login();
        csrf_check();

        $model = new UserModel(Flight::db());
        $user = $model->findById((int) current_user()['id']);
        if ($user === null) {
            Flight::redirect('/logout');
            return;
        }

        $current = (string) ($_POST['old_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirmation = (string) ($_POST['new_password_confirm'] ?? '');
        $errors = [];

        if (!password_verify($current, $user['password'])) {
            $errors['old_password'] = 'Le mot de passe actuel est incorrect.';
        }
        if (mb_strlen($new) < 8) {
            $errors['new_password'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        } elseif ($new === $current) {
            $errors['new_password'] = 'Le nouveau mot de passe doit être différent de l’ancien.';
        }
        if ($new !== $confirmation) {
            $errors['new_password_confirm'] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($errors !== []) {
            Flight::response()->status(422);
            $this->render($user, ['password_errors' => $errors]);
            return;
        }

        $model->updatePassword((int) $user['id'], $new);
        session_regenerate_id(true);
        audit('password_changed', 'user', (int) $user['id'], 'Mot de passe modifié depuis le profil.');
        flash('success', 'Votre mot de passe a été modifié.');
        Flight::redirect('/admin/profile');
    }

    public function preferences(): void
    {
        require_login();
        csrf_check();

        $locale = post_string('locale');
        $notifications = post_int('notifications');
        $errors = [];
        if (!in_array($locale, ['fr', 'en'], true)) {
            $errors['locale'] = 'Choisissez une langue.';
        }
        if (!in_array($notifications, [0, 1], true)) {
            $errors['notifications'] = 'Choisissez si vous voulez recevoir les alertes.';
        }

        $model = new UserModel(Flight::db());
        $user = $model->findById((int) current_user()['id']);
        if ($user === null) {
            Flight::redirect('/logout');
            return;
        }

        if ($errors !== []) {
            Flight::response()->status(422);
            $this->render($user, ['preference_errors' => $errors]);
            return;
        }

        (new PreferenceModel(Flight::db()))->update((int) $user['id'], $locale, $notifications);
        $_SESSION['user_locale'] = $locale;
        audit('preferences_updated', 'user', (int) $user['id'], 'Préférences mises à jour.');
        flash('success', 'Vos préférences ont été enregistrées.');
        Flight::redirect('/admin/profile');
    }

    private function render(array $user, array $overrides = []): void
    {
        $data = array_merge([
            'page_title' => 'Mon profil',
            'active' => 'profile',
            'breadcrumbs' => [['label' => 'Mon profil']],
            'utilisateur' => $user,
            'profile_values' => ['name' => $user['name'], 'email' => $user['email']],
            'profile_errors' => [],
            'password_errors' => [],
            'preferences' => (new PreferenceModel(Flight::db()))->get((int) $user['id']),
            'preference_errors' => [],
        ], $overrides);

        page('profile/index', $data);
    }
}
