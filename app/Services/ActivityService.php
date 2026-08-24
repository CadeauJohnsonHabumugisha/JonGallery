<?php
namespace App\Services;

use App\Core\DB;

class ActivityService
{
    protected $db;
    public function __construct()
    {
        $this->db = DB::pdo();
    }

    public function log($userId, $event, $meta = null)
    {
        $stmt = $this->db->prepare('INSERT INTO activity_logs (user_id, event, meta, created_at) VALUES (:u, :e, :m, NOW())');
        $stmt->execute(['u'=>$userId,'e'=>$event,'m'=>$meta]);
    }
}
