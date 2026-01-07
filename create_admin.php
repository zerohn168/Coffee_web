<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Hash;
use App\Models\User;

// Tạo/cập nhật admin với password đơn giản
$admin = User::updateOrCreate(
    ['email' => 'admin@meoden.com'],
    [
        'name' => 'Admin',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]
);

echo "✓ Tài khoản admin đã sẵn sàng!\n";
echo "Email: admin@meoden.com\n";
echo "Password: admin123\n";
