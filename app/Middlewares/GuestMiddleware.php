<?php
namespace App\Middlewares;

use App\Core\Auth;

/**
 * Guest-only Middleware (redirect if authenticated)
 */
class GuestMiddleware
{
    public function handle()
    {
        if (Auth::check()) {
            header('Location: ' . url('/dashboard'));
            exit;
        }
        return true;
    }
}
