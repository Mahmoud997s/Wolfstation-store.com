<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\Brand;
use App\Models\Price;
use App\Models\Blogseo;
use App\Models\Order_con;
use App\Models\Order;
use Illuminate\Support\Facades\Session;

use App\Models\Option;
use App\Models\Select;
use App\Models\Cat;
use App\Models\Cart;
use App\Models\Currency;
use App\Models\Home;
use App\Models\Like;
use App\Models\Language;
use App\Models\Offar;
use App\Models\Post;
use App\Models\Plan;
use App\Models\Post_con;
use App\Models\User;
use App\Models\Coment;
use App\Models\Coupon;
use App\Models\Imgpost;
use App\Models\Bannar;
use App\Models\CartCon;
use App\Models\Post_con_in;
use Illuminate\Support\Facades\Cache;

use App\Models\Collection;
use App\Models\Collection_con;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class IndexController extends Controller
{
    public function deleteUnusedcat()
    {

        // المسار الذي يحتوي على صور القطط
        $imagePath = imgs_path('cats');

        // التأكد من أن المجلد يحتوي على صور
        if (!File::exists($imagePath)) {
            return redirect()->back()->with('error', 'المجلد غير موجود.');
        }

        // الحصول على جميع الصور في المجلد
        $allImages = File::allFiles($imagePath);

        // الحصول على أسماء الصور المستخدمة في قاعدة البيانات
        $usedImages = Cat::whereNotNull('img')->pluck('img')->toArray();

        // التحرك عبر جميع الصور في المجلد
        foreach ($allImages as $image) {
            // اسم الصورة
            $imageName = $image->getFilename();

            // التحقق مما إذا كانت الصورة غير موجودة في قاعدة البيانات
            if (!in_array($imageName, $usedImages)) {
                // حذف الصورة الغير مستخدمة
                File::delete($image->getPathname());
            }
        }

        return redirect()->back()->with('success', 'تم حذف الصور غير المستخدمة بنجاح.');
    }
    public function deleteUnusedpost()
    {

        // المسار الذي يحتوي على صور القطط
        $imagePath = imgs_path('posts');

        // التأكد من أن المجلد يحتوي على صور
        if (!File::exists($imagePath)) {
            return redirect()->back()->with('error', 'المجلد غير موجود.');
        }

        // الحصول على جميع الصور في المجلد
        $allImages = File::allFiles($imagePath);

        // الحصول على أسماء الصور المستخدمة في قاعدة البيانات
        $usedImages = Post::whereNotNull('img')->pluck('img')->toArray();

        // التحرك عبر جميع الصور في المجلد
        foreach ($allImages as $image) {
            // اسم الصورة
            $imageName = $image->getFilename();

            // التحقق مما إذا كانت الصورة غير موجودة في قاعدة البيانات
            if (!in_array($imageName, $usedImages)) {
                // حذف الصورة الغير مستخدمة
                File::delete($image->getPathname());
            }
        }

        return redirect()->back()->with('success', 'تم حذف الصور غير المستخدمة بنجاح.');
    }
    public function deleteUnusedbab()
    {

        // المسار الذي يحتوي على صور القطط
        $imagePath = imgs_path('babs');

        // التأكد من أن المجلد يحتوي على صور
        if (!File::exists($imagePath)) {
            return redirect()->back()->with('error', 'المجلد غير موجود.');
        }

        // الحصول على جميع الصور في المجلد
        $allImages = File::allFiles($imagePath);

        // الحصول على أسماء الصور المستخدمة في قاعدة البيانات
        $usedImages = Bab::whereNotNull('img')->pluck('img')->toArray();

        // التحرك عبر جميع الصور في المجلد
        foreach ($allImages as $image) {
            // اسم الصورة
            $imageName = $image->getFilename();

            // التحقق مما إذا كانت الصورة غير موجودة في قاعدة البيانات
            if (!in_array($imageName, $usedImages)) {
                // حذف الصورة الغير مستخدمة
                File::delete($image->getPathname());
            }
        }

        return redirect()->back()->with('success', 'تم حذف الصور غير المستخدمة بنجاح.');
    }
    public function deleteUnusedblog()
    {

        // المسار الذي يحتوي على صور القطط
        $imagePath = imgs_path('blogseos');

        // التأكد من أن المجلد يحتوي على صور
        if (!File::exists($imagePath)) {
            return redirect()->back()->with('error', 'المجلد غير موجود.');
        }

        // الحصول على جميع الصور في المجلد
        $allImages = File::allFiles($imagePath);

        // الحصول على أسماء الصور المستخدمة في قاعدة البيانات
        $usedImages = Blogseo::whereNotNull('img')->pluck('img')->toArray();

        // التحرك عبر جميع الصور في المجلد
        foreach ($allImages as $image) {
            // اسم الصورة
            $imageName = $image->getFilename();

            // التحقق مما إذا كانت الصورة غير موجودة في قاعدة البيانات
            if (!in_array($imageName, $usedImages)) {
                // حذف الصورة الغير مستخدمة
                File::delete($image->getPathname());
            }
        }

        return redirect()->back()->with('success', 'تم حذف الصور غير المستخدمة بنجاح.');
    }

    public function toto()
    {
        $this->deleteUnusedcat();
        $this->deleteUnusedpost();
        $this->deleteUnusedblog();
        $this->deleteUnusedbab();
        return redirect()->back();
    }
    public function change_setting_home(Request $request)
    {
        session()->put('home_page', 1);
        $langauges = Language::where('id', $request->language)->first();
        session()->put('language_id', $langauges->language_id);
        session()->put('ramz', $langauges->ramz);
        $currencys = Currency::where('currencie_id', $request->currency)->first();
        session()->put('currencie_id', $currencys->currencie_id);
        session()->put('currencie_name', $currencys->name);
        session()->put('currencie_cost', $currencys->cost);
        session()->put('currencie_logo', $currencys->logo);
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('تم تحديث الإعدادات بنجاح')
            ]);
        }
        return redirect()->back();
    }

    public function error404()
    {
        $current_user_id = 0;
        if (session('user_login') == '1') {
            $current_user_id = session('user_id');
        } elseif (session('user_login') == '0') {
            $current_user_id = Session::getId();
        }

        if (session('body_css')) {
        } else {
            session()->put('body_css', 'dark_mode');
            session()->put('moon_icon', url('homecss/img/moon.png'));
        }
        if (session('home_page')) {
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $newposts = Post::where('is_active', 1)->orderByDesc('updated_at')->paginate(3);
            $user_id = User::where('user_id', $current_user_id)->first();
            $users = User::get();
            $carts = Cart::where('user_id', $current_user_id)->get();
            $favs = Like::where('user_id', $current_user_id)->get();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $Bannars = Bannar::where('instok', 1)->where('shoo', 1)->orderByDesc('updated_at')->get();

            $lang_file = session('ramz');
        } else {
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $newposts = Post::where('is_active', 1)->orderByDesc('updated_at')->paginate(3);

            $users = User::get();
            $carts = Cart::where('user_id', $current_user_id)->get();
            $favs = Like::where('user_id', $current_user_id)->get();
            $user_id = User::where('user_id', $current_user_id)->first();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $Bannars = Bannar::where('instok', 1)->where('shoo', 1)->orderByDesc('updated_at')->get();
        }
        return view('home.ar.index', compact(
            'collections',
            'Bannars',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'newposts',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_babs',
            'all_brands',
            'all_posts',
            'all_offars',
            'coments',
            'users',
            'user_id',
            'carts',
            'favs'
        ), [], 404);
    }
    public function mode()
    {
        session()->put('body_css', 'dark_mode');
        session()->put('btmode', 'checked');
        session()->put('moon_icon', url('homecss/img/moon.png'));
        
        return response()->json([
            'success' => true,
            'message' => __('تم تفعيل الوضع الليلي')
        ]);
    }



    public function sharekat()
    {
        $this->initSession();

        $lang_file = session('ramz');
        $language_id = session('language_id');
        $currencie_id = session('currencie_id');
        $user_id = $this->getUserId();
        $langauges = Cache::remember("lang_$language_id", 60, function () use ($language_id) {
            return Language::where('id', $language_id)->orderByDesc('id')->get();
        });

        $currencys = Cache::remember("curr_$currencie_id", 60, function () use ($currencie_id) {
            return Currency::where('currencie_id', $currencie_id)->orderByDesc('updated_at')->get();
        });

        $homes = Cache::remember("homes_$language_id", 60, function () use ($language_id) {
            return Home::where('language_id', $language_id)->orderByDesc('updated_at')->get();
        });

        $home_id = Cache::remember("home_id_$language_id", 60, function () use ($language_id) {
            return Home::where('language_id', $language_id)->first();
        });

        $all_langauges = Cache::remember('all_languages', 60, function () {
            return Language::orderByDesc('id')->get();
        });

        $all_currencys = Cache::remember('all_currencies', 60, function () {
            return Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        });

        $all_cats = Cat::where('instok', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();


        $all_babs = Cache::remember('all_babs', 60, function () {
            return Bab::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $all_brands = Cache::remember('all_brands', 60, function () {
            return Brand::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $all_posts = Cache::remember('all_posts', 60, function () {
            return Post::where('is_active', 1)->orderByDesc('updated_at')->get();
        });
        $users = Cache::remember('all_users', 60, function () {
            return User::get();
        });

        $user_data = Cache::remember("user_{$user_id}", 60, function () use ($user_id) {
            return User::where('user_id', $user_id)->first();
        });

        $carts = Cart::where('user_id', $user_id)->get();
        $favs = Like::where('user_id', $user_id)->get();

        $coments = Cache::remember('coments', 60, function () {
            return Coment::where('shoo', 1)->get();
        });

        $all_offars = Cache::remember('all_offars', 60, function () {
            return Offar::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $collections = Cache::remember('collections', 60, function () {
            return Collection::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $collection_cons = Cache::remember('collection_cons', 60, function () {
            return Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        return view('home.En.sharekat', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_babs',
            'all_brands',
            'all_posts',
            'all_offars',
            'coments',
            'users',
            'user_data',
            'carts',
            'favs'
        ));
    }

    public function category($cat_id)
    {
        $this->initSession();

        $languageId = session('language_id');
        $currencyId = session('currencie_id');
        $user_id = $this->getUserId();
        $lang_file = session('ramz');

        // مفتاح الكاش لكل استعلام (مهم يكون فريد لكل بيانات)
        $cacheKeys = [
            'languages' => "languages_{$languageId}",
            'currencies' => "currencies_{$currencyId}",
            'homes' => "homes_{$languageId}",
            'home_id' => "home_id_{$languageId}",
            'all_languages' => 'all_languages_instock',
            'all_currencies' => 'all_currencies_instock',
            'cats' => "cats_{$cat_id}",
            'all_babs' => "all_babs_{$cat_id}",
            'all_brands' => "all_brands_{$cat_id}",
            'all_posts' => "all_posts_{$cat_id}",
            'users' => 'all_users',
            'user_id' => "user_{$user_id}",
            'carts' => "carts_{$user_id}",
            'favs' => "favs_{$user_id}",
            'coments' => 'coments_shoo_1',
            'all_offars' => 'all_offars_instock',
            'collections' => 'collections_instock',
            'collection_cons' => 'collection_cons_instock',
        ];

        $languages = Cache::remember($cacheKeys['languages'], 600, function () use ($languageId) {
            return Language::where('id', $languageId)->orderByDesc('id')->get();
        });

        $currencys = Cache::remember($cacheKeys['currencies'], 600, function () use ($currencyId) {
            return Currency::where('currencie_id', 1)->orderByDesc('updated_at')->get();
        });

        $homes = Cache::remember($cacheKeys['homes'], 600, function () use ($languageId) {
            return Home::where('language_id', $languageId)->orderByDesc('updated_at')->get();
        });

        $home_id = Cache::remember($cacheKeys['home_id'], 600, function () use ($languageId) {
            return Home::where('language_id', $languageId)->first();
        });

        $all_langauges = Cache::remember($cacheKeys['all_languages'], 600, function () {
            return Language::orderByDesc('updated_at')->get();
        });

        $all_currencys = Cache::remember($cacheKeys['all_currencies'], 600, function () {
            return Currency::where('is_active', 1)->orderByDesc('updated_at')->get();
        });

        $cats = Cache::remember($cacheKeys['cats'], 600, function () use ($cat_id) {
            return Cat::where('instok', 1)->where('cat_id', $cat_id)->orderByDesc('updated_at')->get();
        });

        $all_babs = Bab::where('shoo', 1)->where('cat_id', $cat_id)->orderByDesc('updated_at')->get();


        $all_brands = Cache::remember($cacheKeys['all_brands'], 600, function () use ($cat_id) {
            return Brand::where('instok', 1)->where('cat_id', $cat_id)->orderByDesc('updated_at')->get();
        });

        $all_posts = Cache::remember($cacheKeys['all_posts'], 600, function () use ($cat_id) {
            return Post::where('is_active', 1)->where('cat_id', $cat_id)->orderByDesc('updated_at')->get();
        });

        $users = Cache::remember($cacheKeys['users'], 600, function () {
            return User::all();
        });

        $user_id = Cache::remember($cacheKeys['user_id'], 600, function () use ($user_id) {
            return User::where('user_id', $user_id)->first();
        });

        $carts = Cache::remember($cacheKeys['carts'], 600, function () use ($user_id) {
            return Cart::where('user_id', $user_id)->get();
        });

        $favs = Cache::remember($cacheKeys['favs'], 600, function () use ($user_id) {
            return Like::where('user_id', $user_id)->get();
        });

        $coments = Cache::remember($cacheKeys['coments'], 600, function () {
            return Coment::where('shoo', 1)->get();
        });

        $all_offars = Cache::remember($cacheKeys['all_offars'], 600, function () {
            return Offar::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $collections = Cache::remember($cacheKeys['collections'], 600, function () {
            return Collection::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $collection_cons = Cache::remember($cacheKeys['collection_cons'], 600, function () {
            return Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        return view('home.' . $lang_file . '.category', compact(
            'collections',
            'collection_cons',
            'languages',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'cats',
            'all_babs',
            'all_brands',
            'all_posts',
            'all_offars',
            'coments',
            'users',
            'carts',
            'favs',
            'user_id'
        ));
    }
    public function about()
    {
        if (session('body_css')) {
        } else {
            session()->put('body_css', 'dark_mode');
            session()->put('moon_icon', url('homecss/img/moon.png'));
        }
        if (session('home_page')) {
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('updated_at')->get();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $users = User::get();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $lang_file = session('ramz');
        } else {
            session()->put('language_id', 1);
            session()->put('ramz', 'Ar');
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $users = User::get();
            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $lang_file = session('ramz');
        }
        return view('home.En.about', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_babs',
            'all_brands',
            'all_posts',
            'all_offars',
            'coments',
            'users',
            'user_id',
            'carts',
            'favs'
        ));
    }
    public function return()
    {
        if (session('body_css')) {
        } else {
            session()->put('body_css', 'dark_mode');
            session()->put('moon_icon', url('homecss/img/moon.png'));
        }
        if (session('home_page')) {
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $users = User::get();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $lang_file = session('ramz');
        } else {
            session()->put('language_id', 1);
            session()->put('ramz', 'Ar');
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $users = User::get();
            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $lang_file = session('ramz');
        }
        return view('home.En.return_policy', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_babs',
            'all_brands',
            'all_posts',
            'all_offars',
            'coments',
            'users',
            'user_id',
            'carts',
            'favs'
        ));
    }
    public function contact_us()
    {
        if (!session('body_css')) {
            session()->put('body_css', 'dark_mode');
            session()->put('moon_icon', url('homecss/img/moon.png'));
        }
        dd(session('home_page'));

        if (session('home_page')) {
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $users = User::get();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $lang_file = session('ramz');
        } else {
            session()->put('language_id', 1);
            session()->put('ramz', 'Ar');
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $users = User::get();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $lang_file = session('ramz');
        }
        return view('home.' . $lang_file . '.contact_us', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_babs',
            'all_brands',
            'all_posts',
            'all_offars',
            'coments',
            'users',
            'user_id',
            'carts',
            'favs'
        ));
    }
    public function group($bab_id)
    {
        $this->initSession();

        // بيانات السيشن
        $languageId = session('language_id');
        $currencyId = session('currencie_id');
        $userId = $this->getUserId();
        $lang_file = session('ramz');
        $cacheTime = 600;

        // استعلامات بالكاش
        $langauges = Cache::remember(
            "languages_{$languageId}",
            $cacheTime,
            fn() =>
            Language::where('id', $languageId)->orderByDesc('id')->get()
        );

        $currencys = Cache::remember(
            "currencies_{$currencyId}",
            $cacheTime,
            fn() =>
            Currency::where('currencie_id', $currencyId)->orderByDesc('updated_at')->get()
        );

        $homes = Cache::remember(
            "homes_{$languageId}",
            $cacheTime,
            fn() =>
            Home::where('language_id', $languageId)->orderByDesc('updated_at')->get()
        );

        $home_id = Cache::remember(
            "home_id_{$languageId}",
            $cacheTime,
            fn() =>
            Home::where('language_id', $languageId)->first()
        );

        $all_langauges = Cache::remember(
            'all_languages_instock',
            $cacheTime,
            fn() =>
            Language::orderByDesc('updated_at')->get()
        );

        $all_currencys = Cache::remember(
            'all_currencies_instock',
            $cacheTime,
            fn() =>
            Currency::where('is_active', 1)->orderByDesc('updated_at')->get()
        );

        $all_cats = Cache::remember(
            'all_cats',
            $cacheTime,
            fn() =>
            Cat::orderByDesc('updated_at')->get()
        );

        $babs = Cache::remember(
            "babs_{$bab_id}",
            $cacheTime,
            fn() =>
            Bab::where('instok', 1)->where('bab_id', $bab_id)->orderByDesc('updated_at')->get()
        );

        $all_babs = Cache::remember(
            'all_babs_instock',
            $cacheTime,
            fn() =>
            Bab::where('instok', 1)->orderByDesc('updated_at')->get()
        );

        $all_brands = Cache::remember(
            'all_brands_instock',
            $cacheTime,
            fn() =>
            Brand::where('instok', 1)->orderByDesc('updated_at')->get()
        );

        $all_posts = Post::where('is_active', 1)->where('bab_id', $bab_id)->orderByDesc('updated_at')->get();

        $coments = Cache::remember(
            'coments_shoo',
            $cacheTime,
            fn() =>
            Coment::where('shoo', 1)->get()
        );

        $all_offars = Cache::remember(
            'all_offars_instock',
            $cacheTime,
            fn() =>
            Offar::where('instok', 1)->orderByDesc('updated_at')->get()
        );

        $collections = Cache::remember(
            'collections_instock',
            $cacheTime,
            fn() =>
            Collection::where('instok', 1)->orderByDesc('updated_at')->get()
        );

        $collection_cons = Cache::remember(
            'collection_cons_instock',
            $cacheTime,
            fn() =>
            Collection_con::where('instok', 1)->orderByDesc('updated_at')->get()
        );

        $users = Cache::remember(
            'all_users',
            $cacheTime,
            fn() =>
            User::all()
        );

        // استعلامات بدون كاش لأنها مرتبطة بالمستخدم
        $carts = Cart::where('user_id', $userId)->get();
        $favs = Like::where('user_id', $userId)->get();
        $user_id = User::where('user_id', $userId)->first();

        return view('home.' . $lang_file . '.group', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_babs',
            'babs',
            'all_brands',
            'all_posts',
            'all_offars',
            'coments',
            'users',
            'carts',
            'favs',
            'user_id'
        ));
    }

    public function profile($post_id)
    {
        if (session('body_css')) {
        } else {
            session()->put('body_css', 'root');
            session()->put('moon_icon', url('homecss/img/sun.png'));
        }
        if (session('home_page')) {
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::orderByDesc('updated_at')->get();

            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }

            // $babs = Bab::where('instok',1)->where('user_id',$user_id)->orderByDesc('updated_at')->get();
            $carts = Cart::where('user_id', $user_id)->get();

            $favs = Like::where('user_id', $user_id)->get();

            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->where('post_id', $post_id)->orderByDesc('updated_at')->get();
            $users = User::get();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $lang_file = session('ramz');
        } else {
            session()->put('language_id', 1);
            session()->put('ramz', 'Ar');
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }

            $all_cats = Cat::orderByDesc('updated_at')->get();
            // $babs = Bab::where('instok',1)->where('user_id',$user_id)->orderByDesc('updated_at')->get();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->where('post_id', $post_id)->orderByDesc('updated_at')->get();
            $users = User::get();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $lang_file = session('ramz');
        }
        return view('home.' . $lang_file . '.profile', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_brands',
            'all_offars',
            'coments',
            'users',
            'carts',
            'all_posts',
            'favs',
            'user_id'
        ));
    }
    public function Product($post_id)
    {
        $this->initSession();
        if (!session('home_page')) {
            session()->put('post_id', $post_id);
        }

        // بيانات من السيشن
        $languageId = session('language_id');
        $currencyId = session('currencie_id');
        $userId = $this->getUserId();
        $lang_file = session('ramz');

        // مفاتيح الكاش
        $cacheTime = 600; // 10 دقائق
        $postsKey = "post_{$post_id}";
        $postCoKey = "post_co_{$post_id}";

        // الكاش للاستعلامات الثقيلة
        $langauges = Cache::remember("languages_{$languageId}", $cacheTime, function () use ($languageId) {
            return Language::where('id', $languageId)->orderByDesc('id')->get();
        });

        $currencys = Cache::remember("currencies_{$currencyId}", $cacheTime, function () use ($currencyId) {
            return Currency::where('currencie_id', 1)->orderByDesc('updated_at')->get();
        });

        $homes = Cache::remember("homes_{$languageId}", $cacheTime, function () use ($languageId) {
            return Home::where('language_id', $languageId)->orderByDesc('updated_at')->get();
        });

        $home_id = Cache::remember("home_id_{$languageId}", $cacheTime, function () use ($languageId) {
            return Home::where('language_id', $languageId)->first();
        });

        $user_id = Cache::remember("user_{$userId}", $cacheTime, function () use ($userId) {
            return User::where('user_id', $userId)->first();
        });

        $all_langauges = Cache::remember('all_languages_instock', $cacheTime, function () {
            return Language::orderByDesc('updated_at')->get();
        });

        $all_currencys = Cache::remember("all_currencies", $cacheTime, function () {
            return Currency::where('is_active', 1)->orderByDesc('updated_at')->get();
        });

        $all_cats = Cache::remember('all_cats', $cacheTime, function () {
            return Cat::orderByDesc('updated_at')->get();
        });

        $all_babs = Cache::remember('all_babs', $cacheTime, function () {
            return Bab::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $all_brands = Cache::remember('all_brands', $cacheTime, function () {
            return Brand::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $posts = Cache::remember($postsKey, $cacheTime, function () use ($post_id) {
            return Post::where('is_active', 1)->where('post_id', $post_id)->orderByDesc('updated_at')->get();
        });

        $all_posts = Cache::remember('all_posts_instock', $cacheTime, function () {
            return Post::where('is_active', 1)->orderByDesc('updated_at')->get();
        });

        $users = Cache::remember('all_users', $cacheTime, function () {
            return User::all();
        });

        $coments = Cache::remember('coments_shoo', $cacheTime, function () {
            return Coment::where('shoo', 1)->get();
        });

        $all_offars = Cache::remember('all_offars', $cacheTime, function () {
            return Offar::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $collections = Cache::remember('collections_instock', $cacheTime, function () {
            return Collection::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $collection_cons = Cache::remember('collection_cons', $cacheTime, function () {
            return Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
        });

        $imgposts = Cache::remember('imgposts', $cacheTime, function () {
            return Imgpost::all();
        });

        $prices = Cache::remember('prices', $cacheTime, function () {
            return Price::orderByDesc('updated_at')->get();
        });

        // بيانات خاصة بالمستخدم (ما نحطها بالكاش لأنها متغيرة)
        $favs = Like::where('user_id', $userId)->get();
        $carts = Cart::where('user_id', $userId)->get();
        $cartcons = CartCon::where('user_id', $userId)->get();
        $post_con_ins = Post_con_in::all();

        return view('home.' . $lang_file . '.Product', compact(
            'collections',
            'prices',
            'imgposts',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_babs',
            'all_brands',
            'all_posts',
            'posts',
            'all_offars',
            'post_co',
            'coments',
            'users',
            'user_id',
            'carts',
            'favs',
            'post_con_ins',
            'cartcons'
        ));
    }


    public function checkout()
    {
        if (session('body_css')) {
        } else {
            session()->put('body_css', 'root');
            session()->put('moon_icon', url('homecss/img/sun.png'));
        }

        // توجيه الزائر للاختيار بين التسجيل أو الإكمال كضيف
        if (session('user_login') != '1' && session('guest_token') != 'active') {
            $lang_code = session('ramz') ?? 'Ar';
            // Fallback to Ar if En file doesn't exist yet, but assuming structure implies Ar is primary
            return view('home.Ar.login_or_guest');
        }

        if (session('home_page')) {
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::orderByDesc('updated_at')->get();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $users = User::get();
            $coments = Coment::where('shoo', 1)->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $plans = Plan::get();
            $coupons = Coupon::get();

            $lang_file = session('ramz');
        } else {
            session()->put('language_id', 1);
            session()->put('ramz', 'Ar');
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();

            $all_cats = Cat::orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $users = User::get();
            $coments = Coment::where('shoo', 1)->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $plans = Plan::get();
            $coupons = Coupon::get();

            $lang_file = session('ramz');
        }
        return view('user.checkout', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_posts',
            'coments',
            'users',
            'user_id',
            'carts',
            'favs',
            'plans',
            'coupons'
        ));
    }


    public function ajax($id)
    {
        session()->put('language_id', 1);
        session()->put('ramz', 'Ar');
        $lang_file = session('ramz');
        $post_con_ins = Post_con_in::where('post_con_id', $id)->get();

        $prices = Price::orderByDesc('updated_at')->where('post_con_id', $id)->get();
        return view('home.' . $lang_file . '.ajax', compact('prices', 'post_con_ins'));
    }
    public function ajaxnew($id)
    {
        session()->put('language_id', 1);
        session()->put('ramz', 'Ar');
        $lang_file = session('ramz');
        $selects = Select::where('post_con_id', $id)->orderByDesc('updated_at')->get();

        $options = Option::orderByDesc('updated_at')->get();
        return view('home.' . $lang_file . '.ajaxnew', compact('options', 'selects'));
    }


    public function alfatoora($order_id)
    {
        session()->put('language_id', 1);
        session()->put('ramz', 'Ar');
        $lang_file = session('ramz');
        $order = Order::where('order_id', $order_id)->first();

        if (!$order) {
            abort(404, 'Order not found');
        }

        // تعليق: بوابة حماية (Hard Gate) لضمان عدم عرض الفاتورة بدون إثبات دفع
        // نعيد التوجيه لصفحة الرفع إذا كان الحقل فارغاً
        if (empty($order->img_pay)) {
            return redirect()->route('upload_proof', $order_id);
        }

        $order_cons = Order_con::where('order_id', $order_id)->get();
        $step = (int) $order->track;

        // Required for layout
        $all_langauges = Language::orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
        $homes = Home::where('language_id', 1)->orderByDesc('updated_at')->get();
        $home_id = Home::where('language_id', 1)->first();

        // Check for missing delivery files or images
        foreach ($order_cons as $item) {
            if (empty($item->img_post)) {
                $item->img_post = 'default_product.png'; // Fallback image
            }
        }

        return view('home.' . $lang_file . '.alfatoora', compact('order_cons', 'order', 'step', 'all_langauges', 'all_currencys', 'homes', 'home_id'));
    }
    public function manual_pay()
    {
        session()->put('language_id', 1);
        session()->put('ramz', 'Ar');
        $lang_file = session('ramz');

        // Required for layout
        $all_langauges = Language::orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
        $homes = Home::where('language_id', 1)->orderByDesc('updated_at')->get();
        $home_id = Home::where('language_id', 1)->first();

        // تمرير بيانات السلة (المنتجات + السعر الإجمالي)
        $user_id = Auth::id() ?? session('user_id');
        $carts = collect();
        $total = 0;
        $subTotal = 0;

        if ($user_id) {
            $carts = Cart::where('user_id', $user_id)->with('post')->get();
            foreach ($carts as $cart) {
                $basePrice = $cart->cost ?: ($cart->post ? $cart->post->le : 0);
                $subTotal += ($basePrice + (float) ($cart->options_extra ?? 0)) * $cart->add;
            }
        }

        $total = $subTotal;
        $discountValue = 0;
        $appliedCoupon = session('applied_coupon');

        if ($appliedCoupon) {
            if ($appliedCoupon['type'] === 'percentage') {
                $discountValue = $total * ($appliedCoupon['cost'] / 100);
            } else {
                $discountValue = $appliedCoupon['cost'];
            }
            if ($discountValue > $total) {
                $discountValue = $total;
            }
            $total -= $discountValue;
        }

        // جلب آخر طلب للمستخدم لعرض رقمه
        $order = Order::where('user_id', $user_id)->orderByDesc('order_id')->first();

        $currencyCost = session('currencie_cost', 1);
        $currencyName = session('currencie_name', 'USD');

        return view('home.' . $lang_file . '.manual_pay', compact('carts', 'total', 'subTotal', 'discountValue', 'currencyCost', 'currencyName', 'order', 'all_langauges', 'all_currencys', 'homes', 'home_id', 'user_id'));
    }

    public function upload_proof($order_id)
    {
        session()->put('language_id', 1);
        session()->put('ramz', 'Ar');
        $lang_file = session('ramz');

        $order = Order::where('order_id', $order_id)->first();
        if (!$order) {
            abort(404, 'Order not found');
        }

        // لو العميل رفع الإيصال مسبقاً، لا يسمح بالرجوع - يحوّل للفاتورة مباشرة
        if ($order->img_pay) {
            return redirect()->route('alfatoora', $order->order_id)->with('info', 'تم إرسال إثبات الدفع مسبقاً');
        }

        return view('home.' . $lang_file . '.upload_proof', compact('order'));
    }
    public function wolf_station_full_final()
    {
        session()->put('language_id', 1);
        session()->put('ramz', 'Ar');
        $lang_file = session('ramz');

        return view('home.' . $lang_file . '.wolf_station_full_final');
    }

    public function final_linked_invoice_fully_linked($order_id)
    {
        session()->put('language_id', 1);
        session()->put('ramz', 'Ar');
        $lang_file = session('ramz');
        $order = Order::where('order_id', $order_id)->first();

        if (!$order) {
            abort(404, 'Order not found');
        }

        $order_cons = Order_con::where('order_id', $order_id)->get();
        $order_con = $order_cons->first();
        $step = (int) $order->track;

        return view('home.' . $lang_file . '.final-linked-invoice-fully-linked', compact('order_con', 'order', 'step', 'order_cons'));
    }
    private function initSession()
    {
        if (!session('body_css')) {
            session()->put('body_css', 'root');
            session()->put('moon_icon', url('homecss/img/sun.png'));
        }

        if (!session('home_page')) {
            session()->put('language_id', 1);
            session()->put('ramz', 'Ar');
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
        }
    }

    private function getUserId()
    {
        if (session('user_login') == '1') {
            return session('user_id');
        } elseif (session('user_login') == '0') {
            return Session::getId();
        }
        return 0;
    }
}
