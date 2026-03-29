<?php

use App\Models\User;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Verifying Seeder...\n";

$admin = User::where('email', 'admin@sekolah.id')->first();
$user = User::where('email', 'siswa@sekolah.id')->first();

if ($admin && $admin->role === 'admin') {
    echo "Admin Account: OK (Role: admin)\n";
} else {
    echo "Admin Account: MISSING or WRONG ROLE\n";
}

if ($user && $user->role === 'user') {
    echo "User Account: OK (Role: user)\n";
} else {
    echo "User Account: MISSING or WRONG ROLE\n";
}
