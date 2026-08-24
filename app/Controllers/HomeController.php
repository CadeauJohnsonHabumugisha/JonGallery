<?php
namespace App\Controllers;

class HomeController
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $title = 'JonGellery - Home';
        include __DIR__ . '/../Views/home.php';
    }
}
