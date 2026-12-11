<?php

namespace app\controllers;

use app\models\TokenModel;
use app\models\UserModel;
use flight\Engine;
use Flight;

class AdminUserController
{
    protected Engine $app;

    private const ROLES = ['utilisateur', 'gestionnaire', 'administrateur'];

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        require_admin();
        $model = new UserModel(Flight::db());

        page('users/list', [
            'page_title' => 'Comptes',
            'active' => 'users',
            'breadcrumbs' => [['label' => 'Comptes']],
            'utilisateurs' => $model->all(),
            'roles' => self::ROLES,
            'current_id' => (int) current_user()['id'],
        ]);
    }

    public function create(): void
    {
        require_admin();
        page('users/form', [
            'page_title' => 'Nouveau compte',
            'active' => 'users',
            'breadcrumbs' => [
                ['label' => 'Comptes', 'url' => '/admin/users'],
                ['label' => 'Nouveau compte'],
            ],
            'values' => ['name' => '', 'email' => '', 'role' => 'utilisateur'],
            'errors' => [],
            'roles' => self::ROLES,
        ]);
    }

    public function store(): void
    {
        require_admin();
        csrf_check();

        $values = [
            'name' => post_string('name'),
            'email' => post_string('email'),
            'role' => post_string('role'),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

        $length = mb_strlen($values['name']);
        if ($length < 2 || $length > 80) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 80 caractères.';
        }
        if ($values['email'] === '' || !is_valid_email($values['email'])) {
            $errors['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if (!in_array($values['role'], self::ROLES, true)) {
            $errors['role'] = 'Choisissez un rôle valide.';
        }

        $model = new UserModel(Flight::db());
        if (!isset($errors['email']) && $model->emailExists($values['email'])) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($errors !== []) {
            Flight::response()->status(422);
            page('users/form', [
                'page_title' => 'Nouveau compte',
                'active' => 'users',
                'breadcrumbs' => [
                    ['label' => 'Comptes', 'url' => '/admin/users'],
                    ['label' => 'Nouveau compte'],
                ],
                'values' => $values,
                'errors' => $errors,
                'roles' => self::ROLES,
            ]);
            return;
        }

        $id = $model->create($values['name'], $values['email'], $password, $values['role']);
        $model->createPreferenceRow($id);
        $token = (new TokenModel(Flight::db(), 'verification'))->create($id, 1440);
        $host = trim((string) ($_SERVER['HTTP_HOST'] ?? 'localhost:8000'));
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        send_simulated_email($values['email'], 'Vérifiez votre adresse e-mail Gargotte', $scheme . '://' . $host . '/verify-email?token=' . $token);
        audit('user_created', 'user', $id, 'Compte créé avec le rôle ' . role_label($values['role']) . '.');
        flash('success', 'Le compte de « ' . $values['name'] . ' » a été créé.');
        Flight::redirect('/admin/users');
    }

    public function updateRole($id): void
    {
        require_admin();
        csrf_check();

        $model = new UserModel(Flight::db());
        $user = $model->findById((int) $id);
        if ($user === null) {
            Flight::response()->status(404);
            page('errors/404', [
                'page_title' => 'Compte introuvable',
                'message' => 'Ce compte n’existe pas.',
            ]);
            return;
        }

        $role = post_string('role');
        if ((int) $id === (int) current_user()['id']) {
            flash('error', 'Vous ne pouvez pas modifier votre propre rôle.');
            Flight::redirect('/admin/users');
            return;
        }
        if (!in_array($role, self::ROLES, true)) {
            flash('error', 'Ce rôle n’est pas valide.');
            Flight::redirect('/admin/users');
            return;
        }

        $model->updateRole((int) $id, $role);
        audit('role_changed', 'user', (int) $id, 'Rôle : ' . role_label($user['role']) . ' → ' . role_label($role) . '.');
        flash('success', 'Le rôle de « ' . $user['name'] . ' » est maintenant : ' . role_label($role) . '.');
        Flight::redirect('/admin/users');
    }
}
