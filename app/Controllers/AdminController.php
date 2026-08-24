<?php
namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Core\DB;

class AdminController
{
    protected $db;
    public function __construct()
    {
        $this->db = DB::pdo();
    }

    public function dashboard()
    {
        AdminMiddleware::check();
        $totals = [];
        $totals['users'] = $this->db->query('SELECT COUNT(*) AS c FROM users')->fetch()['c'];
        $totals['media'] = $this->db->query('SELECT COUNT(*) AS c FROM media')->fetch()['c'];
        include __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function users()
    {
        AdminMiddleware::check();
        $q = $_GET['q'] ?? null;
        if ($q) {
            $stmt = $this->db->prepare("SELECT id, name, email, role, status, created_at FROM users WHERE email LIKE :q OR name LIKE :q ORDER BY created_at DESC");
            $stmt->execute(['q' => "%$q%"]);
        } else {
            $stmt = $this->db->query('SELECT id, name, email, role, status, created_at FROM users ORDER BY created_at DESC LIMIT 200');
        }
        $users = $stmt->fetchAll();
        include __DIR__ . '/../Views/admin/users.php';
    }

    public function userAction()
    {
        AdminMiddleware::check();
        $id = $_POST['user_id'] ?? null;
        $action = $_POST['action'] ?? null;
        if (!$id || !$action) { header('Location: /admin/users'); exit; }
        // Prevent self-destructive admin action
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!empty($_SESSION['user_id']) && $_SESSION['user_id'] == $id) {
            // Prevent admin changing their own role/status
            header('Location: /admin/users'); exit;
        }
        if ($action === 'suspend') {
            $this->db->prepare('UPDATE users SET status = "suspended" WHERE id = :id')->execute(['id'=>$id]);
        } elseif ($action === 'activate') {
            $this->db->prepare('UPDATE users SET status = "active" WHERE id = :id')->execute(['id'=>$id]);
        } elseif ($action === 'delete') {
            $this->db->prepare('DELETE FROM users WHERE id = :id')->execute(['id'=>$id]);
        }
        header('Location: /admin/users');
    }

    public function reports()
    {
        AdminMiddleware::check();
        $stmt = $this->db->query('SELECT r.*, m.title as media_title, u.email as reporter FROM reports r LEFT JOIN media m ON m.id = r.media_id LEFT JOIN users u ON u.id = r.user_id ORDER BY r.created_at DESC');
        $reports = $stmt->fetchAll();
        include __DIR__ . '/../Views/admin/reports.php';
    }

    public function media()
    {
        AdminMiddleware::check();
        $stmt = $this->db->query('SELECT m.*, u.email as uploader FROM media m JOIN users u ON u.id = m.owner_id ORDER BY m.created_at DESC LIMIT 500');
        $media = $stmt->fetchAll();
        include __DIR__ . '/../Views/admin/media.php';
    }

    public function moderate()
    {
        AdminMiddleware::check();
        $id = $_POST['media_id'] ?? null;
        $action = $_POST['action'] ?? null;
        if (!$id || !$action) { header('Location: /admin/media'); exit; }
        if ($action === 'approve') {
            $this->db->prepare('UPDATE media SET status = "approved" WHERE id = :id')->execute(['id'=>$id]);
        } elseif ($action === 'reject') {
            $this->db->prepare('UPDATE media SET status = "rejected" WHERE id = :id')->execute(['id'=>$id]);
        } elseif ($action === 'hide') {
            $this->db->prepare('UPDATE media SET visibility = "private" WHERE id = :id')->execute(['id'=>$id]);
        } elseif ($action === 'delete') {
            // soft delete
            $this->db->prepare('UPDATE media SET status = "deleted" WHERE id = :id')->execute(['id'=>$id]);
        }
        header('Location: /admin/media');
    }
}
