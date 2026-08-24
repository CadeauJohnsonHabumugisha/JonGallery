<?php
namespace App\Services;

use App\Core\DB;

class UserService
{
    protected $db;

    public function __construct()
    {
        $this->db = DB::pdo();
    }

    public function register($data)
    {
        if (empty($data['email']) || empty($data['password'])) {
            return ['success' => false, 'error' => 'Email and password required'];
        }
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute(['email' => $data['email']]);
        if ($stmt->fetch()) {
            return ['success' => false, 'error' => 'Email already registered'];
        }
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password, created_at) VALUES (:name, :email, :password, NOW())');
        $stmt->execute(['name' => $data['name'], 'email' => $data['email'], 'password' => $hash]);
        return ['success' => true];
    }

    public function attemptLogin($email, $password)
    {
        $stmt = $this->db->prepare('SELECT id, password FROM users WHERE email = :email AND deleted_at IS NULL');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
