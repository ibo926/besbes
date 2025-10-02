<?php
namespace App\Core;

use App\Models\User;

/**
 * Authentication management
 */
class Auth
{
    private static $user = null;

    public static function attempt($email, $password)
    {
        $userModel = new User();
        $user = $userModel->whereOne('email = ?', [$email]);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        self::login($user);
        return true;
    }

    public static function login($user)
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        self::$user = $user;

        // Regenerate session ID for security
        session_regenerate_id(true);
    }

    public static function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_role']);
        self::$user = null;
        session_destroy();
    }

    public static function check()
    {
        return isset($_SESSION['user_id']);
    }

    public static function user()
    {
        if (self::$user === null && self::check()) {
            $userModel = new User();
            self::$user = $userModel->find($_SESSION['user_id']);
        }
        return self::$user;
    }

    public static function id()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function hasRole($role)
    {
        if (!self::check()) {
            return false;
        }

        $user = self::user();
        if (is_array($role)) {
            return in_array($user['role'], $role);
        }
        return $user['role'] === $role;
    }

    public static function isAdmin()
    {
        return self::hasRole('admin');
    }

    public static function isAgency()
    {
        return self::hasRole(['admin', 'agency']);
    }

    public static function isAgent()
    {
        return self::hasRole(['admin', 'agency', 'agent']);
    }

    public static function hashPassword($password)
    {
        return password_hash($password, PASSWORD_ARGON2ID);
    }
}
