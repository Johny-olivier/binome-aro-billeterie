<?php
namespace app\middlewares;

use Flight;

class AuthMiddleware {
    public function before() {
        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
            exit;
        }
    }
}