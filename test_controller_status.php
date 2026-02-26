<?php
use App\Models\Cat;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\AdminCatsController;

// Mock session/auth if needed (assuming middleware is not blocking tinker)
$catId = 25;
$cat = Cat::find($catId);
$initialStatus = $cat->is_active;
echo "Initial status in DB: " . ($initialStatus ? '1' : '0') . "\n";

$targetStatus = $initialStatus ? 0 : 1;
echo "Sending request to change status to: $targetStatus\n";

$request = Request::create("/admin/cats/$catId/change-status", 'POST', ['status' => $targetStatus]);
$controller = new AdminCatsController();

try {
    $response = $controller->changeStatus($request, $catId);
    $responseData = json_decode($response->getContent(), true);
    echo "Controller response: " . print_r($responseData, true) . "\n";

    $catAgain = Cat::find($catId);
    echo "Status in DB after controller call: " . ($catAgain->is_active ? '1' : '0') . "\n";

    if ($catAgain->is_active == $targetStatus) {
        echo "SUCCESS: Controller call persisted status.\n";
    } else {
        echo "FAILURE: Controller call did NOT persist status.\n";
    }
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
