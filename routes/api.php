<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
Route::post('test-submit', function(App\Http\Requests\StorePostRequest $request) {
    return $request->validated();
});
