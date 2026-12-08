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
    }
}
