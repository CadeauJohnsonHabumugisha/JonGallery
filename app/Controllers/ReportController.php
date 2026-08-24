<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Middleware\AuthMiddleware;
use App\Services\ReportService;

class ReportController
{
    protected $service;
    public function __construct()
    {
        $this->service = new ReportService();
    }

    public function create()
    {
        $token = $_POST['_csrf'] ?? null;
        if (!Csrf::verify($token)) { http_response_code(400); echo 'Invalid CSRF'; return; }
        $mediaId = $_POST['media_id'] ?? null;
        $reason = $_POST['reason'] ?? 'other';
        $details = $_POST['details'] ?? null;
        $userId = null;
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!empty($_SESSION['user_id'])) $userId = $_SESSION['user_id'];
        $this->service->create($mediaId, $userId, $reason, $details);
        header('Location: /');
    }
}
