<?php
require __DIR__ . '/../vendor/autoload.php';
use App\Core\DB;

echo "Running basic tests...\n";
try {
    $pdo = DB::pdo();
    echo "DB connection OK\n";
} catch (Exception $e) {
    echo "DB connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

// Test registration
$email = 'ci_test_' . time() . '@example.com';
$hash = password_hash('testpass', PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (name,email,password,created_at) VALUES (:n,:e,:p,NOW())');
$stmt->execute(['n'=>'CI Test','e'=>$email,'p'=>$hash]);
echo "Created test user: $email\n";

// Test fetch
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :e');
$stmt->execute(['e'=>$email]);
if ($stmt->fetch()) echo "User fetch OK\n"; else echo "User fetch failed\n";

// Cleanup
$pdo->prepare('DELETE FROM users WHERE email = :e')->execute(['e'=>$email]);
echo "Cleaned up test user\n";

// Check storage directories
if (is_dir(__DIR__ . '/../storage/media')) echo "Storage/media exists\n"; else echo "Storage/media missing\n";
if (is_dir(__DIR__ . '/../storage/thumbnails')) echo "Storage/thumbnails exists\n"; else echo "Storage/thumbnails missing\n";

echo "Tests complete.\n";

// Test creating a media metadata row (no file upload) to validate DB schema
try {
    $stmt = $pdo->prepare('INSERT INTO media (owner_id, filename, storage_path, mime_type, file_size, title, visibility, created_at) VALUES (:o,:f,:s,:m,:fs,:t,:v,NOW())');
    $stmt->execute(['o'=>1,'f'=>'test.jpg','s'=>'dummy.jpg','m'=>'image/jpeg','fs'=>1234,'t'=>'Test Image','v'=>'public']);
    echo "Inserted media row OK\n";
    $pdo->prepare('DELETE FROM media WHERE storage_path = :s')->execute(['s'=>'dummy.jpg']);
} catch (Exception $e) {
    echo "Media insert failed: " . $e->getMessage() . "\n";
}

