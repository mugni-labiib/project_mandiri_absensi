<?php

// Test sederhana untuk admin attendance
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

echo "Testing Admin Attendance Page\n";
echo "============================\n\n";

// Test 1: Check if middleware exists
echo "1. Testing AdminMiddleware...\n";
try {
    $middleware = new App\Http\Middleware\AdminMiddleware();
    echo "   ✓ AdminMiddleware loaded successfully\n";
} catch (Exception $e) {
    echo "   ✗ AdminMiddleware error: " . $e->getMessage() . "\n";
}

// Test 2: Check if Attendance model works
echo "\n2. Testing Attendance Model...\n";
try {
    $attendance = new App\Models\Attendance();
    echo "   ✓ Attendance model loaded successfully\n";

    // Test thisMonth scope
    $monthlyAttendances = App\Models\Attendance::thisMonth()->count();
    echo "   ✓ thisMonth scope works, found {$monthlyAttendances} records this month\n";
} catch (Exception $e) {
    echo "   ✗ Attendance model error: " . $e->getMessage() . "\n";
}

// Test 3: Check if controller exists
echo "\n3. Testing AttendanceController...\n";
try {
    $controller = new App\Http\Controllers\AttendanceController();
    echo "   ✓ AttendanceController loaded successfully\n";

    // Check if adminIndex method exists
    if (method_exists($controller, 'adminIndex')) {
        echo "   ✓ adminIndex method exists\n";
    } else {
        echo "   ✗ adminIndex method missing\n";
    }
} catch (Exception $e) {
    echo "   ✗ AttendanceController error: " . $e->getMessage() . "\n";
}

// Test 4: Check routes
echo "\n4. Checking routes...\n";
try {
    $router = app('router');
    $routes = $router->getRoutes();
    $adminRoutes = [];

    foreach ($routes as $route) {
        if (strpos($route->getName(), 'admin.attendance') !== false) {
            $adminRoutes[] = $route->getName() . ' -> ' . $route->getPath();
        }
    }

    if (!empty($adminRoutes)) {
        echo "   ✓ Found admin attendance routes:\n";
        foreach ($adminRoutes as $route) {
            echo "     - $route\n";
        }
    } else {
        echo "   ✗ No admin attendance routes found\n";
    }
} catch (Exception $e) {
    echo "   ✗ Route check error: " . $e->getMessage() . "\n";
}

echo "\n==========================================\n";
echo "To test the admin attendance page:\n";
echo "1. Make sure you're logged in as admin\n";
echo "2. Visit: http://127.0.0.1:8000/admin/attendance\n";
echo "3. Check browser console for errors\n";
echo "4. Check Laravel logs for more details\n";
