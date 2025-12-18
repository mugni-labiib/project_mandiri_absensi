<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Application;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Test data
echo "Testing Admin Dashboard\n";
echo "===================\n";

// Check if there are admin users
$adminUsers = \App\Models\User::where('is_admin', true)->get();
echo "Admin users found: " . $adminUsers->count() . "\n";

foreach ($adminUsers as $user) {
    echo "- " . $user->name . " (" . $user->email . ")\n";
}

// Check attendance data
$attendanceCount = \App\Models\Attendance::count();
echo "Total attendance records: " . $attendanceCount . "\n";

// Check transactions
$transactionCount = \App\Models\Transaction::count();
echo "Total transactions: " . $transactionCount . "\n";

echo "\nTest completed.\n";
