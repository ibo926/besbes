<?php
namespace App\Middlewares;

/**
 * CSRF Protection Middleware
 */
class CsrfMiddleware
{
    public function handle()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            $sessionToken = $_SESSION['csrf_token'] ?? '';

            if (!hash_equals($sessionToken, $token)) {
                http_response_code(403);
                die('CSRF token mismatch');
            }
        }

        return true;
    }

    public static function generateToken()
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function getToken()
    {
        return $_SESSION['csrf_token'] ?? self::generateToken();
    }
}
