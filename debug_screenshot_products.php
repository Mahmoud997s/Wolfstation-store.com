<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Post;

$titles = [
    'بوستر كريستيانو رونالدو تصميم رياضي بجودة طباعة عالية',
    'أسرار التجارة الإلكترونية',
    'أسرار التجارة والاشتراكات الرقمية',
    'كيف تربح بسهولة من علي إكسبريس'
];

echo "Searching for specific products from screenshot:\n";
foreach ($titles as $title) {
    $post = Post::where('name', 'LIKE', "%{$title}%")->first();
    if ($post) {
        echo "ID: {$post->post_id} | Name: {$post->name} | Price (le): " . ($post->le ?? 'NULL') . " | Old Price: " . ($post->old_price ?? 'NULL') . " | Created: {$post->created_at}\n";
    } else {
        echo "NOT FOUND: {$title}\n";
    }
}

echo "\nChecking if any product anywhere has old_price > 0:\n";
$any = Post::where('old_price', '>', 0)->count();
echo "Total products with old_price: {$any}\n";
