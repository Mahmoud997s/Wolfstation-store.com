<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Post;

// Force a session state
session(['currencie_cost' => 0.02, 'currencie_name' => 'EGP']);

$post = Post::find(507);

echo "Simulating Render for Product ID 507:\n";
echo "Name: {$post->name}\n";
echo "Base le: {$post->le} | Base old: {$post->old_price}\n";
echo "Conv le: {$post->converted_price} | Conv old: {$post->converted_old_price}\n";

echo "\n--- SIMULATED HTML (from products-slider.blade.php logic) ---\n";
if ($post->old_price) {
    echo '<span class="old-price">' . ($post->converted_old_price ?? 'MISSING') . '</span>' . "\n";
}
echo '<span class="price-amount">' . ($post->converted_price ?? 'MISSING') . '</span>' . "\n";
echo '<span class="currency">' . session('currencie_name') . '</span>' . "\n";
echo "----------------------------------------------------------\n";
