<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Post;

$postId = 257;
$post = Post::find($postId);

echo "Final check for Post ID: {$postId}\n";
echo "Name: {$post->name}\n";
echo "LE: " . ($post->le ?? 'NULL') . "\n";
echo "Cost: " . ($post->cost ?? 'NULL') . "\n";

echo "\nChecking first 10 posts for any pricing at all:\n";
$posts = Post::take(10)->get();
foreach ($posts as $p) {
    echo "ID: {$p->post_id} | LE: " . ($p->le ?? 'NULL') . " | Cost: " . ($p->cost ?? 'NULL') . " | Old: " . ($p->old_price ?? 'NULL') . "\n";
}
