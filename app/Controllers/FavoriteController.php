<?php
namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\FavoriteService;

class FavoriteController
{
    protected $fav;
    public function __construct()
    {
        $this->fav = new FavoriteService();
    }

    public function add()
    {
        $userId = AuthMiddleware::check();
        $token = $_POST['_csrf'] ?? null;
        if (!\App\Core\Csrf::verify($token)) { http_response_code(400); echo 'Invalid CSRF'; return; }
        $id = $_POST['media_id'] ?? null;
        if (!$id) { http_response_code(400); echo 'Bad request'; return; }
        $this->fav->add($userId, $id);
        header('Location: /media?show=' . $id);
    }

    public function remove()
    {
        $userId = AuthMiddleware::check();
        $token = $_POST['_csrf'] ?? null;
        if (!\App\Core\Csrf::verify($token)) { http_response_code(400); echo 'Invalid CSRF'; return; }
        $id = $_POST['media_id'] ?? null;
        if (!$id) { http_response_code(400); echo 'Bad request'; return; }
        $this->fav->remove($userId, $id);
        header('Location: /media?show=' . $id);
    }
}
