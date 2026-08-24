<?php
namespace App\Controllers;

use App\Services\MediaService;
use App\Services\UserService;

class UserController
{
    protected $mediaService;
    protected $userService;

    public function __construct()
    {
        $this->mediaService = new MediaService();
        $this->userService = new UserService();
    }

    protected function requireAuth()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        return $_SESSION['user_id'];
    }

    public function dashboard()
    {
        $userId = $this->requireAuth();
        include __DIR__ . '/../Views/user/dashboard.php';
    }

    public function showUpload()
    {
        $this->requireAuth();
        include __DIR__ . '/../Views/user/upload.php';
    }

    public function upload()
    {
        $userId = $this->requireAuth();
        $token = $_POST['_csrf'] ?? null;
        if (!\App\Core\Csrf::verify($token)) {
            $error = 'Invalid CSRF token';
            include __DIR__ . '/../Views/user/upload.php';
            return;
        }
        try {
            $id = $this->mediaService->storeUploadedFile($_FILES['media'], $userId, $_POST['title'] ?? null, $_POST['visibility'] ?? 'public');
            header('Location: /user/gallery');
            exit;
        } catch (\Exception $e) {
            $error = $e->getMessage();
            include __DIR__ . '/../Views/user/upload.php';
        }
    }

    public function myGallery()
    {
        $userId = $this->requireAuth();
        $pdo = \App\Core\DB::pdo();
        $stmt = $pdo->prepare('SELECT id, title, mime_type, storage_path, thumbnail_path, visibility, created_at FROM media WHERE owner_id = :owner_id ORDER BY created_at DESC');
        $stmt->execute(['owner_id' => $userId]);
        $items = $stmt->fetchAll();
        include __DIR__ . '/../Views/user/mygallery.php';
    }

    public function deleteMedia()
    {
        $userId = $this->requireAuth();
        if (!\App\Core\Csrf::verify($_POST['_csrf'] ?? null)) {
            http_response_code(403);
            echo 'Invalid CSRF token';
            return;
        }

        $mediaId = (int)($_POST['media_id'] ?? 0);
        $pdo = \App\Core\DB::pdo();
        $stmt = $pdo->prepare('SELECT storage_path, thumbnail_path FROM media WHERE id = :id AND owner_id = :owner_id LIMIT 1');
        $stmt->execute(['id' => $mediaId, 'owner_id' => $userId]);
        $media = $stmt->fetch();
        if (!$media) {
            http_response_code(404);
            echo 'Media not found';
            return;
        }

        $pdo->prepare('DELETE FROM media WHERE id = :id AND owner_id = :owner_id')->execute(['id' => $mediaId, 'owner_id' => $userId]);
        $mediaPath = __DIR__ . '/../../storage/media/' . basename($media['storage_path']);
        $thumbnailPath = __DIR__ . '/../../storage/thumbnails/' . basename($media['thumbnail_path'] ?? '');
        if (is_file($mediaPath)) unlink($mediaPath);
        if (!empty($media['thumbnail_path']) && is_file($thumbnailPath)) unlink($thumbnailPath);

        header('Location: /user/gallery');
        exit;
    }

    public function favorites()
    {
        $userId = $this->requireAuth();
        $pdo = \App\Core\DB::pdo();
        $stmt = $pdo->prepare('SELECT m.* FROM media m JOIN favorites f ON f.media_id = m.id WHERE f.user_id = :uid ORDER BY f.created_at DESC');
        $stmt->execute(['uid'=>$userId]);
        $items = $stmt->fetchAll();
        include __DIR__ . '/../Views/user/favorites.php';
    }
}
