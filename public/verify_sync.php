<?php
header('Content-Type: text/html; charset=utf-8');

echo "<html><head><title>WolfStation Sync Verification</title>";
echo "<style>body{background:#1a1a1a; color:#eee; font-family:sans-serif; padding:40px;} .success{color:#fbbf24; font-weight:bold;} .info{color:#94a3b8;} hr{border:0; border-top:1px solid #334155; margin:20px 0;}</style>";
echo "</head><body>";

echo "<h1>🔍 WolfStation Sync Verification (FINAL)</h1>";
echo "<p class='info'>Checking if GitHub Actions is landing in the right spot...</p>";
echo "<hr>";

// 1. Check current file timestamp
echo "<h3>1. Verification Script Identity:</h3>";
echo "Current Path: <b>" . __FILE__ . "</b><br>";
echo "Last Updated: <span class='success'>" . date("Y-m-d H:i:s", filemtime(__FILE__)) . "</span><br>";

// 2. Check a critical Core file (e.g., a Controller modified with the toggle fix)
echo "<h3>2. Core Files Check (wolfstation_app):</h3>";
$core_path = '../wolfstation_app/app/Http/Controllers/Main/CartController.php'; // sibling strategy
if (!file_exists($core_path)) {
    // try direct relative if deployed to domain root
    $core_path = '../app/Http/Controllers/Main/CartController.php';
}

if (file_exists($core_path)) {
    echo "Core Controller found: <span class='success'>YES</span> ($core_path)<br>";
    echo "Last Modified: <span class='success'>" . date("Y-m-d H:i:s", filemtime($core_path)) . "</span><br>";
} else {
    echo "Core Controller NOT found at $core_path. <br>";
}

// 3. Check for specific marker or cleanup
echo "<h3>3. Cleanup Verification:</h3>";
$old_probes = ['path_v1.txt', 'path_v2.txt', 'where_am_i.php'];
foreach ($old_probes as $probe) {
    if (file_exists($probe)) {
        echo "Old Probe [$probe]: <span style='color:#ef4444;'>STILL EXISTS (Sync not finished or wrong path)</span><br>";
    } else {
        echo "Old Probe [$probe]: <span class='success'>REMOVED (Sync Working! ✅)</span><br>";
    }
}

// 4. Check Public Assets (CSS with versioning)
echo "<h3>4. Public Assets (CSS) Check:</h3>";
$css_path = 'admincss/css/admin-salla-master.css';
if (file_exists($css_path)) {
    echo "Admin CSS: <span class='success'>FOUND</span><br>";
    echo "Last Modified: <span class='success'>" . date("Y-m-d H:i:s", filemtime($css_path)) . "</span><br>";
}

echo "<hr>";
echo "<p class='info'>If 'Old Probes' are REMOVED and timestamps are RECENT, deployment is 100% successful.</p>";
echo "</body></html>";
?>
