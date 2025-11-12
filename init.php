<?php
use Illuminate\Support\Facades\Artisan;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$pdo = new PDO("mysql:host=127.0.0.1", "root", "");
$db = "quanly_sach";
$pdo->exec("DROP DATABASE IF EXISTS $db");
$pdo->exec("CREATE DATABASE $db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "✅ Database '$db' đã reset.\n";

$kernel->call('migrate:fresh --seed');
echo "✅ Đã migrate + seed User & Book thành công!\n";
