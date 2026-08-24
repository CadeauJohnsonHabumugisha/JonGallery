<?php
require __DIR__ . '/../vendor/autoload.php';
use App\Core\DB;

$pdo = DB::pdo();
// create initial admin account if not exists
$email = getenv('ADMIN_EMAIL') ?: 'admin@example.com';
$password = getenv('ADMIN_PASSWORD') ?: null;
if (!$password) {
    echo "Please set ADMIN_PASSWORD in your .env to create an admin.\n";
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
$stmt->execute(['email' => $email]);
if ($stmt->fetch()) {
    echo "Admin already exists.\n";
} else {
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, created_at) VALUES (:name, :email, :password, :role, NOW())');
    $stmt->execute(['name' => 'Administrator', 'email' => $email, 'password' => $hash, 'role' => 'admin']);
    echo "Admin created: $email\n";
}
