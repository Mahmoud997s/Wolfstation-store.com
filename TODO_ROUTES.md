# Broken Routes TODO

## `Product` Route (IndexController) — LEGACY
- **Issue**: The route `Route::get('Product/{id}', ...)` is commented out in `web.php` (line 134), but some legacy Arabic/English views (`home/Ar/index.blade.php`, `home/En/index.blade.php`) still reference `route('Product', ...)`. This will cause a 500 error if those views are ever rendered.
- **Action Required**: Either uncomment the route as a redirect to the new `product` route, or remove references from those legacy views.

## `deleteImage` Route (ImgpostController)
- **Status**: ✅ Route exists at line 497: `Route::delete('deleteImage/{imgpost}', [ImgpostController::class, 'destroy'])->name('deleteImage');`
- **Note**: This route is currently **outside** the admin middleware group. Consider moving it inside the `admin` group for proper protection.

## Routes Outside Admin Guard (F-004)
- Orders, Users, Coupons, Points, Chats, Promotions, etc. are all defined outside `Route::prefix('admin')->middleware('admin')`.
- **Action Required**: These should be moved under the admin group or protected with middleware in a future refactor.
