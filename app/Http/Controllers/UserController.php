<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;



use App\Models\Bab;
use App\Models\Bannar;
use App\Models\Brand;
use App\Models\CartCon;
use App\Models\Cat;
use App\Models\Cart;
use App\Models\Currency;
use App\Models\Home;
use App\Models\Like;
use App\Models\Plan;
use App\Models\Promotion;

use App\Models\Offar;
use App\Models\Post;
use App\Models\Post_con;
use App\Models\User;
use App\Models\Coment;
use App\Models\Collection;
use App\Models\Collection_con;
use App\Models\Language;
use Stevebauman\Location\Facades\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $users = User::orderByDesc('user_id')->get();
        return view('admin.cp.user.user', compact('users'));
    }
    public function profile($user_id) {
        if (!Auth::check()) {
            return redirect('/user/login');
        }

        $user = Auth::user();
        $current_user_id = $user->user_id;

        // Check if the requested user_id matches the logged-in user
        if ($user_id != $current_user_id) {
            abort(403, 'Unauthorized');
        }

        if (session('body_css')) {
        } else {
            session()->put('body_css', 'dark_mode');
            session()->put('moon_icon', url('homecss/img/moon.png'));
        }

        if (session('home_page')) {
            $langauges = Language::where('id', session('language_id'))->orderByDesc('id')->get();
            $currencys = Currency::where('currencie_id', session('currencie_id'))->orderByDesc('currencie_id')->get();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('updated_at')->get();
            $all_cats = Cat::orderByDesc('updated_at')->get();
            $carts = Cart::where('user_id', $current_user_id)->get();
            $plans = Plan::get();
            $promotion_id = Promotion::where('user_id', $current_user_id);
            $promotions = Promotion::get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('post_id')->get();
            $users = User::get();
            $coments = Coment::where('shoo', 1)->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('post_id', 1)->orderByDesc('post_id')->get();
            $favs = Like::where('user_id', $current_user_id)->get();
            $lang_file = session('ramz');
        } else {
            session()->put('language_id', 1);
            session()->put('language_name', 'عربي');
            session()->put('ramz', 'Ar');
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
            $langauges = Language::where('id', session('id'))->orderByDesc('id')->get();
            $currencys = Currency::where('currencie_id', session('currencie_id'))->orderByDesc('is_active')->get();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $user_data = User::where('user_id', $current_user_id)->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_cats = Cat::orderByDesc('updated_at')->get();
            $plans = Plan::get();
            $favs = Like::where('user_id', $current_user_id)->get();
            $carts = Cart::where('user_id', $current_user_id)->get();
            $promotion_id = Promotion::where('user_id', $current_user_id);
            $promotions = Promotion::get();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('post_id')->get();
            $users = User::get();
            $coments = Coment::where('shoo', 1)->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('post_id', 1)->orderByDesc('post_id')->get();
            $lang_file = session('ramz');
        }

        return view('user.profile', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'coments',
            'users',
            'carts',
            'all_posts',
            'user_id',
            'plans',
            'favs',
            'promotions',
            'promotion_id',
            'homes'
        ));
    }
    public function cart_user() {
        if (session('body_css')) {
        } else {
            session()->put('body_css', 'dark_mode');
            session()->put('moon_icon', url('homecss/img/moon.png'));
        }
        if (session('home_page')) {
            $langauges = Language::where('id', session('language_id'))->orderByDesc('updated_at')->get();
            $currencys = Currency::where('currencie_id', session('currencie_id'))->orderByDesc('updated_at')->get();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_cats = Cat::orderByDesc('updated_at')->get();
            // $babs = Bab::where('is_active',1)->where('user_id',$user_id)->orderByDesc('updated_at')->get();
            $carts = Cart::where('user_id', $user_id)->get();
            $user_id = 0;
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            // $all_brands = Brand::where('is_active', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::get();
            $post_cons = Post_con::where('is_active', 1)->orderByDesc('updated_at')->get();
            $users = User::get();
            $plans = Plan::get();
            $promotion_id = Promotion::where('user_id', $user_id);
            $promotions = Promotion::get();
            $coments = Coment::where('shoo', 1)->get();
            // $all_offars = Offar::where('is_active', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('post_id', 1)->orderByDesc('post_id')->get();
            $lang_file = session('ramz');
        } else {
            session()->put('language_id', 1);
            session()->put('language_name', 'عربي');
            session()->put('ramz', 'Ar');
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
            $langauges = Language::where('id', session('language_id'))->orderByDesc('updated_at')->get();
            $currencys = Currency::where('currencie_id', session('currencie_id'))->orderByDesc('updated_at')->get();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $user_id = User::where('user_id', session('user_id'))->first();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_cats = Cat::orderByDesc('updated_at')->get();
            // $babs = Bab::where('is_active',1)->where('user_id',$user_id)->orderByDesc('updated_at')->get();
            $carts = Cart::where('user_id', $user_id)->get();
            $plans = Plan::get();
            $promotion_id = Promotion::where('user_id', $user_id);
            $promotions = Promotion::get();
            // $all_brands = Brand::where('is_active', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::get();
            $post_cons = Post_con::where('is_active', 1)->orderByDesc('updated_at')->get();
            $users = User::get();
            $coments = Coment::where('shoo', 1)->get();
            // $all_offars = Offar::where('is_active', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('post_id', 1)->orderByDesc('post_id')->get();
            $lang_file = session('ramz');
        }
        return view('user.cart_user', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            // 'all_brands',
            // 'all_offars',
            'post_cons',
            'coments',
            'users',
            'carts',
            'all_posts',
            'user_id',
            'carts',
            'favs',
            'plans',
            'promotions',
            'promotion_id'
        ));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function offline() {
        $id = session()->get('user_id');
        $userdhds = user::where('user_id', $id);
        $userdhds->update(['onlin' => '0']);
        session()->put('user_login', '0');

        return back();
    }
    public function online() {
        $id = session()->get('user_id');
        $userdhds = user::where('user_id', $id);
        $userdhds->update(['onlin' => '1']);
        session()->put('user_login', '1');

        return back();
    }

    public function create() {
        $all_langauges = Language::orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
        $user_id = 0;
        if (session('user_login') == '1') {
            $user_id = session('user_id');
        } elseif (session('user_login') == '0') {
            $session_id = Session::getId();
            $user_id = $session_id;
        }
        $carts = Cart::where('user_id', $user_id)->get();
        $plans = Plan::get();
        $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
        $home_id = Home::where('language_id', session('language_id'))->first();

        $favs = Like::where('user_id', $user_id)->get();


        return view('home.Ar.log_In', compact('all_langauges', 'home_id', 'all_currencys', 'user_id', 'carts', 'favs', 'plans', 'homes'));
    }
    public function store(Request $request) {
        $request->validate([
            'email' => 'required|email:rfc|unique:users|max:255',
            'name' => 'required|max:255',
            'phone' => 'Numeric|required|unique:users',
            'pass' => 'min:8|required|max:255'
        ]);
        $user = new user();
        $user->email = $request->email;
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->pass = Hash::make($request->pass);
        $user->save();

        return back();
    }
    public function show(user $user) {
    }
    public function edit(user $user) {
    }
    public function update(Request $request, $id) {
    }
    public function destroy(user $user) {
    }

    // public function login()
    // {
    //   return view('user.login');

    // }
    public function logingo_user(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'pass' => 'required|min:8|max:255'
        ], [
            'email.required' => __('auth.email_required'),
            'email.email' => __('auth.email_invalid'),
            'pass.required' => __('auth.password_required'),
            'pass.min' => __('auth.password_min', ['min' => 8]),
        ]);
        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ]);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $email = $request->input('email');
        $plainPassword = $request->input('pass');

        $user = User::where('email', $email)->first();

        if (!$user || !$this->checkUserPassword($plainPassword, $user)) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => __('auth.credentials_invalid')
                ]);
            }
            return redirect()->back()->withErrors([
                'email' => __('auth.credentials_invalid')
            ])->withInput();
        }

        if ($user->shoo == 0) {
            return response()->json([
                'success' => false,
                'message' => __('auth.account_inactive')
            ]);
        }

        // تحديث الجلسة ونقل بيانات العربة والمفضلة
        $session_id = Session::getId();
        $old_user_id = session('user_id');

        if ($old_user_id) {
            // نقل سلة التسوق
            Cart::where('user_id', $old_user_id)->update(['user_id' => $user->user_id]);
            CartCon::where('user_id', $old_user_id)->update(['user_id' => $user->user_id]);

            // نقل المفضلة
            Like::where('user_id', $old_user_id)->update(['user_id' => $user->user_id]);
        }

        // نقل البيانات المرتبطة برقم الجلسة الحالي
        Cart::where('session_id', $session_id)->update(['user_id' => $user->user_id]);
        Like::where('session_id', $session_id)->update(['user_id' => $user->user_id]);

        // تحديث حالة المستخدم
        $user->update(['onlin' => '1']);

        // حفظ بيانات المستخدم في الجلسة
        session()->put([
            'user_id' => $user->user_id,
            'email' => $user->email,
            'img_user' => $user->img,
            'phone' => $user->phone,
            'name' => $user->name,
            'user_login' => '1',
            'session_id' => $session_id,
            'ip_address' => request()->ip(),
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('auth.login_success'),
                'redirect' => url('/')
            ]);
        }

        return redirect('/');
    }

    public function logout_user() {
        $id = session('user_id');
        $userdhds = User::where('user_id', $id);
        $userdhds->update(['onlin' => '0']);
        session()->put('user_login', '0');
        return redirect()->route('cart.index');
    }
    public function editmyuser() {
        $user_id = User::where('user_id', session('user_id'))->first();

        $carts = Cart::where('user_id', $user_id)->get();
        $plans = Plan::get();
        $langauges = Language::where('id', session('language_id'))->orderByDesc('updated_at')->get();
        $currencys = Currency::where('currencie_id', session('currencie_id'))->orderByDesc('updated_at')->get();
        $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
        $home_id = Home::where('language_id', session('language_id'))->first();
        $favs = Like::where('user_id', $user_id)->get();
        $all_langauges = Language::orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('updated_at')->get();
        $all_cats = Cat::orderByDesc('updated_at')->get();
        // $babs = Bab::where('is_active',1)->where('user_id',$user_id)->orderByDesc('updated_at')->get();
        $carts = Cart::where('user_id', $user_id)->get();
        $plans = Plan::get();
        $promotion_id = Promotion::where('user_id', $user_id);
        $promotions = Promotion::get();
        // $all_brands = Brand::where('is_active', 1)->orderByDesc('updated_at')->get();
        $all_posts = Post::get();
        $post_cons = Post_con::where('is_active', 1)->orderByDesc('updated_at')->get();
        $users = User::get();
        $coments = Coment::where('shoo', 1)->get();
        // $all_offars = Offar::where('is_active', 1)->orderByDesc('updated_at')->get();
        $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
        $collection_cons = Collection_con::where('post_id', 1)->orderByDesc('post_id')->get();
        $favs = Like::where('user_id', $user_id)->get();
        // $Bannars = Bannar::where('is_active', 1)->where('shoo', 1)->orderByDesc('updated_at')->get();

        $promotion_id = Promotion::where('user_id', $user_id);
        $promotions = Promotion::get();
        $favs = Like::where('user_id', $user_id)->get();
        // $users = user::where('user_id',$id)->get();
        return view('user.update', compact(
            'user_id',
            // 'Bannars',
            'carts',
            'favs',
            'plans',
            'promotions',
            'promotion_id',
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            // 'all_brands',
            // 'all_offars',
            'post_cons',
            'coments',
            'users',
            'carts',
            'all_posts',
            'user_id',
            'favs',
            'plans',
            'promotions',
            'promotion_id'
        ));
    }
    public function updatemyuser(Request $request) {
        $request->validate([
            'email' => 'required|email:rfc|max:255',
            'name' => 'required|max:255',
            'phone' => 'Numeric|required'
        ]);
        $id = session('user_id');


        if ($request->pass == null) {
            $users = user::where('user_id', $id);
            $users->update([
                'name'    => $request->name,
                'phone'   => $request->phone,
                'email'   => $request->email,
            ]);
            session()->put('email', $request->email);
            session()->put('phone', $request->phone);
            session()->put('name', $request->name);
        } else {
            $users = user::where('user_id', $id);


            $users->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'pass' => Hash::make($request->pass)
            ]);
            session()->put('email', $request->email);
            session()->put('phone', $request->phone);
            session()->put('name', $request->name);
            session()->put('pass', $request->pass);
        }
        return back();
    }

    public function img(Request $request, string $id) {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $imgeee = $request->file('imges')->storeAs('users', $imageName, 'img');
        $users = user::where('user_id', $id)->get();
        foreach ($users as $key => $user) {
            $imgename = $user->img;
        }
        $imgeeedt = 'imgs/users/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $user = user::where('user_id', $id);
        $user->update([
            'img' => $imageName
        ]);

        return back();
    }
    public function updated($id) {
        $user = user::where('user_id', $id);
        $user->update(['updated' => time()]);
        return back();
    }
    public function updatedcoupon(Request $request) {
        $id = session('user_id');

        $user = user::where('user_id', $id);
        $user->update([
            'coupon' => $request->coupon,

        ]);
        return back();
    }

    /**
     * Check password against bcrypt (new) or SHA1 (legacy).
     * Auto-upgrades SHA1 hashes to bcrypt on successful match.
     */
    private function checkUserPassword(string $plaintext, User $user): bool
    {
        $hash = $user->pass;

        // Try bcrypt first (new format)
        if (Hash::check($plaintext, $hash)) {
            return true;
        }

        // Fallback to legacy SHA1
        if ($hash === sha1($plaintext)) {
            // Auto-upgrade to bcrypt
            $user->update(['pass' => Hash::make($plaintext)]);
            return true;
        }

        return false;
    }
}
