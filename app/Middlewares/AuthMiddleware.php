<?php
namespace App\Middlewares;

use App\Core\Auth;

/**
 * Authentication Middleware
 */
class AuthMiddleware
{
    public function handle()
    {
        if (!Auth::check()) {
            header('Location: ' . url('/login'));
            exit;
        }
        return true;
    }
}
