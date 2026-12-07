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
        // 1. Vérifier si les données arrivent bien du formulaire
        $email = Flight::request()->data->email ?? null;
        $password = Flight::request()->data->password ?? null;
        
        if (!$email || !$password) {
            die("❌ ERREUR : Le formulaire n'envoie pas l'email ou le mot de passe. Vérifie les attributs 'name' dans ton HTML.");
        }

        // 2. Vérifier si l'utilisateur existe dans la base
        $userModel = new UserModel(Flight::db());
        $user = $userModel->findByEmail($email);

        if (!$user) {
            die("❌ ERREUR : Aucun utilisateur trouvé avec l'email : " . htmlspecialchars($email) . ". Vérifie l'orthographe dans la base SQLite.");
        }

        // 3. Vérifier le mot de passe
        // (Si tu as mis "1234 ers;" comme mot de passe pour jean@mail.com, tape EXACTEMENT ça)
        if (password_verify($password, $user['password'])) {
            
            // Si on arrive ici, c'est que le mot de passe est bon !
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            
            // Redirection vers le dashboard
            Flight::redirect('/admin/dashboard');
            
        } else {
            // Si le mot de passe ne correspond pas
            die("❌ ERREUR : Mot de passe incorrect pour " . htmlspecialchars($email) . ". <br>Hash attendu en base : " . $user['password']);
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