<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Post;

$postId = 507;
$newOldPrice = 250.00;
$newLe = 199.99;

echo "Attempting to update Post ID: {$postId}\n";
$post = Post::find($postId);

if (!$post) {
    die("Post not found.\n");
}

echo "Current Price: {$post->le} | Current Old: " . ($post->old_price ?? 'NULL') . "\n";

$post->old_price = $newOldPrice;
$post->le = $newLe;
$success = $post->save();

if ($success) {
    echo "SUCCESS: Post saved correctly.\n";
    $updated = Post::find($postId);
    echo "Updated Price: {$updated->le} | Updated Old: {$updated->old_price}\n";
} else {
    echo "FAILURE: Could not save post.\n";
}
