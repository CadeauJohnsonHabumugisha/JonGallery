<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Core\App;
use App\Core\Env;

Env::load(__DIR__ . '/../.env');

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');
header('Permissions-Policy: geolocation=(), microphone=()');

(new App())->run();
