<?php

/**
 * Global helper functions
 */

if (!function_exists('config')) {
    function config($key, $default = null)
    {
        static $config = null;
        if ($config === null) {
            $config = require __DIR__ . '/../../config.php';
        }

        $keys = explode('.', $key);
        $value = $config;

        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }

        return $value;
    }
}

if (!function_exists('env')) {
    function env($key, $default = null)
    {
        return $_ENV[$key] ?? $default;
    }
}

if (!function_exists('url')) {
    function url($path = '')
    {
        $baseUrl = rtrim(config('app.url', 'http://localhost'), '/');
        return $baseUrl . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset($path)
    {
        return url('/assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('redirect')) {
    function redirect($path)
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('back')) {
    function back()
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        header('Location: ' . $referer);
        exit;
    }
}

if (!function_exists('esc')) {
    function esc($string)
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('old')) {
    function old($key, $default = '')
    {
        return $_SESSION['old'][$key] ?? $default;
    }
}

if (!function_exists('error')) {
    function error($key)
    {
        return $_SESSION['errors'][$key][0] ?? null;
    }
}

if (!function_exists('hasError')) {
    function hasError($key)
    {
        return isset($_SESSION['errors'][$key]);
    }
}

if (!function_exists('flash')) {
    function flash($key, $message = null)
    {
        if ($message === null) {
            $value = $_SESSION['flash'][$key] ?? null;
            unset($_SESSION['flash'][$key]);
            return $value;
        }

        $_SESSION['flash'][$key] = $message;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field()
    {
        $token = \App\Middlewares\CsrfMiddleware::getToken();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token()
    {
        return \App\Middlewares\CsrfMiddleware::getToken();
    }
}

if (!function_exists('__')) {
    function __($key, $replace = [])
    {
        static $translations = null;
        static $locale = null;

        if ($locale === null) {
            $locale = $_SESSION['locale'] ?? config('app.locale', 'tr');
        }

        if ($translations === null || $_SESSION['locale'] !== $locale) {
            $locale = $_SESSION['locale'] ?? config('app.locale', 'tr');
            $langFile = __DIR__ . '/../../lang/' . $locale . '.json';

            if (file_exists($langFile)) {
                $translations = json_decode(file_get_contents($langFile), true);
            } else {
                $translations = [];
            }
        }

        $keys = explode('.', $key);
        $value = $translations;

        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $key;
            }
            $value = $value[$k];
        }

        foreach ($replace as $search => $replaceWith) {
            $value = str_replace(':' . $search, $replaceWith, $value);
        }

        return $value;
    }
}

if (!function_exists('setLocale')) {
    function setLocale($locale)
    {
        $_SESSION['locale'] = $locale;
    }
}

if (!function_exists('currentLocale')) {
    function currentLocale()
    {
        return $_SESSION['locale'] ?? config('app.locale', 'tr');
    }
}

if (!function_exists('formatPrice')) {
    function formatPrice($amount, $currency = 'TRY')
    {
        $symbols = [
            'TRY' => '₺',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£'
        ];

        $symbol = $symbols[$currency] ?? $currency;
        $formatted = number_format($amount, 0, ',', '.');

        return $formatted . ' ' . $symbol;
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date, $format = 'd.m.Y')
    {
        return date($format, strtotime($date));
    }
}

if (!function_exists('formatDateTime')) {
    function formatDateTime($date, $format = 'd.m.Y H:i')
    {
        return date($format, strtotime($date));
    }
}

if (!function_exists('timeAgo')) {
    function timeAgo($datetime)
    {
        $timestamp = strtotime($datetime);
        $difference = time() - $timestamp;

        if ($difference < 60) {
            return __('time.seconds_ago');
        } elseif ($difference < 3600) {
            $minutes = floor($difference / 60);
            return $minutes . ' ' . __('time.minutes_ago');
        } elseif ($difference < 86400) {
            $hours = floor($difference / 3600);
            return $hours . ' ' . __('time.hours_ago');
        } elseif ($difference < 604800) {
            $days = floor($difference / 86400);
            return $days . ' ' . __('time.days_ago');
        } else {
            return formatDate($datetime);
        }
    }
}

if (!function_exists('slugify')) {
    function slugify($text)
    {
        $text = mb_strtolower($text, 'UTF-8');

        $replacements = [
            'ş' => 's', 'Ş' => 's',
            'ı' => 'i', 'İ' => 'i',
            'ğ' => 'g', 'Ğ' => 'g',
            'ü' => 'u', 'Ü' => 'u',
            'ö' => 'o', 'Ö' => 'o',
            'ç' => 'c', 'Ç' => 'c',
        ];

        $text = strtr($text, $replacements);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        $text = trim($text, '-');

        return $text;
}
}

if (!function_exists('truncate')) {
    function truncate($text, $length = 100, $suffix = '...')
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        return mb_substr($text, 0, $length) . $suffix;
    }
}

if (!function_exists('auth')) {
    function auth()
    {
        return \App\Core\Auth::user();
    }
}

if (!function_exists('isAuth')) {
    function isAuth()
    {
        return \App\Core\Auth::check();
    }
}

if (!function_exists('isAdmin')) {
    function isAdmin()
    {
        return \App\Core\Auth::isAdmin();
    }
}

if (!function_exists('dd')) {
    function dd(...$vars)
    {
        foreach ($vars as $var) {
            echo '<pre>';
            var_dump($var);
            echo '</pre>';
        }
        die();
    }
}

if (!function_exists('logger')) {
    function logger($message, $level = 'info')
    {
        $logDir = __DIR__ . '/../../storage/logs/';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $logFile = $logDir . 'app.log';
        $timestamp = date('Y-m-d H:i:s');
        $log = "[{$timestamp}] [{$level}] {$message}" . PHP_EOL;

        file_put_contents($logFile, $log, FILE_APPEND);
    }
}

if (!function_exists('uploadPath')) {
    function uploadPath($path = '')
    {
        return __DIR__ . '/../../public/assets/uploads/' . ltrim($path, '/');
    }
}

if (!function_exists('storagePath')) {
    function storagePath($path = '')
    {
        return __DIR__ . '/../../storage/' . ltrim($path, '/');
    }
}

if (!function_exists('publicPath')) {
    function publicPath($path = '')
    {
        return __DIR__ . '/../../public/' . ltrim($path, '/');
    }
}

// Clear old input and errors after first access
if (isset($_SESSION['old'])) {
    unset($_SESSION['old']);
}
if (isset($_SESSION['errors'])) {
    unset($_SESSION['errors']);
}
