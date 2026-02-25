<?php

/**
 * Laravel Cache Clear Tool for Shared Hosting (Hostinger)
 * This is a physical file to bypass any potential routing/middleware issues.
 */

// Define the path to the Laravel application root
$appPath = __DIR__ . '/..'; // Assuming it's in the same root on Hostinger

// If it's not in the root, check if it's in a subdirectory
if (!file_exists($appPath . '/bootstrap/app.php')) {
    $appPath = __DIR__; // Maybe everything is in the same folder
}

// Check if we can find the bootstrap file
if (!file_exists($appPath . '/bootstrap/app.php')) {
    die("❌ Error: Could not find Laravel bootstrap file at: " . $appPath);
}

// Bootstrap Laravel
require $appPath . '/vendor/autoload.php';
$app = require_once $appPath . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<h1>🚀 Starting Cache Clearing Process...</h1>";

try {
    // Clear View Cache
    $kernel->call('view:clear');
    echo "<p style='color: green;'>✅ View Cache Cleared</p>";

    // Clear Route Cache
    $kernel->call('route:clear');
    echo "<p style='color: green;'>✅ Route Cache Cleared</p>";

    // Clear Config Cache
    $kernel->call('config:clear');
    echo "<p style='color: green;'>✅ Config Cache Cleared</p>";

    // Clear App Cache
    $kernel->call('cache:clear');
    echo "<p style='color: green;'>✅ Application Cache Cleared</p>";

    echo "<h2>🎉 All Done! Please refresh your dashboard (Ctrl + F5).</h2>";
    echo "<a href='/admin'>Go to Admin Dashboard</a>";

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
