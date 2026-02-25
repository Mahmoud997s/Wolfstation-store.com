<?php

use Illuminate\Support\Facades\Artisan;


Route::get('/clear-all-cache', function() {
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    return "✅ Cache Cleared Successfully!";
})->middleware('web');

use App\Http\Controllers\ChatConController;

use App\Http\Controllers\PriceController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ImgpostController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderConController;
use App\Http\Controllers\MassageController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\ComentController;
use App\Http\Controllers\BabController;
use App\Http\Controllers\BannarController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\OffarController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\CollectionConController;
use App\Http\Controllers\BlogseoController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\PointController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\PostConController;
use App\Http\Controllers\PostConInController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartConController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\SelectController;
use App\Http\Controllers\File;
use Illuminate\Support\Facades\Route;
//Admin
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCurrencysController;
use App\Http\Controllers\Admin\AdminMessagesController;
use App\Http\Controllers\Admin\AdminLanguagesController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminBannarsController;
use App\Http\Controllers\Admin\AdminCatsController;
use App\Http\Controllers\Admin\AdminCollectionsController;
use App\Http\Controllers\Admin\AdminBabsController;
use App\Http\Controllers\Admin\AdminPostsController;
use App\Http\Controllers\Admin\AdminPostPriceFilterController;
use App\Http\Controllers\Admin\AdminPricesController;
use App\Http\Controllers\Admin\AdminPostOptionsController;

//Main

use App\Http\Controllers\Main\MainLocalizationController;
use App\Http\Controllers\Main\MainAuthController;
use App\Http\Controllers\Main\MainIndexController;
use App\Http\Controllers\Main\MainContactUsController;
use App\Http\Controllers\Main\MainCategoryController;
use App\Http\Controllers\Main\MainGroupController;
use App\Http\Controllers\Main\MainFavController;
use App\Http\Controllers\Main\MainCartController;
use App\Http\Controllers\Main\MainProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/change-language', [MainLocalizationController::class, 'setLocale'])->name('change.language');
Route::get('/change-currency', [MainLocalizationController::class, 'setCurrency'])->name('change.currency');


// Route::fallback([IndexController::class, 'error404']);
Route::get('/', [MainIndexController::class, 'index'])->name('index');
Route::get('/search', [MainIndexController::class, 'search'])->name('search');
Route::get('category/{id}', [MainCategoryController::class, 'index'])->name('category');
Route::get('group/{id}', [MainGroupController::class, 'index'])->name('group');
Route::get('product/{id}', [MainProductController::class, 'index'])->name('product');
Route::get('cart', [MainCartController::class, 'index'])->name('cart.index');
Route::patch('cart/{id}', [MainCartController::class, 'update'])->name('cart.update');
Route::delete('cart/{id}', [MainCartController::class, 'destroy'])->name('cart.destroy');
Route::post('check-coupon', [MainCartController::class, 'checkCoupon'])->name('cart.check_coupon');
Route::post('cart/{id}/options', [MainCartController::class, 'updateOptions'])->name('cart.update_options');


