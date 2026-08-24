<?php
use PHPUnit\Framework\TestCase;
require __DIR__ . '/../vendor/autoload.php';

class DBTest extends TestCase
{
    public function testPdoConnection()
    {
        $pdo = App\Core\DB::pdo();
        $this->assertInstanceOf(PDO::class, $pdo);
    }
}
