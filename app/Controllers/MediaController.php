<?php
namespace App\Controllers;

use App\Core\DB;

class MediaController
{
    protected $db;

    public function __construct()
    {
        $this->db = DB::pdo();
    }

    protected function findMediaById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM media WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function serve()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400); echo 'Bad request'; return;
        }
        $media = $this->findMediaById($id);
        if (!$media) {
            http_response_code(404); echo 'Not found'; return;
        }
        // check visibility
        if ($media['visibility'] !== 'public') {
            session_start();
            if (empty($_SESSION['user_id']) || $_SESSION['user_id'] != $media['owner_id']) {
                http_response_code(403); echo 'Forbidden'; return;
            }
        }
        $path = __DIR__ . '/../../storage/media/' . $media['storage_path'];
        if (!file_exists($path)) { http_response_code(404); echo 'File not found'; return; }
        header('Content-Type: ' . $media['mime_type']);
        header('Content-Length: ' . $media['file_size']);
        readfile($path);
    }

    public function thumbnail()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) { http_response_code(400); echo 'Bad request'; return; }
        $media = $this->findMediaById($id);
        if (!$media) { http_response_code(404); echo 'Not found'; return; }
        if (empty($media['thumbnail_path'])) { http_response_code(404); echo 'No thumb'; return; }
        if ($media['visibility'] !== 'public') {
            if (session_status() === PHP_SESSION_NONE) session_start();
            if (empty($_SESSION['user_id']) || $_SESSION['user_id'] != $media['owner_id']) {
                http_response_code(403); echo 'Forbidden'; return;
            }
        }
        $path = __DIR__ . '/../../storage/thumbnails/' . $media['thumbnail_path'];
        if (!file_exists($path)) { http_response_code(404); echo 'Not found'; return; }
        header('Content-Type: image/jpeg');
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }

    public function download()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) { http_response_code(400); echo 'Bad request'; return; }
        $media = $this->findMediaById($id);
        if (!$media) { http_response_code(404); echo 'Not found'; return; }
        if (!$media['downloads_allowed']) { http_response_code(403); echo 'Downloads not allowed'; return; }
        if ($media['visibility'] !== 'public') {
            session_start();
            if (empty($_SESSION['user_id']) || $_SESSION['user_id'] != $media['owner_id']) {
                http_response_code(403); echo 'Forbidden'; return;
            }
        }
        $path = __DIR__ . '/../../storage/media/' . $media['storage_path'];
        if (!file_exists($path)) { http_response_code(404); echo 'File not found'; return; }
        // record download
        $stmt = $this->db->prepare('INSERT INTO downloads (media_id, user_id, ip, created_at) VALUES (:media_id, :user_id, :ip, NOW())');
        session_start();
        $userId = $_SESSION['user_id'] ?? null;
        $stmt->execute(['media_id' => $id, 'user_id' => $userId, 'ip' => $_SERVER['REMOTE_ADDR'] ?? null]);
        try {
            $act = new \App\Services\ActivityService();
            $act->log($userId, 'download', json_encode(['media_id'=>$id]));
        } catch (\Exception $e) {}
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($media['filename']) . '"');
        header('Content-Length: ' . $media['file_size']);
        readfile($path);
    }
}
