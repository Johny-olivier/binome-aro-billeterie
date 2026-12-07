<?php
namespace app\middlewares;

class SecurityHeadersMiddleware {
    public function before() {
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
    }
}