<?php
namespace App\Services;

use App\Core\DB;

class FavoriteService
{
    protected $db;
    public function __construct()
    {
        $this->db = DB::pdo();
    }

    public function add($userId, $mediaId)
    {
        $stmt = $this->db->prepare('INSERT IGNORE INTO favorites (user_id, media_id) VALUES (:u, :m)');
        $stmt->execute(['u'=>$userId,'m'=>$mediaId]);
    }

    public function remove($userId, $mediaId)
    {
        $stmt = $this->db->prepare('DELETE FROM favorites WHERE user_id = :u AND media_id = :m');
        $stmt->execute(['u'=>$userId,'m'=>$mediaId]);
    }
}
