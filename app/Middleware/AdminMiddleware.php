<?php
namespace App\Middleware;

use App\Core\DB;

class AdminMiddleware
{
    public static function check()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $pdo = DB::pdo();
        $stmt = $pdo->prepare('SELECT role FROM users WHERE id = :id');
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $row = $stmt->fetch();
        if (!$row || $row['role'] !== 'admin') {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }
}