Route::prefix('user')->name('user.')->group(function () {
    // Google Auth Routes
    Route::get('auth/google', [MainAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('auth/google/callback', [MainAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    Route::get('login', [MainAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [MainAuthController::class, 'login'])->name('login.post');
    Route::get('forget_password', [MainAuthController::class, 'showForgetPassword'])->name('forget_password');
    Route::get('register', [MainAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [MainAuthController::class, 'register'])->name('register.post');
    Route::post('logout', [MainAuthController::class, 'logout'])->name('logout');

    // Route::resource('cart', CartController::class);
    // السماح بـ POST لنفس الـ URL لتجنب 405 لأن بعض الاستدعاءات بتستخدم POST
    Route::post('addcartpost/{id}', [CartController::class, 'addcartpost'])->name('addcartpost');
    // Route::get('view_cart/cart', [CartController::class, 'view_cart'])->name('view_cart');
});
Route::resource('cart', MainCartController::class);
Route::resource('fav', MainFavController::class);



// Route::resource('like', LikeController::class);
// السماح بـ POST لنفس الـ URL لتجنب 405 لأن بعض الاستدعاءات بتستخدم POST
Route::post('addfavtpost/{id}', [LikeController::class, 'addfavtpost'])->name('addfavtpost');
// Route::get('view_fav', [LikeController::class, 'view_fav'])->name('view_fav');









// Route::get('Product/{id}', [IndexController::class, 'Product'])->name('Product');
Route::get('ajax/{id}', [IndexController::class, 'ajax'])->name('ajax');
Route::get('ajaxnew/{id}', [IndexController::class, 'ajaxnew'])->name('ajaxnew');

Route::get('change_setting_home', [IndexController::class, 'change_setting_home'])->name('change_setting_home');
Route::get('mode', [IndexController::class, 'mode'])->name('mode');
Route::get('checkout', [IndexController::class, 'checkout'])->name('checkout');
Route::get('about', [IndexController::class, 'about'])->name('about');
Route::get('return', [IndexController::class, 'return'])->name('return');
Route::get('contact_us', [MainContactUsController::class, 'index'])->name('contact_us');
Route::get('sharekat', [IndexController::class, 'sharekat'])->name('sharekat');
Route::get('deleteUnusedcat', [IndexController::class, 'deleteUnusedcat'])->name('deleteUnusedcat');
Route::get('deleteUnusedpost', [IndexController::class, 'deleteUnusedpost'])->name('deleteUnusedpost');
Route::get('deleteUnusedblog', [IndexController::class, 'deleteUnusedblog'])->name('deleteUnusedblog');
Route::get('deleteUnusedbab', [IndexController::class, 'deleteUnusedbab'])->name('deleteUnusedbab');

Route::get('alfatoora/{id}', [IndexController::class, 'alfatoora'])->name('alfatoora');
Route::get('manual_pay', [IndexController::class, 'manual_pay'])->name('manual_pay');
Route::get('upload-proof/{order_id}', [IndexController::class, 'upload_proof'])->name('upload_proof');
Route::post('store_proof/{order_id}', [OrderConController::class, 'store_proof'])->name('store_proof');
Route::get('wolf_station_full_final', [IndexController::class, 'wolf_station_full_final'])->name('wolf_station_full_final');
Route::get('guest_continue', function () {
    session(['guest_token' => 'active']);
    return redirect()->route('checkout');
})->name('guest_continue');
// تم توحيد المسارات: استبدال final-linked-invoice بـ alfatoora
// Route::get('final-linked-invoice-fully-linked/{id}', [IndexController::class, 'final_linked_invoice_fully_linked'])->name('final-linked-invoice-fully-linked');
// massage
Route::resource('massage', MassageController::class);

/*settings*/
Route::resource('settings', SettingController::class);
/*currencys*/
Route::resource('currencys', CurrencyController::class);
Route::get('currencys/visible/{id}', [CurrencyController::class, 'visible'])->name('currencys.visible');
Route::get('currencys/hidden/{id}', [CurrencyController::class, 'hidden'])->name('currencys.hidden');
Route::get('currencys/in_stock/{id}', [CurrencyController::class, 'in_stock'])->name('currencys.in_stock');
Route::get('currencys/out_of_stock/{id}', [CurrencyController::class, 'out_of_stock'])->name('currencys.out_of_stock');
Route::get('currencys/touch/{id}', [CurrencyController::class, 'touch'])->name('currencys.touch');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(
    function () {
        Route::get('/languages/visible/{id}', [AdminLanguagesController::class, 'visible'])->name('languages.visible');
        Route::get('/languages/hidden/{id}', [AdminLanguagesController::class, 'hidden'])->name('languages.hidden');
        Route::get('/languages/touch/{id}', [AdminLanguagesController::class, 'touch'])->name('languages.touch');
        Route::post('/languages/{id}/change-status', [AdminLanguagesController::class, 'changeStatus'])->name('languages.change-status');
                Route::resource('languages', AdminLanguagesController::class);
        Route::post('languages/update_image/{id}', [LanguageController::class, 'img'])->name('languages.update_image');
        Route::post('bannars/update_image/{id}', [BannarController::class, 'img'])->name('bannars.update_image');
        Route::post('dashboard/delete-multiple', [HomeController::class, 'deleteMultiple'])->name('dashboard.delete.multiple');
        Route::resource('dashboard', AdminDashboardController::class);
        Route::post('/bannars/{id}/change-status', [AdminBannarsController::class, 'changeStatus'])->name('bannars.change-status');
        Route::post('bannars/delete-multiple', [AdminBannarsController::class, 'deleteMultiple'])->name('bannars.delete.multiple');
        Route::resource('bannars', AdminBannarsController::class);
        Route::post('/cats/{id}/change-status', [AdminCatsController::class, 'changeStatus'])->name('cats.change-status');
        Route::post('cats/delete-multiple', [AdminCatsController::class, 'deleteMultiple'])->name('cats.delete.multiple');
        Route::resource('cats', AdminCatsController::class);
        Route::post('/collections/{id}/change-status', [AdminCollectionsController::class, 'changeStatus'])->name('collections.change-status');
        Route::post('collections/delete-multiple', [AdminCollectionsController::class, 'deleteMultiple'])->name('collections.delete.multiple');
        Route::resource('collections', AdminCollectionsController::class);
        Route::post('/babs/{id}/change-status', [AdminBabsController::class, 'changeStatus'])->name('babs.change-status');
        Route::post('babs/delete-multiple', [AdminBabsController::class, 'deleteMultiple'])->name('babs.delete.multiple');
        Route::resource('babs', AdminBabsController::class);
                Route::prefix('posts')->name('posts.')->group(function () {
                    // Custom non-resource routes first
                    Route::post('/{id}/change-status', [AdminPostsController::class, 'changeStatus'])->name('change-status');
                    Route::post('/{id}/change-best-seller', [AdminPostsController::class, 'changeBestSeller'])->name('change-best-seller');
                    Route::post('/delete-multiple', [AdminPostsController::class, 'deleteMultiple'])->name('delete.multiple');
                    
                    // Options management
                    Route::prefix('{post}/options')->name('options.')->group(function () {
                        Route::get('/', [AdminPostOptionsController::class, 'index'])->name('index');
                        Route::get('/create', [AdminPostOptionsController::class, 'create'])->name('create');
                        Route::post('/', [AdminPostOptionsController::class, 'store'])->name('store');
                        Route::get('/{id}/edit', [AdminPostOptionsController::class, 'edit'])->name('edit');
                        Route::put('/{id}', [AdminPostOptionsController::class, 'update'])->name('update');
                        Route::post('/{id}/change-status', [AdminPostOptionsController::class, 'changeStatus'])->name('change-status');
                        Route::delete('/{id}', [AdminPostOptionsController::class, 'destroy'])->name('destroy');
                        Route::post('/delete-multiple', [AdminPostOptionsController::class, 'deleteMultiple'])->name('delete-multiple');
                    });
                    
                    Route::get('options-values/{option_id}', [AdminPostOptionsController::class, 'getValues'])->name('options.get-values');

                    // Price management
                    Route::prefix('{post_id}/prices')->name('prices.filter.')->group(function () {
                        Route::get('/', [AdminPostPriceFilterController::class, 'index'])->name('index');
                        Route::post('/auto-calculate', [AdminPostPriceFilterController::class, 'autoCalculate'])->name('auto-calculate');
                        Route::post('/{id}/change-status', [AdminPostPriceFilterController::class, 'changeStatus'])->name('change-status');
                        Route::delete('/{id}', [AdminPostPriceFilterController::class, 'destroy'])->name('destroy');
                        Route::post('/delete-multiple', [AdminPostPriceFilterController::class, 'deleteMultiple'])->name('delete-multiple');
                    });
                });
                
                // Main Admin posts resource
                Route::resource('posts', AdminPostsController::class);

                Route::post('/prices/{id}/change-status', [AdminPricesController::class, 'changeStatus'])->name('prices.change-status');
                Route::post('prices/delete-multiple', [AdminPricesController::class, 'deleteMultiple'])->name('prices.delete.multiple');
                Route::resource('prices', AdminPricesController::class);
                Route::post('/currencys/{id}/change-status', [AdminCurrencysController::class, 'changeStatus'])->name('currencys.change-status');
                Route::post('currencys/delete-multiple', [AdminCurrencysController::class, 'deleteMultiple'])->name('currencys.delete.multiple');
                Route::resource('currencys', AdminCurrencysController::class);
            }
        );
Route::get('cats/filter/{id}', [CatController::class, 'filter'])->name('cats.filter');


Route::get('babs/filter/{id}', [BabController::class, 'filter'])->name('babs.filter');
Route::get('posts/filter/{id}', [PostController::class, 'filter'])->name('posts.filter');

/*homes*/
Route::resource('homes', HomeController::class);
Route::post('homes/update_image/{id}', [HomeController::class, 'img'])->name('homes.update_image');
Route::get('homes/filter/{id}', [HomeController::class, 'filter'])->name('homes.filter');

/*cats*/
Route::resource('cats', CatController::class);
Route::get('cats/visible/{id}', [CatController::class, 'visible'])->name('cats.visible');
Route::get('cats/hidden/{id}', [CatController::class, 'hidden'])->name('cats.hidden');
Route::get('cats/touch/{id}', [CatController::class, 'touch'])->name('cats.touch');
Route::post('cats/img/{id}', [CatController::class, 'img'])->name('cats.img');

/*babs*/
Route::resource('babs', BabController::class);
Route::get('babs/visible/{id}', [BabController::class, 'visible'])->name('babs.visible');
Route::get('babs/hidden/{id}', [BabController::class, 'hidden'])->name('babs.hidden');
Route::get('babs/touch/{id}', [BabController::class, 'touch'])->name('babs.touch');
Route::post('babs/img/{id}', [BabController::class, 'img'])->name('babs.img');


/*brands*/
Route::resource('brands', BrandController::class);
Route::post('brands/update_image/{id}', [BrandController::class, 'update_image'])->name('brands.update_image');
Route::get('brands/filter/{id}', [BrandController::class, 'filter'])->name('brands.filter');
Route::get('brands/visible/{id}', [BrandController::class, 'visible'])->name('brands.visible');
Route::get('brands/hidden/{id}', [BrandController::class, 'hidden'])->name('brands.hidden');
Route::get('brands/touch/{id}', [BrandController::class, 'touch'])->name('brands.touch');

/*posts*/
Route::resource('posts', PostController::class);
Route::get('posts/visible/{id}', [PostController::class, 'visible'])->name('posts.visible');
Route::get('posts/hidden/{id}', [PostController::class, 'hidden'])->name('posts.hidden');
Route::get('posts/touch/{id}', [PostController::class, 'touch'])->name('posts.touch');
Route::get('posts/best_seller/{id}', [PostController::class, 'best_seller'])->name('posts.best_seller');
Route::get('posts/no_best_seller/{id}', [PostController::class, 'no_best_seller'])->name('posts.no_best_seller');

/*plans*/
Route::resource('plans', PlanController::class);

// Route::get('plans/ajax/{id}',[PlanController::class,'ajax'])->name('plans/ajax');
Route::get('plans/filter/{id}', [PlanController::class, 'filter'])->name('plans.filter');
Route::post('plans/update_image/{id}', [PlanController::class, 'update_image'])->name('plans.update_image');
Route::get('plans/visible/{id}', [PlanController::class, 'visible'])->name('plans.visible');
Route::get('plans/hidden/{id}', [PlanController::class, 'hidden'])->name('plans.hidden');
Route::get('plans/in_stock/{id}', [PlanController::class, 'in_stock'])->name('plans.in_stock');
Route::get('plans/out_of_stock/{id}', [PlanController::class, 'out_of_stock'])->name('plans.out_of_stock');
Route::get('plans/touch/{id}', [PlanController::class, 'touch'])->name('plans.touch');


/*Bannars*/
Route::get('bannars/visible/{id}', [BannarController::class, 'visible'])->name('bannars.visible');
Route::get('bannars/hidden/{id}', [BannarController::class, 'hidden'])->name('bannars.hidden');
Route::get('bannars/touch/{id}', [BannarController::class, 'touch'])->name('bannars.touch');

/*coments*/
Route::resource('coments', ComentController::class);
Route::post('coments_add/{post_id}/{tayeb}', [ComentController::class, 'add'])->name('coments_add');
Route::post('coments/update_image/{id}', [ComentController::class, 'update_image'])->name('coments.update_image');
Route::get('coments/visible/{id}', [ComentController::class, 'visible'])->name('coments.visible');
Route::get('coments/hidden/{id}', [ComentController::class, 'hidden'])->name('coments.hidden');
Route::get('coments/in_stock/{id}', [ComentController::class, 'in_stock'])->name('coments.in_stock');
Route::get('coments/out_of_stock/{id}', [ComentController::class, 'out_of_stock'])->name('coments.out_of_stock');
Route::get('coments/touch/{id}', [ComentController::class, 'touch'])->name('coments.touch');

/*postcons*/



Route::resource('selects', SelectController::class);
// Route::get('selects/ajax/{id}', [SelectController::class, 'ajax'])->name('selects/ajax');
Route::get('selects/show/{id}', [SelectController::class, 'show'])->name('selects.show');
Route::get('selects/visible/{id}', [SelectController::class, 'visible'])->name('selects.visible');
Route::get('selects/hidden/{id}', [SelectController::class, 'hidden'])->name('selects.hidden');
Route::get('selects/in_stock/{id}', [SelectController::class, 'in_stock'])->name('selects.in_stock');
Route::get('selects/out_of_stock/{id}', [SelectController::class, 'out_of_stock'])->name('selects.out_of_stock');
Route::get('selects/touch/{id}', [SelectController::class, 'touch'])->name('selects.touch');


Route::resource('options', OptionController::class);
// Route::get('options/ajax/{id}', [OptionController::class, 'ajax'])->name('options/ajax');
Route::get('options/show/{id}', [OptionController::class, 'show'])->name('options.show');
Route::get('options/visible/{id}', [OptionController::class, 'visible'])->name('options.visible');
Route::get('options/hidden/{id}', [OptionController::class, 'hidden'])->name('options.hidden');
Route::get('options/in_stock/{id}', [OptionController::class, 'in_stock'])->name('options.in_stock');
Route::get('options/out_of_stock/{id}', [OptionController::class, 'out_of_stock'])->name('options.out_of_stock');
Route::get('options/touch/{id}', [OptionController::class, 'touch'])->name('options.touch');



/*postcons*/
Route::resource('postcons', PostConInController::class);
Route::get('postcons/show/{id}', [PostConInController::class, 'showpost'])->name('postcons.show');
Route::resource('postconin', PostConInController::class);
Route::get('showpost/{id}', [PostConInController::class, 'showpost'])->name('showpost');
Route::get('addpost/{id}', [PostConInController::class, 'addpost'])->name('addpost');
Route::post('addpostconin/{id}', [PostConInController::class, 'addpostconin'])->name('addpostconin');
/*offars*/
Route::resource('offars', OffarController::class);
Route::post('offars/update_image/{id}', [OffarController::class, 'update_image'])->name('offars.update_image');
// Route::get('offars/ajax/{id}', [OffarController::class, 'ajax'])->name('offars/ajax');
Route::get('offars/filter/{id}', [OffarController::class, 'filter'])->name('offars.filter');
Route::get('offars/visible/{id}', [OffarController::class, 'visible'])->name('offars.visible');
Route::get('offars/hidden/{id}', [OffarController::class, 'hidden'])->name('offars.hidden');
Route::get('offars/in_stock/{id}', [OffarController::class, 'in_stock'])->name('offars.in_stock');
Route::get('offars/out_of_stock/{id}', [OffarController::class, 'out_of_stock'])->name('offars.out_of_stock');
Route::get('offars/touch/{id}', [OffarController::class, 'touch'])->name('offars.touch');
/*collections*/

/*collectioncons*/
Route::resource('collectioncons', CollectionConController::class);
Route::get('collectioncons/select_item/{id}', [CollectionConController::class, 'select_item'])->name('collectioncons.select_item');
Route::post('collectioncons/update_image/{id}', [CollectionConController::class, 'update_image'])->name('collectioncons.update_image');
Route::get('collectioncons/visible/{id}', [CollectionConController::class, 'visible'])->name('collectioncons.visible');
Route::get('collectioncons/hidden/{id}', [CollectionConController::class, 'hidden'])->name('collectioncons.hidden');
Route::get('collectioncons/in_stock/{id}', [CollectionConController::class, 'in_stock'])->name('collectioncons.in_stock');
Route::get('collectioncons/out_of_stock/{id}', [CollectionConController::class, 'out_of_stock'])->name('collectioncons.out_of_stock');
Route::get('collectioncons/touch/{id}', [CollectionConController::class, 'touch'])->name('collectioncons.touch');

/*blogseos*/
Route::resource('blogseos', BlogseoController::class);
Route::get('Bloghome', [BlogseoController::class, 'Bloghome'])->name('Bloghome');
Route::get('singleblog/{id}', [BlogseoController::class, 'singleblog'])->name('singleblog');
Route::post('blogseos/update_image/{id}', [BlogseoController::class, 'update_image'])->name('blogseos.update_image');
// Route::get('blogseos/ajax/{id}', [BlogseoController::class, 'ajax'])->name('blogseos/ajax');
Route::get('blogseos/filter/{id}', [BlogseoController::class, 'filter'])->name('blogseos.filter');
Route::get('blogseos/visible/{id}', [BlogseoController::class, 'visible'])->name('blogseos.visible');
Route::get('blogseos/hidden/{id}', [BlogseoController::class, 'hidden'])->name('blogseos.hidden');
Route::get('blogseos/in_stock/{id}', [BlogseoController::class, 'in_stock'])->name('blogseos.in_stock');
Route::get('blogseos/out_of_stock/{id}', [BlogseoController::class, 'out_of_stock'])->name('blogseos.out_of_stock');
Route::get('blogseos/touch/{id}', [BlogseoController::class, 'touch'])->name('blogseos.touch');

/*orders*/
Route::resource('orders', OrderController::class);
Route::get('orderuser', [OrderController::class, 'orderuser'])->name('orderuser');
Route::post('addorder/{id}', [OrderController::class, 'addorder'])->name('addorder');
Route::get('orders/create_order/{user_id}', [OrderController::class, 'create_order'])->name('orders.create_order');
Route::get('orders/visible/{id}', [OrderController::class, 'visible'])->name('orders.visible');
Route::get('orders/hidden/{id}', [OrderController::class, 'hidden'])->name('orders.hidden');
Route::get('orders/in_stock/{id}', [OrderController::class, 'in_stock'])->name('orders.in_stock');
Route::get('orders/out_of_stock/{id}', [OrderController::class, 'out_of_stock'])->name('orders.out_of_stock');

/*orders_con*/
Route::resource('orders_cons', OrderConController::class);
Route::get('showorder/{order_id}', [OrderConController::class, 'showorder'])->name('showorder');
Route::POST('addordercon/{id}', [OrderConController::class, 'addordercon'])->name('addordercon');
Route::post('admin/upload/delivery/{id}', [OrderConController::class, 'uploadDelivery'])->name('admin.upload.delivery');
Route::put('admin/order_con/update/{id}', [OrderConController::class, 'update_item'])->name('admin.order_con.update');


/*shippings*/
Route::resource('shippings', ShippingController::class);
Route::get('shippings/visible/{id}', [ShippingController::class, 'visible'])->name('shippings.visible');
Route::get('shippings/hidden/{id}', [ShippingController::class, 'hidden'])->name('shippings.hidden');
Route::get('shippings/in_stock/{id}', [ShippingController::class, 'in_stock'])->name('shippings.in_stock');
Route::get('shippings/out_of_stock/{id}', [ShippingController::class, 'out_of_stock'])->name('shippings.out_of_stock');
Route::get('shippings/touch/{id}', [ShippingController::class, 'touch'])->name('shippings.touch');






//Admin

Route::get('login', [AdminAuthController::class, 'login'])->name('login');
Route::post('login', [AdminAuthController::class, 'authenticate'])->name('admin.authenticate');
Route::get('admin/messages/count', [AdminMessagesController::class, 'getMessagesCount'])->name('admin.messages.count');
Route::resource('admin/messages', AdminMessagesController::class);
/*admins*/
Route::resource('admins', AdminController::class);
//         Route::resource('admin',AdminController::class);
Route::post('admins/update_image/{id}', [AdminController::class, 'img'])->name('admins.update_image');

Route::get('logaute', [AdminController::class, 'logaute'])->name('logaute');
Route::get('editmyadmin', [AdminController::class, 'editmyadmin'])->name('editmyadmin');
Route::post('updatemyadmin', [AdminController::class, 'updatemyadmin'])->name('admins.updatemyadmin');
Route::get('offline', [AdminController::class, 'offline'])->name('offline');
Route::get('online', [AdminController::class, 'online'])->name('online');
/*sellers*/
Route::resource('sellers', SellerController::class);
/*users*/



Route::resource('users', UserController::class);
Route::post('users/update_image/{id}', [UserController::class, 'img'])->name('users.update_image');
Route::post('logingo_user', [UserController::class, 'logingo_user'])->name('logingo_user');
Route::get('logaute_user', [UserController::class, 'logaute_user'])->name('logaute_user');
Route::get('editmyuser/{id}', [UserController::class, 'editmyuser'])->name('editmyuser');
Route::post('updatemyuser', [UserController::class, 'updatemyuser'])->name('updatemyuser');
Route::post('updatedcoupon', [UserController::class, 'updatedcoupon'])->name('updatedcoupon');
Route::get('offline', [UserController::class, 'offline'])->name('offline');
Route::get('online', [UserController::class, 'online'])->name('online');
Route::get('profile/{id}', [UserController::class, 'profile'])->name('profile');
// تم توحيد المسارات: استبدال cart_user بـ cart.index
// Route::get('cart_user', [UserController::class, 'cart_user'])->name('cart_user');
Route::get('fav_user', [UserController::class, 'fav_user'])->name('fav_user');


/*coupons*/
Route::resource('coupons', CouponController::class);
Route::get('coupons/visible/{id}', [CouponController::class, 'visible'])->name('coupons.visible');
Route::get('coupons/hidden/{id}', [CouponController::class, 'hidden'])->name('coupons.hidden');
Route::get('coupons/in_stock/{id}', [CouponController::class, 'in_stock'])->name('coupons.in_stock');
Route::get('coupons/out_of_stock/{id}', [CouponController::class, 'out_of_stock'])->name('coupons.out_of_stock');
Route::get('coupons/touch/{id}', [CouponController::class, 'touch'])->name('coupons.touch');

//cart

//cartcon
Route::post('addcartcon/{id}', [CartConController::class, 'addcartcon'])->name('addcartcon');
Route::post('addcartconc/{id}', [CartConController::class, 'addcartconc'])->name('addcartconc');
Route::get('/ajaw', [CartConController::class, 'ajaw']);



/*points*/
Route::resource('points', PointController::class);
Route::get('points/visible/{id}', [PointController::class, 'visible'])->name('points.visible');
Route::get('points/hidden/{id}', [PointController::class, 'hidden'])->name('points.hidden');
Route::get('points/in_stock/{id}', [PointController::class, 'in_stock'])->name('points.in_stock');
Route::get('points/out_of_stock/{id}', [PointController::class, 'out_of_stock'])->name('points.out_of_stock');
Route::get('points/touch/{id}', [PointController::class, 'touch'])->name('points.touch');

/*chats*/
Route::resource('chats', ChatController::class);

/*chat_cons*/
Route::resource('chatcons', ChatConController::class);
Route::get('chatcons_create/{chat_id}/{user_to}', [ChatConController::class, 'create'])->name('chatcons_create');
Route::get('countmessage', [ChatConController::class, 'countmessage'])->name('countmessage');



Route::resource('promotions', PromotionController::class);
Route::post('add/{id}', [PromotionController::class, 'add'])->name('add');
Route::get('active/{promotion_id}/{plan_id}/{user_id}', [PromotionController::class, 'active'])->name('promotions.active');
Route::get('promotions/touch/{id}', [PromotionController::class, 'touch'])->name('promotions.touch');
Route::get('promotions/visible/{id}', [PromotionController::class, 'visible'])->name('promotions.visible');
Route::get('promotions/hidden/{id}', [PromotionController::class, 'hidden'])->name('promotions.hidden');


Route::get('addnewimg/{id}', [ImgpostController::class, 'addnewimg'])->name('addnewimg');
Route::post('addImage/{id}', [ImgpostController::class, 'addImage'])->name('addImage');
