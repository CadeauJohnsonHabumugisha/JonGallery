<?php
namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Core\DB;

class CategoryController
{
    protected $db;
    public function __construct()
    {
        $this->db = DB::pdo();
    }

    public function index()
    {
        AdminMiddleware::check();
        $stmt = $this->db->query('SELECT * FROM categories ORDER BY id DESC');
        $cats = $stmt->fetchAll();
        include __DIR__ . '/../Views/admin/categories.php';
    }

    public function create()
    {
        AdminMiddleware::check();
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '') ?: strtolower(preg_replace('/[^a-z0-9]+/','-', $name));
        $desc = $_POST['description'] ?? null;
        if ($name) {
            $stmt = $this->db->prepare('INSERT INTO categories (name, slug, description, active, created_at) VALUES (:n,:s,:d,1,NOW())');
            $stmt->execute(['n'=>$name,'s'=>$slug,'d'=>$desc]);
        }
        header('Location: /admin/categories');
    }

    public function delete()
    {
        AdminMiddleware::check();
        $id = $_POST['id'] ?? null;
        if ($id) $this->db->prepare('DELETE FROM categories WHERE id = :id')->execute(['id'=>$id]);
        header('Location: /admin/categories');
    }
}
