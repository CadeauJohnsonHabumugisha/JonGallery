<?php
namespace App\Controllers;

use App\Services\UserService;

class AuthController
{
    protected $users;

    public function __construct()
    {
        $this->users = new UserService();
    }

    public function showLogin()
    {
        include __DIR__ . '/../Views/auth/login.php';
    }

    public function login()
    {
        $token = $_POST['_csrf'] ?? null;
        if (!\App\Core\Csrf::verify($token)) {
            $error = 'Invalid CSRF token';
            include __DIR__ . '/../Views/auth/login.php';
            return;
        }
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $user = $this->users->attemptLogin($email, $password);
        if ($user) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            // log activity
            $act = new \App\Services\ActivityService();
            $act->log($user['id'], 'login', json_encode(['ip'=>$_SERVER['REMOTE_ADDR'] ?? null]));
            header('Location: /user/dashboard');
            exit;
        }
        $error = 'Invalid credentials';
        include __DIR__ . '/../Views/auth/login.php';
    }

    public function showRegister()
    {
        include __DIR__ . '/../Views/auth/register.php';
    }

    public function register()
    {
        $token = $_POST['_csrf'] ?? null;
        if (!\App\Core\Csrf::verify($token)) {
            $error = 'Invalid CSRF token';
            include __DIR__ . '/../Views/auth/register.php';
            return;
        }
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL),
            'password' => $_POST['password'] ?? '',
        ];
        $result = $this->users->register($data);
        if ($result['success']) {
            header('Location: /login');
            exit;
        }
        $error = $result['error'] ?? 'Registration failed';
        include __DIR__ . '/../Views/auth/register.php';
    }

    public function logout()
    {
        session_start();
        $uid = $_SESSION['user_id'] ?? null;
        session_unset();
        session_destroy();
        if ($uid) {
            $act = new \App\Services\ActivityService();
            $act->log($uid, 'logout', json_encode(['ip'=>$_SERVER['REMOTE_ADDR'] ?? null]));
        }
        header('Location: /');
        exit;
    }
}
