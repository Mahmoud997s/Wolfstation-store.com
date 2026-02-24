<?php
/**
 * تسجيل helpers.php في autoload يدوياً
 * امسح هذا الملف بعد التشغيل!
 */
echo "<pre style='font-family:monospace;font-size:14px'>";

$appPath = dirname(__DIR__) . '/wolfstation_app';
echo "App: $appPath\n\n";

// 1. تسجيل helpers.php في autoload_files.php
$autoloadFile = $appPath . '/vendor/composer/autoload_files.php';
if (!file_exists($autoloadFile)) {
    echo "❌ autoload_files.php not found\n";
    exit;
}

$content = file_get_contents($autoloadFile);
if (strpos($content, 'helpers.php') !== false) {
    echo "✅ helpers.php already registered in autoload\n";
} else {
    $hash = md5('app_helpers_' . time());
    $injection = "    '$hash' => \$baseDir . '/app/helpers.php',\n";
    $content = str_replace("return array(\n", "return array(\n$injection", $content);
    file_put_contents($autoloadFile, $content);
    echo "✅ helpers.php registered in autoload!\n";
}

// 2. فحص مجلدات الصور
echo "\n--- Image Directories ---\n";
$publicHtml = dirname(__DIR__);
$dirs = ['cats','posts','babs','Bannars','homes','imgposts','blogseos','products'];
foreach ($dirs as $d) {
    $p = $publicHtml . '/imgs/' . $d;
    if (is_dir($p)) {
        $count = count(array_diff(scandir($p), ['.','..']));
        echo "✅ imgs/$d/ ($count files)\n";
    } else {
        @mkdir($p, 0755, true);
        echo "📁 imgs/$d/ created\n";
    }
}

// 3. اختبار إن الدالة شغالة
echo "\n--- Testing imgs_path() ---\n";
require_once $appPath . '/app/helpers.php';
$testPath = imgs_path('cats');
echo "imgs_path('cats') = $testPath\n";
if (is_dir($testPath)) {
    echo "✅ Path exists and is writable: " . (is_writable($testPath) ? 'YES' : 'NO') . "\n";
} else {
    echo "❌ Path does not exist\n";
}

echo "\n</pre>";
echo "<h2 style='color:green;font-family:monospace'>✅ Done! DELETE this file now!</h2>";
