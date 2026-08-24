<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Services\UserService;

class ProfileController
{
    protected $users;

    public function __construct()
    {
        $this->users = new UserService();
    }

    protected function requireAuth()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: /login'); exit;
        }
        return $_SESSION['user_id'];
    }

    public function edit()
    {
        $userId = $this->requireAuth();
        $pdo = \App\Core\DB::pdo();
        $stmt = $pdo->prepare('SELECT id, name, email, created_at FROM users WHERE id = :id');
        $stmt->execute(['id'=>$userId]);
        $user = $stmt->fetch();
        include __DIR__ . '/../Views/user/profile.php';
    }

    public function update()
    {
        $userId = $this->requireAuth();
        $token = $_POST['_csrf'] ?? null;
        if (!Csrf::verify($token)) { $error = 'Invalid CSRF'; include __DIR__ . '/../Views/user/profile.php'; return; }
        $name = trim($_POST['name'] ?? '');
        $pdo = \App\Core\DB::pdo();
        $stmt = $pdo->prepare('UPDATE users SET name = :name, updated_at = NOW() WHERE id = :id');
        $stmt->execute(['name'=>$name,'id'=>$userId]);
        header('Location: /user/profile');
    }

    public function changePassword()
    {
        $userId = $this->requireAuth();
        $token = $_POST['_csrf'] ?? null;
        if ($token && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($token)) { $error = 'Invalid CSRF'; include __DIR__ . '/../Views/user/change_password.php'; return; }
            $current = $_POST['current_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $pdo = \App\Core\DB::pdo();
            $stmt = $pdo->prepare('SELECT password FROM users WHERE id = :id');
            $stmt->execute(['id'=>$userId]);
            $row = $stmt->fetch();
            if (!$row || !password_verify($current, $row['password'])) { $error = 'Current password incorrect'; include __DIR__ . '/../Views/user/change_password.php'; return; }
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET password = :p, updated_at = NOW() WHERE id = :id');
            $stmt->execute(['p'=>$hash,'id'=>$userId]);
            // invalidate session and force re-login
            session_regenerate_id(true);
            header('Location: /login');
            exit;
        }
        include __DIR__ . '/../Views/user/change_password.php';
    }
}
