<?php
/**
 * Laravel Ultra Diagnostic - Force Error Display
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Laravel Ultra Diagnostic (Force Error)</h1>";

$basePath = realpath(__DIR__ . '/../wolfstation_app');
if (!$basePath) {
    die("CRITICAL: wolfstation_app not found.");
}

require $basePath . '/vendor/autoload.php';
$app = require_once $basePath . '/bootstrap/app.php';

// FORCE DEBUG MODE AT RUNTIME
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['app.debug' => true]);
config(['app.env' => 'local']);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

echo "<h3>Attempting to handle request and catch exception...</h3>";

try {
    $request = Illuminate\Http\Request::capture();
    $response = $kernel->handle($request);
    
    echo "<div style='border: 5px solid green; padding: 10px;'>";
    echo "<h2>SUCCESS! The app handled the request.</h2>";
    echo "<p>If you see the website below, then index.php has a path/syntax issue. If you still see a 500 here, something is very wrong.</p>";
    echo "</div>";
    
    $response->send();
    $kernel->terminate($request, $response);

} catch (Throwable $e) {
    echo "<div style='border: 5px solid red; padding: 20px; background: #fff1f1;'>";
    echo "<h2>FOUND THE ERROR!</h2>";
    echo "<p><b>Message:</b> " . $e->getMessage() . "</p>";
    echo "<p><b>File:</b> " . $e->getFile() . "</p>";
    echo "<p><b>Line:</b> " . $e->getLine() . "</p>";
    echo "<h3>Stack Trace:</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</div>";
}
