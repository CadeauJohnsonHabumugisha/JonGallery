<?php
require __DIR__ . '/../vendor/autoload.php';
use App\Core\DB;

$pdo = DB::pdo();
$migrations = glob(__DIR__ . '/../database/migrations/*.sql');
foreach ($migrations as $file) {
    echo "Running $file\n";
    $sql = file_get_contents($file);
    $pdo->exec($sql);
}
echo "Migrations complete\n";
