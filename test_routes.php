<?php

// Simple test untuk admin dashboard route
$routes = [
    'admin.dashboard' => '/admin/dashboard',
    'admin.attendance.index' => '/admin/attendance',
    'admin.transactions.index' => '/admin/transactions'
];

echo "Available Admin Routes:\n";
echo "======================\n";
foreach ($routes as $name => $path) {
    echo "• $name: $path\n";
}

echo "\nTo test the admin dashboard:\n";
echo "1. Make sure you're logged in as admin user\n";
echo "2. Visit: http://127.0.0.1:8000/admin/dashboard\n";
echo "3. Check browser console for JavaScript errors\n";
echo "4. Check network tab for failed requests\n";
