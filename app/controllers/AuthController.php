<?php
namespace app\controllers;

use flight\Engine;
use Flight;
use app\models\UserModel;

class AuthController {
    protected Engine $app;

    public function __construct($app) {
        $this->app = $app;
    }

    public function loginForm() {
        Flight::render('auth/login', ['error' => null]);
    }

    public function login() {
        $email = Flight::request()->data->email;
        $password = Flight::request()->data->password;
        
        $userModel = new UserModel(Flight::db());
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            
            // --- REDIRECTION SELON LE RÔLE ---
            if (in_array($user['role'], ['gestionnaire', 'administrateur'])) {
                // Gestionnaires et admins → Dashboard
                Flight::redirect('/admin/dashboard');
            } else {
                // Utilisateurs normaux (serveurs) → Liste des clients
                Flight::redirect('/admin/customers');
            }
            
        } else {
            Flight::render('auth/login', ['error' => 'Identifiants incorrects']);
        }
    }

    public function registerForm() {
        Flight::render('auth/register', ['error' => null]);
    }

    public function register() {
        $email = Flight::request()->data->email;
        $password = Flight::request()->data->password;
        
        $userModel = new UserModel(Flight::db());
        
        if ($userModel->findByEmail($email)) {
            Flight::render('auth/register', ['error' => 'Cet email est déjà utilisé.']);
            return;
        }

        if ($userModel->create($email, $password)) {
            Flight::redirect('/login');
        } else {
            Flight::render('auth/register', ['error' => 'Erreur lors de la création.']);
        }
    }

    public function logout() {
        session_destroy();
        Flight::redirect('/login');
    }
}