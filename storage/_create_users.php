<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$users = [
    ['name' => 'Admin User', 'email' => 'admin@example.com', 'role' => 'admin'],
    ['name' => 'Security User', 'email' => 'security@example.com', 'role' => 'security'],
    ['name' => 'Resident User', 'email' => 'resident@example.com', 'role' => 'resident'],
];

foreach ($users as $u) {
    User::updateOrCreate(
        ['email' => $u['email']],
        [
            'name' => $u['name'],
            'role' => $u['role'],
            'password' => Hash::make('password'),
        ]
    );
}

echo "OK" . PHP_EOL;
