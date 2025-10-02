<?php
namespace App\Middlewares;

use App\Core\Auth;

/**
 * Admin-only Middleware
 */
class AdminMiddleware
{
    public function handle()
    {
        if (!Auth::check() || !Auth::isAdmin()) {
            http_response_code(403);
            die('Access denied');
        }
        return true;
    }
}
