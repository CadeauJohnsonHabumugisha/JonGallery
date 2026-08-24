<?php
namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Core\DB;

class TagController
{
    protected $db;
    public function __construct()
    {
        $this->db = DB::pdo();
    }

    public function index()
    {
        AdminMiddleware::check();
        $stmt = $this->db->query('SELECT * FROM tags ORDER BY name ASC');
        $tags = $stmt->fetchAll();
        include __DIR__ . '/../Views/admin/tags.php';
    }

    public function create()
    {
        AdminMiddleware::check();
        $name = trim($_POST['name'] ?? '');
        if ($name) {
            $stmt = $this->db->prepare('INSERT IGNORE INTO tags (name) VALUES (:n)');
            $stmt->execute(['n'=>$name]);
        }
        header('Location: /admin/tags');
    }

    public function delete()
    {
        AdminMiddleware::check();
        $id = $_POST['id'] ?? null;
        if ($id) $this->db->prepare('DELETE FROM tags WHERE id = :id')->execute(['id'=>$id]);
        header('Location: /admin/tags');
    }
}
