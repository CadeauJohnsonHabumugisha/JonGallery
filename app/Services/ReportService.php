<?php
namespace App\Services;

use App\Core\DB;

class ReportService
{
    protected $db;
    public function __construct()
    {
        $this->db = DB::pdo();
    }

    public function create($mediaId, $userId, $reason, $details = null)
    {
        $stmt = $this->db->prepare('INSERT INTO reports (media_id, user_id, reason, details, status, created_at) VALUES (:m, :u, :r, :d, :s, NOW())');
        $stmt->execute(['m'=>$mediaId,'u'=>$userId,'r'=>$reason,'d'=>$details,'s'=>'open']);
    }
}
