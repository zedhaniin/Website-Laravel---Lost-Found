<?php

use App\Models\User;
use App\Models\Report;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Testing Database Setup...\n";
    
    // Create User
    $user = User::create([
        'name' => 'Test Admin',
        'email' => 'admin_test_' . time() . '@test.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);
    
    echo "User created: " . $user->name . " (Role: " . $user->role . ")\n";
    
    // Create Report
    $report = $user->reports()->create([
        'location' => 'Lab Komputer',
        'description' => 'PC Rusak',
        'image_path' => 'uploads/test.jpg',
        'status' => 'pending'
    ]);
    
    echo "Report created: " . $report->description . " (Status: " . $report->status . ")\n";
    echo "\nVERIFICATION SUCCESSFUL";

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
