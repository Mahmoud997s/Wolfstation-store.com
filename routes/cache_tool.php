<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Cache Cleaning Utilities for Hostinger (Shared Hosting)
|--------------------------------------------------------------------------
*/

Route::get('/clear-all-cache', function() {
    try {
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        
        return "<h1>✅ All Laravel Cache Cleared!</h1><p>Views, Routes, Config, and App cache are now fresh.</p><a href='/admin'>Go to Admin</a>";
    } catch (\Exception $e) {
        return "<h1>❌ Error clearing cache:</h1><pre>" . $e->getMessage() . "</pre>";
    }
})->middleware(['web']); // Removed admin middleware temporarily so user can run it easily, or we can keep it for safety.
