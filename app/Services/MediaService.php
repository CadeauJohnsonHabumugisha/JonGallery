<?php
namespace App\Services;

use App\Core\DB;

class MediaService
{
    protected $db;
    protected $uploadDir;
    protected $thumbDir;

    public function __construct()
    {
        $this->db = DB::pdo();
        $this->uploadDir = __DIR__ . '/../../' . (getenv('UPLOAD_DIR') ?: 'storage/media');
        $this->thumbDir = __DIR__ . '/../../' . (getenv('THUMB_DIR') ?: 'storage/thumbnails');
        if (!is_dir($this->uploadDir)) mkdir($this->uploadDir, 0755, true);
        if (!is_dir($this->thumbDir)) mkdir($this->thumbDir, 0755, true);
    }

    public function storeUploadedFile($file, $ownerId, $title = null, $visibility = 'public')
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new \RuntimeException('Invalid file parameters.');
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Upload error code: ' . $file['error']);
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif','video/mp4'=>'mp4','video/webm'=>'webm'];
        if (!isset($allowed[$mime])) {
            throw new \RuntimeException('Unsupported file type.');
        }
        $ext = $allowed[$mime];
        $basename = bin2hex(random_bytes(16)) . '.' . $ext;
        $target = $this->uploadDir . '/' . $basename;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new \RuntimeException('Failed to move uploaded file.');
        }
        // generate thumbnail for images
        $thumbnail = null;
        if (strpos($mime, 'image/') === 0) {
            try {
                $thumbnail = $this->createThumbnail($target, $basename, 300, 300);
            } catch (\Exception $e) {
                // log but do not fail upload
            }
        }
        $stmt = $this->db->prepare('INSERT INTO media (owner_id, filename, storage_path, mime_type, file_size, title, visibility, created_at) VALUES (:owner_id, :filename, :storage_path, :mime_type, :file_size, :title, :visibility, NOW())');
        $stmt->execute([
            'owner_id' => $ownerId,
            'filename' => $file['name'],
            'storage_path' => $basename,
            'mime_type' => $mime,
            'file_size' => $file['size'],
            'title' => $title ?: $file['name'],
            'visibility' => $visibility
        ]);
        $mediaId = $this->db->lastInsertId();
        if ($thumbnail) {
            $stmt = $this->db->prepare('UPDATE media SET thumbnail_path = :thumb WHERE id = :id');
            $stmt->execute(['thumb' => $thumbnail, 'id' => $mediaId]);
        }
        // record activity
        try {
            $act = new \App\Services\ActivityService();
            $act->log($ownerId, 'upload', json_encode(['media_id'=>$mediaId,'mime'=>$mime]));
        } catch (\Exception $e) {}
        return $mediaId;
    }

    protected function createThumbnail($path, $basename, $maxW = 300, $maxH = 300)
    {
        $info = getimagesize($path);
        if (!$info) throw new \RuntimeException('Invalid image for thumbnail');
        $w = $info[0]; $h = $info[1];
        $mime = $info['mime'];
        $src = null;
        switch ($mime) {
            case 'image/jpeg': $src = imagecreatefromjpeg($path); break;
            case 'image/png': $src = imagecreatefrompng($path); break;
            case 'image/webp': $src = imagecreatefromwebp($path); break;
            case 'image/gif': $src = imagecreatefromgif($path); break;
            default: throw new \RuntimeException('Unsupported image type for thumbnail');
        }
        $ratio = min($maxW / $w, $maxH / $h);
        $tw = (int)($w * $ratio);
        $th = (int)($h * $ratio);
        $dst = imagecreatetruecolor($tw, $th);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255,255,255));
        imagecopyresampled($dst, $src, 0,0,0,0, $tw, $th, $w, $h);
        $thumbName = 'thumb_' . $basename . '.jpg';
        $thumbPath = $this->thumbDir . '/' . $thumbName;
        imagejpeg($dst, $thumbPath, 85);
        imagedestroy($src);
        imagedestroy($dst);
        return $thumbName;
    }
}
