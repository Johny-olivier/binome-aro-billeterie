<?php

namespace app\middlewares;

use Flight;

class AuthMiddleware
{
    public function before(): void
    {
        if (empty($_SESSION['user_id'])) {
            flash('error', 'Veuillez vous connecter pour accéder à cette page.');
            Flight::redirect('/login');
            exit;
        }

        $config = Flight::get('session_config');
        $idleLimit = (int) ($config['duree_inactivite'] ?? 1800);
        $maxLimit = (int) ($config['duree_maximale'] ?? 28800);
        $now = time();

        $expired = false;
        if (!empty($_SESSION['last_activity']) && $now - (int) $_SESSION['last_activity'] > $idleLimit) {
            $expired = true;
        }
        if (!empty($_SESSION['login_time']) && $now - (int) $_SESSION['login_time'] > $maxLimit) {
            $expired = true;
        }

        if ($expired) {
            $_SESSION = [];
            session_regenerate_id(true);
            flash('error', 'Votre session a expiré. Reconnectez-vous pour continuer.');
            Flight::redirect('/login');
            exit;
        }

        $_SESSION['last_activity'] = $now;

        // Tant que l'adresse n'est pas vérifiée, seul le profil et la page de vérification sont accessibles.
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
        $allowed = [$path === '/admin/profile' || str_starts_with($path, '/admin/profile/')
            || str_starts_with($path, '/admin/verification-email')];
        if (empty($_SESSION['email_verified_at']) && !$allowed[0]) {
            flash('error', 'Vérifiez votre adresse e-mail pour accéder à cette page.');
            Flight::redirect('/admin/verification-email');
            exit;
        }
    }
}
