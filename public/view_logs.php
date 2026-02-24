<?php
/**
 * Laravel Log Viewer - Hostinger Edition
 * Reads the last 50 lines of storage/logs/laravel.log
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Laravel Log Viewer</h1>";

$logPath = realpath(__DIR__ . '/../wolfstation_app/storage/logs/laravel.log');

if (!$logPath || !file_exists($logPath)) {
    die("<p style='color:red;'>Log file not found at: " . (__DIR__ . '/../wolfstation_app/storage/logs/laravel.log') . "</p><p>This might mean the error is happening before Laravel can even start logging.</p>");
}

$file = escapeshellarg($logPath);
$lastLines = `tail -n 50 $file`;

if (!$lastLines) {
    // Fallback if tail is not available
    $lines = file($logPath);
    $lastLines = implode("", array_slice($lines, -50));
}

echo "<pre style='background: #f4f4f4; padding: 10px; border: 1px solid #ddd; overflow: auto; max-height: 600px;'>";
echo htmlspecialchars($lastLines);
echo "</pre>";

echo "<p><strong>Check the timestamps!</strong> Look for the error that happened JUST NOW.</p>";
echo "<p>Delete this file after use.</p>";
