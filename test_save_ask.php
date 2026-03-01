<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$p = \App\Models\Post::find(507);
if ($p) {
    echo "TEXT: " . (string)$p->text . "\n";
    echo "COST: " . (string)$p->cost . "\n";
    echo "ASK: " . (string)$p->ask . "\n";
} else {
    echo "Post 507 not found.";
}
