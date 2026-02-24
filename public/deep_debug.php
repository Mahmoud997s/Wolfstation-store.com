<?php
/**
 * Laravel Deep Bootstrap Diagnostic
 * Attempts to boot Laravel and catch where it crashes.
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Laravel Deep Diagnostic</h1>";

$basePath = realpath(__DIR__ . '/../wolfstation_app');
if (!$basePath) {
    die("<p style='color:red;'>CRITICAL: Could not find 'wolfstation_app' directory.</p>");
}

echo "<h3>Step 1: Requiring Autoloader...</h3>";
try {
    require $basePath . '/vendor/autoload.php';
    echo "<p style='color:green;'>SUCCESS: Autoloader loaded.</p>";
} catch (Throwable $e) {
    die("<p style='color:red;'>FAILED in Autoloader: " . $e->getMessage() . "</p>");
}

echo "<h3>Step 2: Requiring Bootstrap App...</h3>";
try {
    $app = require_once $basePath . '/bootstrap/app.php';
    echo "<p style='color:green;'>SUCCESS: App instance created.</p>";
} catch (Throwable $e) {
    die("<p style='color:red;'>FAILED in bootstrap/app.php: " . $e->getMessage() . "</p>");
}

echo "<h3>Step 3: Making Kernel...</h3>";
try {
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    echo "<p style='color:green;'>SUCCESS: Kernel instance created.</p>";
} catch (Throwable $e) {
    die("<p style='color:red;'>FAILED in Kernel Make: " . $e->getMessage() . "</p>");
}

echo "<h3>Step 4: Handling Heartbeat (No request)...</h3>";
try {
    // This will trigger environment loading and config loading
    $app->bootstrapWith([
        \Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables::class,
        \Illuminate\Foundation\Bootstrap\LoadConfiguration::class,
        \Illuminate\Foundation\Bootstrap\HandleExceptions::class,
        \Illuminate\Foundation\Bootstrap\RegisterFacades::class,
        \Illuminate\Foundation\Bootstrap\RegisterProviders::class,
        \Illuminate\Foundation\Bootstrap\BootProviders::class,
    ]);
    echo "<p style='color:green;'>SUCCESS: Full framework bootstrapped!</p>";
} catch (Throwable $e) {
    echo "<p style='color:red;'><b>FAILED during Bootstrapping:</b><br>";
    echo "Message: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "</p>";
    echo "<h4>Stack Trace:</h4><pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr><p>If Step 4 passes, the core app is fine. If it fails, the error above is YOUR REAL PROBLEM.</p>";
