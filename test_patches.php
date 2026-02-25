<?php
// Bootstrap Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
// Bootstrap console to load facades properly
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

function runTest($kernel, $method, $uri, $data = [], $files = []) {
    echo "----------------------------------------\n";
    echo "[$method] $uri\n";
    
    // Attempt to login as admin if user exists
    $user = \App\Models\User::first();
    if ($user) {
        Auth::login($user);
    }
    
    $request = Request::create($uri, $method, $data, [], $files);
    $token = 'test-token';
    // initialize session
    $session = app('session')->driver('array');
    $request->setLaravelSession($session);

    $session->put('_token', $token);
    if ($method !== 'GET') {
        $request->request->add(['_token' => $token]);
    }
    
    try {
        $response = $kernel->handle($request);
        echo "Status: " . $response->getStatusCode() . "\n";
        
        $errors = session('errors');
        if ($errors) {
            echo "Validation Errors: " . json_encode($errors->getMessages(), JSON_UNESCAPED_UNICODE) . "\n";
        }
        
    } catch (\Exception $e) {
        echo "Exception: " . get_class($e) . " - " . $e->getMessage() . "\n";
    }
}

echo "Starting tests...\n";

// 1. Static Pages
runTest($kernel, 'GET', '/about');
runTest($kernel, 'GET', '/contact_us');
runTest($kernel, 'GET', '/return');

// 2. AdminCats
runTest($kernel, 'POST', '/admin/cats', []);
runTest($kernel, 'PUT', '/admin/cats/1', ['url' => 'test-url']);

// 3. OrderCon
runTest($kernel, 'POST', '/admin/upload/delivery/1', []);
runTest($kernel, 'PUT', '/admin/order_con/update/1', ['text_msg' => 'test']);

// 4. AdminPosts
runTest($kernel, 'PUT', '/admin/posts/1', ['url' => 'test-url']);

// 5. AdminBabs
runTest($kernel, 'PUT', '/admin/babs/1', ['url' => 'test-url']);

// 6. AdminBannars
runTest($kernel, 'POST', '/admin/bannars', []);
runTest($kernel, 'PUT', '/admin/bannars/1', ['link' => 'http']);

echo "----------------------------------------\n";
echo "Testing completed.\n";
