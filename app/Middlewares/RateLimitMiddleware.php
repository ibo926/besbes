<?php
namespace App\Middlewares;

/**
 * Rate Limiting Middleware
 */
class RateLimitMiddleware
{
    private $maxAttempts = 10;
    private $decayMinutes = 1;

    public function handle()
    {
        $key = $this->resolveRequestSignature();
        $attempts = $this->attempts($key);

        if ($attempts >= $this->maxAttempts) {
            http_response_code(429);
            die('Too many requests. Please try again later.');
        }

        $this->hit($key);
        return true;
    }

    private function resolveRequestSignature()
    {
        return md5($_SERVER['REMOTE_ADDR'] . '|' . $_SERVER['REQUEST_URI']);
    }

    private function attempts($key)
    {
        return (int)($_SESSION['rate_limit'][$key]['attempts'] ?? 0);
    }

    private function hit($key)
    {
        $now = time();
        if (!isset($_SESSION['rate_limit'][$key])) {
            $_SESSION['rate_limit'][$key] = [
                'attempts' => 0,
                'reset_at' => $now + ($this->decayMinutes * 60)
            ];
        }

        // Reset if expired
        if ($_SESSION['rate_limit'][$key]['reset_at'] < $now) {
            $_SESSION['rate_limit'][$key] = [
                'attempts' => 0,
                'reset_at' => $now + ($this->decayMinutes * 60)
            ];
        }

        $_SESSION['rate_limit'][$key]['attempts']++;
    }
}
