<?php
use App\Models\Cat;

$catId = 25; // An existing cat_id
$cat = Cat::find($catId);

echo "Initial status: " . ($cat->is_active ? 'Active' : 'Inactive') . "\n";

// Toggle status
$newStatus = !$cat->is_active;
$cat->is_active = $newStatus;
$cat->save();

echo "New status set: " . ($newStatus ? 'Active' : 'Inactive') . "\n";

// Fetch again
$catAgain = Cat::find($catId);
echo "Status after save/reload: " . ($catAgain->is_active ? 'Active' : 'Inactive') . "\n";

if ($catAgain->is_active === $newStatus) {
    echo "SUCCESS: Status persisted.\n";
} else {
    echo "FAILURE: Status did not persist.\n";
}
