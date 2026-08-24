<?php
namespace App\Core;

class Csrf
{
    public static function token()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function verify($token)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($token)) return false;
        return hash_equals($_SESSION['_csrf_token'] ?? '', $token);
    }
}
