<?php
/**
 * Laravel Full Reset - Stage 3
 * Clears Compiled Views, Config Cache, and Route Cache.
 * Useful if the uploaded files contain cached paths from Windows.
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Laravel Full Cache Reset</h1>";

$basePath = realpath(__DIR__ . '/../wolfstation_app');
if (!$basePath) {
    die("<p style='color:red;'>CRITICAL: Could not find 'wolfstation_app' directory.</p>");
}

// Function to delete files in a folder
function clearFolder($folder) {
    if (!is_dir($folder)) return;
    $files = glob($folder . '/*');
    foreach ($files as $file) {
        if (is_file($file) && basename($file) !== '.gitignore') {
            unlink($file);
            echo "<li>Deleted: " . basename($file) . "</li>";
        } elseif (is_dir($file)) {
            clearFolder($file);
            @rmdir($file);
        }
    }
}

echo "<h3>1. Clearing Compiled Views:</h3><ul>";
clearFolder($basePath . '/storage/framework/views');
echo "</ul>";

echo "<h3>2. Clearing Config & Route Cache:</h3><ul>";
clearFolder($basePath . '/bootstrap/cache');
echo "</ul>";

echo "<h3>3. Clearing Session Files:</h3><ul>";
clearFolder($basePath . '/storage/framework/sessions');
echo "</ul>";

echo "<h2>Reset Done!</h2>";
echo "<p><strong>Now try opening the website again.</strong></p>";
echo "<p>If it fails, please run <b>view_logs.php</b> and send me the last few lines.</p>";
