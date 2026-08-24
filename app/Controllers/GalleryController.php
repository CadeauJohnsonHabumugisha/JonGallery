<?php
namespace App\Controllers;

class GalleryController
{
    public function index()
    {
        // Search and filtering with pagination
        $q = $_GET['q'] ?? null;
        $type = $_GET['type'] ?? null;
        $sort = $_GET['sort'] ?? 'newest';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $pdo = \App\Core\DB::pdo();
        $baseSql = "FROM media WHERE visibility='public' AND status='approved'";
        $params = [];
        if ($q) {
            $baseSql .= " AND (title LIKE :q OR description LIKE :q)";
            $params['q'] = "%$q%";
        }
        if ($type === 'image') $baseSql .= " AND mime_type LIKE 'image/%'";
        if ($type === 'video') $baseSql .= " AND mime_type LIKE 'video/%'";

        $countStmt = $pdo->prepare('SELECT COUNT(*) as c ' . $baseSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetch()['c'];

        $order = 'created_at DESC';
        if ($sort === 'oldest') $order = 'created_at ASC';
        if ($sort === 'most_downloaded') $order = 'file_size DESC';

        $sql = "SELECT id, title, mime_type, storage_path, thumbnail_path " . $baseSql . " ORDER BY " . $order . " LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue(':' . $k, $v);
        $stmt->bindValue(':limit', (int)$perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();

        $totalPages = (int)ceil($total / $perPage);
        include __DIR__ . '/../Views/gallery/index.php';
    }

    public function show()
    {
        $id = $_GET['show'] ?? null;
        if (!$id) { http_response_code(400); echo 'Bad request'; return; }
        $pdo = \App\Core\DB::pdo();
        $stmt = $pdo->prepare('SELECT m.*, u.name as uploader FROM media m JOIN users u ON u.id = m.owner_id WHERE m.id = :id LIMIT 1');
        $stmt->execute(['id'=>$id]);
        $media = $stmt->fetch();
        if (!$media) { http_response_code(404); echo 'Not found'; return; }
        include __DIR__ . '/../Views/gallery/show.php';
    }
}
