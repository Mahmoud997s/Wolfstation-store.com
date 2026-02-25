<?php
echo "<h1>🔍 Server Path Verification</h1>";
echo "<b>Current Directory (__DIR__):</b> " . __DIR__ . "<br>";
echo "<b>Document Root:</b> " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "<b>Script Filename:</b> " . $_SERVER['SCRIPT_FILENAME'] . "<br>";

echo "<h2>📁 Directory Listing (Current):</h2>";
$files = scandir(__DIR__);
echo "<ul>";
foreach($files as $file) {
    $type = is_dir($file) ? "DIR" : "FILE";
    echo "<li>[$type] $file</li>";
}
echo "</ul>";

echo "<h2>📁 Directory Listing (Parent):</h2>";
$parentFiles = scandir(__DIR__ . '/..');
echo "<ul>";
foreach($parentFiles as $file) {
    if ($file == '.' || $file == '..') continue;
    $type = is_dir(__DIR__ . '/../' . $file) ? "DIR" : "FILE";
    echo "<li>[$type] $file</li>";
}
echo "</ul>";
?>
