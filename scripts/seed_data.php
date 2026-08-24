<?php
require __DIR__ . '/../vendor/autoload.php';
use App\Core\DB;

$pdo = DB::pdo();

// categories
$categories = ['Nature', 'People', 'Architecture'];
$stmt = $pdo->prepare('INSERT IGNORE INTO categories (name, slug, description) VALUES (:name, :slug, :description)');
foreach ($categories as $c) {
    $slug = strtolower(preg_replace('/[^a-z0-9]+/','-', $c));
    $stmt->execute(['name'=>$c,'slug'=>$slug,'description'=>'Sample category']);
}

// sample users
$uStmt = $pdo->prepare('INSERT IGNORE INTO users (name,email,password,role,created_at) VALUES (:name,:email,:password,:role,NOW())');
$hash = password_hash('password123', PASSWORD_DEFAULT);
$uStmt->execute(['name'=>'Test User','email'=>'user@example.com','password'=>$hash,'role'=>'user']);

echo "Seeded categories and test user (user@example.com / password123)\n";
