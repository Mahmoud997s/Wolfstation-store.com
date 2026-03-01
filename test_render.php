<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$kernel->handle($request);

// Render the view directly without auth middleware for testing
$posts = App\Models\Post::with(['bab', 'bab.category'])->paginate(10);
$cats = App\Models\Cat::orderByDesc('cat_id')->get();
$babs = App\Models\Bab::orderByDesc('bab_id')->get();

$view = view('admin.pages.posts.index', compact('posts', 'cats', 'babs'))->render();
file_put_contents('temp_render.html', $view);
echo "View rendered to temp_render.html\n";
