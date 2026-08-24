<?php
use PHPUnit\Framework\TestCase;

require __DIR__ . '/../vendor/autoload.php';

class AuthTest extends TestCase
{
    public function testPasswordHashAndVerify()
    {
        $pw = 'secret123';
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $this->assertTrue(password_verify($pw, $hash));
    }
}
