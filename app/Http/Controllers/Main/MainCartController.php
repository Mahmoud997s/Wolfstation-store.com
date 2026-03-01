<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;
use App\Models\Language;
use App\Models\Currency;
use App\Models\Post;
use App\Models\Cart;
use App\Models\Home;
use App\Models\Coupon;
use App\Models\PostOptionOption;
use Illuminate\Support\Facades\Session;

class MainCartController extends Controller
{
    /**
     * ✅ ميثود متوافقة مع الـ AJAX القديم لإضافة منتج للسلة (GET)
     */
    public function addcartpost(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'يجب تسجيل الدخول'], 401);
        }

        $user_id = Auth::id();
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['success' => false, 'message' => 'المنتج غير موجود'], 404);
        }

        // ✅ معالجة الخيارات (نفس منطق store للتوافقية)
        $options = $request->input('options', []);
        $optionsExtra = 0;
        $optionsJson = [];
        $optionsHash = null;

        if (!empty($options)) {
            foreach ($options as $key => $values) {
                $valuesArray = is_array($values) ? $values : [$values];
                if (strpos($key, 'opt_') === 0) {
                    $selectedOpts = [];
                    foreach ($valuesArray as $val) {
                        $optItem = PostOptionOption::with('postOption')->find($val);
                        if ($optItem) {
                            $selectedOpts[] = [
                                'name' => $optItem->name,
                                'price' => (float) $optItem->price,
                                'type' => 'paid'
                            ];
                            $optionsExtra += (float) $optItem->price;
                            $parentName = $optItem->postOption->name;
                        }
                    }
                    if (!empty($selectedOpts) && isset($parentName)) {
                        $parentName = trim($parentName);
                        if (!isset($optionsJson[$parentName])) {
                            $optionsJson[$parentName] = [];
                        }
                        $optionsJson[$parentName] = array_merge($optionsJson[$parentName], $selectedOpts);
                    }
                } else {
                    $optionsJson[$key] = count($valuesArray) == 1 ? $valuesArray[0] : $valuesArray;
                }
            }
            ksort($optionsJson);
            $optionsHash = hash('sha256', json_encode($optionsJson));
        }

        $existingCart = Cart::where('user_id', $user_id)
            ->where('post_id', $id)
            ->where('options_hash', $optionsHash)
            ->first();

        if ($existingCart) {
            $existingCart->add += 1;
            $existingCart->save();
        } else {
            $cart = new Cart();
            $cart->user_id = $user_id;
            $cart->post_id = $id;
            $cart->add = 1;
            // TRY le FIRST, THEN cost, ensuring it's numeric
            $rawCost = $post->le ?: ($post->cost ?: 0);
            $cart->cost = is_numeric($rawCost) ? $rawCost : 0;
            $cart->options_json = $optionsJson;
            $cart->options_hash = $optionsHash;
            $cart->options_extra = $optionsExtra;
            $cart->save();
        }

        $count = Cart::where('user_id', $user_id)->count();
        Session::put('countcart', $count);

        $acceptsJson = request()->wantsJson() || request()->header('Accept') === 'application/json';
        if ($acceptsJson) {
            return response()->json([
                'success' => true,
                'message' => 'تمت إضافة المنتج للسلة',
                'count'   => $count,
                'post_id' => (int) $id,
                'action'  => $existingCart ? 'updated' : 'added',
            ]);
        }

        return $count;
    }

    /**
     * ✅ ميثود متوافقة لإضافة منتج للمفضلة (GET)
     */
    public function addfavtpost($id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'يجب تسجيل الدخول'], 401);
        }

        $user_id = Auth::id();
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['success' => false, 'message' => 'المنتج غير موجود'], 404);
        }

        $existingLike = Like::where('user_id', $user_id)
            ->where('post_id', $id)
            ->first();

        if (!$existingLike) {
            $like = new Like();
            $like->user_id = $user_id;
            $like->post_id = $id;
            $like->save();
        }

        $count = Like::where('user_id', $user_id)->count();
        return $count;
    }

    public function checkCoupon(Request $request)
    {
        $code = $request->input('code');

        if (!$code) {
            return response()->json(['success' => false, 'message' => 'يرجى إدخال الكوبون']);
        }

        // البحث عن الكوبون
        $coupon = Coupon::where('code', 'LIKE', $code)->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'الكوبون غير صحيح']);
        }

        // التحقق من تفعيل الكوبون من قبل الإدارة
        if (empty($coupon->shoo)) {
            return response()->json(['success' => false, 'message' => 'الكود صحيح لكنه غير مفعل في لوحة التحكم (القسم: القسائم -> تفعيل)']);
        }

        // التحقق من تاريخ الانتهاء
        if (!empty($coupon->end)) {
            $expiry = strtotime($coupon->end);
            if ($expiry !== false && $expiry < time()) {
                return response()->json(['success' => false, 'message' => 'الكوبون منتهي الصلاحية']);
            }
        }

        // ✅ حفظ الكوبون في الـ Session
        session()->put('applied_coupon', [
            'code' => $coupon->code,
            'cost' => $coupon->cost,
            'type' => $coupon->type ?? 'percentage'
        ]);

        return response()->json([
            'success' => true,
            'discount_value' => $coupon->cost, // قيمة الخصم
            'discount_type' => $coupon->type ?? 'percentage', // نوع الخصم (افتراضي percentage إذا لم يتم تحديث الكوبونات القديمة)
            'message' => 'تم تطبيق الكوبون بنجاح'
        ]);
    }

    public function index()
    {
        if (!Auth::check()) {
            return redirect('/user/login');
        }
        $user = Auth::user();
        $user_id = $user->user_id;
        $currencie_id = Session::get('currencie_id', session('currencie_id'));

        $language_id = Session::get('language_id', 1);
        $home_id = Home::where('language_id', $language_id)->first();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('updated_at')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        $current_lang = Language::where('id', $language_id)->first();

        $cart = Cart::where('user_id', $user_id)
            ->with([
                'post' => function ($query) {
                    $query->with([
                        'prices' => function ($q) {
                            $q->where('is_active', 1);
                        },
                        'imgposts',
                        'postOptions' => function ($q) {
                            $q->with(['options', 'inputs', 'selects']);
                        }
                    ]);
                }
            ])
            ->get();

        $cart_count = $cart->count();
        $fav_count = Like::where('user_id', $user_id)->count();

        $currency = Currency::where('currencie_id', $currencie_id)->first();
        // ✅ تعليق عربي: حساب إجمالي السلة بناءً على السعر (أساسي + إضافي) مضروباً في الكمية
        $cart_total = $cart->sum(function ($item) {
            return $item->total_price * $item->add;
        });

        $converted_total = $currency ? $cart_total / $currency->cost : $cart_total;

        Session::put('countcart', $cart_count);

        $homes = Home::where('language_id', $language_id)->orderByDesc('updated_at')->get();

        return view('home.cart', compact(
            'home_id',
            'cart',
            'currency',
            'all_langauges',
            'all_currencys',
            'homes',
            'current_lang',
            'cart_count',
            'fav_count',
            'cart_total',
            'converted_total'
        ));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }

        $user_id = Auth::id();

        $request->validate([
            'post_id' => 'required|exists:posts,post_id',
            'options' => 'nullable|array', // ✅ تعليق عربي: التحقق من وجود الخيارات كمصفوفة
        ]);

        $postId = $request->input('post_id');
        $post = Post::find($postId);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود'
            ], 404);
        }

        try {
            // ✅ تعليق عربي: معالجة الخيارات، حساب السعر الإضافي، وإنشاء الهاش لمنع التكرار
            $options = $request->input('options', []);
            $optionsExtra = 0;
            $optionsJson = [];
            $optionsHash = null;

            if (!empty($options)) {
                // كود عربي: جلب تفاصيل كل خيار من قاعدة البيانات لحفظها في JSON بشكل مفصل للعرض
                foreach ($options as $key => $values) {
                    $valuesArray = is_array($values) ? $values : [$values];

                    if (strpos($key, 'opt_') === 0) {
                        $selectedOpts = [];
                        foreach ($valuesArray as $val) {
                            $optItem = PostOptionOption::with('postOption')->find($val);
                            if ($optItem) {
                                $selectedOpts[] = [
                                    'name' => $optItem->name,
                                    'price' => (float) $optItem->price,
                                    'type' => 'paid'
                                ];
                                $optionsExtra += (float) $optItem->price;
                                $parentName = $optItem->postOption->name;
                            }
                        }

                        if (!empty($selectedOpts) && isset($parentName)) {
                            $parentName = trim($parentName);
                            if (!isset($optionsJson[$parentName])) {
                                $optionsJson[$parentName] = [];
                            }
                            $optionsJson[$parentName] = array_merge($optionsJson[$parentName], $selectedOpts);
                        }
                    } else {
                        // خيارات نصية أو تحديد بدون سعر (قد تكون مصفوفة)
                        $optionsJson[$key] = count($valuesArray) == 1 ? $valuesArray[0] : $valuesArray;
                    }
                }

                ksort($optionsJson); // ترتيب لضمان ثبات الهاش
                $optionsHash = hash('sha256', json_encode($optionsJson));
            }

            // ✅ تعليق عربي: البحث عن منتج مماثل في السلة بنفس الخيارات (Deduplication)
            $existingCart = Cart::where('user_id', $user_id)
                ->where('post_id', $postId)
                ->where('options_hash', $optionsHash)
                ->first();

            if ($existingCart) {
                $existingCart->add += 1;
                $existingCart->save();

                $count = Cart::where('user_id', $user_id)->count();
                Session::put('countcart', $count);

                return response()->json([
                    'success' => true,
                    'message' => 'تم تحديث الكمية في السلة',
                    'count' => $count,
                    'post_id' => $postId,
                    'action' => 'updated'
                ]);
            }

            $cart = new Cart();
            $cart->user_id = $user_id;
            $cart->post_id = $postId;
            $cart->add = 1;
            // ✅ Try le first, then cost, ensuring it's numeric
            $rawCost = $post->le ?: ($post->cost ?: 0);
            $cart->cost = is_numeric($rawCost) ? $rawCost : 0;

            $cart->options_json = !empty($optionsJson) ? $optionsJson : null;
            $cart->options_hash = $optionsHash;
            $cart->options_extra = $optionsExtra;
            $cart->save();

            $count = Cart::where('user_id', $user_id)->count();
            Session::put('countcart', $count);

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة المنتج إلى السلة',
                'count' => $count,
                'post_id' => $postId,
                'action' => 'added'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في النظام: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        if (!Auth::check()) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'يجب تسجيل الدخول أولاً'
                ], 401);
            }
            return redirect('/user/login');
        }

        $user = Auth::user();

        $cartItem = Cart::where('user_id', $user->user_id)
            ->where('cart_id', $id)
            ->first();

        if (!$cartItem) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'عنصر السلة غير موجود'
                ], 404);
            }
            return redirect()->back()->with('error', 'عنصر السلة غير موجود');
        }

        $cartItem->delete();

        // إعادة حساب الإجماليات وعدد العناصر
        $cartItems = Cart::where('user_id', $user->user_id)->get();
        // $count = $cartItems->sum('add'); // إذا كنا نريد مجموع القطع
        $count = $cartItems->count(); // إذا كنا نريد عدد المنتجات المميزة
        Session::put('countcart', $count);

        if (request()->ajax()) {
            // جلب العملة الحالية للحسابات
            $currencie_id = session('currencie_id', 1);
            $currency = Currency::where('currencie_id', $currencie_id)->first();
            $currencyCost = ($currency && $currency->cost > 0) ? $currency->cost : 1;
            $currencyName = $currency ? $currency->name : 'USD';

            $subTotal = $cartItems->sum(function ($item) {
                // Try le first, then cost
                $price = (float)($item->cost ?: ($item->post->le ?? ($item->post->cost ?? 0)));
                return $price * $item->add;
            });
            $totalOptionsExtra = $cartItems->sum(function ($item) {
                return ($item->options_extra ?? 0) * $item->add;
            });
            $grandTotal = $subTotal + $totalOptionsExtra;

            // ✅ تطبيق الكوبون من السيشن إن وُجد
            $appliedCoupon = session('applied_coupon');
            $discountValue = 0;
            $discountText = '';
            if ($appliedCoupon) {
                $discountValue = ($appliedCoupon['type'] === 'percentage') 
                                ? ($grandTotal * ($appliedCoupon['cost'] / 100)) 
                                : $appliedCoupon['cost'];
                $discountValue = min($discountValue, $grandTotal);
                $grandTotal -= $discountValue;
                
                $discountText = ($appliedCoupon['type'] === 'percentage') 
                                ? $appliedCoupon['cost'] . '%' 
                                : number_format($discountValue / $currencyCost, 2, '.', '') . ' ' . $currencyName;
            }

            return response()->json([
                'success' => true,
                'message' => 'تم حذف المنتج من السلة',
                'cart_count' => $count,
                'cart_subtotal' => number_format($subTotal / $currencyCost, 2, '.', ''),
                'cart_options_total' => number_format($totalOptionsExtra / $currencyCost, 2, '.', ''),
                'cart_grand_total' => number_format($grandTotal / $currencyCost, 2, '.', ''),
                'discount_value' => number_format($discountValue / $currencyCost, 2, '.', ''),
                'discount_text' => $discountText,
                'currency_name' => $currencyName
            ]);
        }

        return redirect()->back()->with('success', 'تم حذف المنتج من السلة');
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }

        $user = Auth::user();

        $cartItem = Cart::where('user_id', $user->user_id)
            ->where('cart_id', $id)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'عنصر السلة غير موجود'
            ], 404);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem->add = $request->quantity;
        $cartItem->save();

        // إعادة حساب جميع الإجماليات
        $allCarts = Cart::where('user_id', $user->user_id)->get();
        
        $currencie_id = session('currencie_id', 1);
        $currency = Currency::where('currencie_id', $currencie_id)->first();
        $currencyCost = ($currency && $currency->cost > 0) ? $currency->cost : 1;
        $currencyName = $currency ? $currency->name : 'USD';

        $subTotal = $allCarts->sum(function ($item) {
            return ($item->cost ?: ($item->post->le ?? 0)) * $item->add;
        });
        $totalOptionsExtra = $allCarts->sum(function ($item) {
            return ($item->options_extra ?? 0) * $item->add;
        });
        $grandTotal = $subTotal + $totalOptionsExtra;

        // ✅ تطبيق الكوبون من السيشن إن وُجد
        $appliedCoupon = session('applied_coupon');
        $discountValue = 0;
        $discountText = '';
        if ($appliedCoupon) {
            $discountValue = ($appliedCoupon['type'] === 'percentage') 
                            ? ($grandTotal * ($appliedCoupon['cost'] / 100)) 
                            : $appliedCoupon['cost'];
            $discountValue = min($discountValue, $grandTotal);
            $grandTotal -= $discountValue;
            
            $discountText = ($appliedCoupon['type'] === 'percentage') 
                            ? $appliedCoupon['cost'] . '%' 
                            : number_format($discountValue / $currencyCost, 2, '.', '') . ' ' . $currencyName;
        }

        $lineBasePrice = $cartItem->cost ?: ($cartItem->post->le ?? ($cartItem->post->cost ?? 0));
        $lineTotal = ($lineBasePrice + (float)($cartItem->options_extra ?? 0)) * $cartItem->add;

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الكمية',
            'quantity' => $cartItem->add,
            'line_total' => $lineTotal,
            'cart_count' => $allCarts->count(), // أو sum('add') حسب الحاجة
            'cart_subtotal' => number_format($subTotal / $currencyCost, 2, '.', ''),
            'cart_options_total' => number_format($totalOptionsExtra / $currencyCost, 2, '.', ''),
            'cart_grand_total' => number_format($grandTotal / $currencyCost, 2, '.', ''),
            'discount_value' => number_format($discountValue / $currencyCost, 2, '.', ''),
            'discount_text' => $discountText,
            'currency_name' => $currencyName
        ]);
    }

    /**
     * ✅ ميثود لتحديث خيارات منتج موجود فعلاً في السلة
     */
    public function updateOptions(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'يجب تسجيل الدخول أولاً'], 401);
        }

        $cartItem = Cart::where('user_id', Auth::id())->with('post')->find($id);
        if (!$cartItem) {
            return response()->json(['success' => false, 'message' => 'المنتج غير موجود في السلة'], 404);
        }

        try {
            $options = $request->input('options', []);
            $optionsExtra = 0;
            $optionsJson = [];
            $optionsHash = null;

            if (!empty($options)) {
                foreach ($options as $key => $values) {
                    // تحويل القيم إلى مصفوفة دائماً لسهولة التعامل مع الخيارات المتعددة (Checkboxes)
                    $valuesArray = is_array($values) ? $values : [$values];
                    
                    if (strpos($key, 'opt_') === 0) {
                        $selectedOpts = [];
                        foreach ($valuesArray as $val) {
                            $optItem = PostOptionOption::with('postOption')->find($val);
                            if ($optItem) {
                                $selectedOpts[] = [
                                    'name' => $optItem->name,
                                    'price' => (float) $optItem->price,
                                    'type' => 'paid'
                                ];
                                $optionsExtra += (float) $optItem->price;
                                
                                // نحتفظ باسم الخيار الرئيسي (مثل: كورسات متعددة) كمفتاح
                                $parentName = $optItem->postOption->name;
                            }
                        }
                        
                        if (!empty($selectedOpts) && isset($parentName)) {
                            $parentName = trim($parentName);
                            if (!isset($optionsJson[$parentName])) {
                                $optionsJson[$parentName] = [];
                            }
                            $optionsJson[$parentName] = array_merge($optionsJson[$parentName], $selectedOpts);
                        }
                    } else {
                        // خيارات نصية أو تحديد بدون سعر (قد تكون مصفوفة أيضاً بسبب Checkboxes)
                        $optionsJson[$key] = count($valuesArray) == 1 ? $valuesArray[0] : $valuesArray;
                    }
                }
                
                // ترتيب المفاتيح لضمان ثبات الهاش إذا تطلّب الأمر
                ksort($optionsJson);
                $optionsHash = hash('sha256', json_encode($optionsJson));
            }

            // تحديث البيانات
            $cartItem->options_json = $optionsJson;
            $cartItem->options_extra = $optionsExtra;
            $cartItem->options_hash = $optionsHash;
            $cartItem->save();

            // جلب العملة الحالية للحسابات
            $currencie_id = session('currencie_id', 1);
            $currency = Currency::where('currencie_id', $currencie_id)->first();
            $currencyCost = ($currency && $currency->cost > 0) ? $currency->cost : 1;
            $currencyName = $currency ? $currency->name : 'USD';

            // حساب الإجماليات الجديدة للسلة كلها بأمان
            $allCarts = Cart::where('user_id', Auth::id())->with('post')->get();
            $subTotal = $allCarts->sum(function ($item) {
                $base = $item->cost ?: ($item->post->le ?? 0);
                return $base * $item->add;
            });
            $totalOptionsExtra = $allCarts->sum(function ($item) {
                return ($item->options_extra ?? 0) * $item->add;
            });
            $grandTotal = $subTotal + $totalOptionsExtra;

            // ✅ تطبيق الكوبون من السيشن إن وُجد
            $appliedCoupon = session('applied_coupon');
            $discountValue = 0;
            $discountText = '';
            if ($appliedCoupon) {
                $discountValue = ($appliedCoupon['type'] === 'percentage') 
                                ? ($grandTotal * ($appliedCoupon['cost'] / 100)) 
                                : $appliedCoupon['cost'];
                $discountValue = min($discountValue, $grandTotal);
                $grandTotal -= $discountValue;
                
                $discountText = ($appliedCoupon['type'] === 'percentage') 
                                ? $appliedCoupon['cost'] . '%' 
                                : number_format($discountValue / $currencyCost, 2, '.', '') . ' ' . $currencyName;
            }

            $lineBasePrice = $cartItem->cost ?: ($cartItem->post->le ?? 0);
            $lineTotal = ($lineBasePrice + (float)($cartItem->options_extra ?? 0)) * $cartItem->add;

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الخيارات بنجاح',
                'item_total' => number_format($lineTotal / $currencyCost, 2, '.', ''),
                'cart_subtotal' => number_format($subTotal / $currencyCost, 2, '.', ''),
                'cart_options_total' => number_format($totalOptionsExtra / $currencyCost, 2, '.', ''),
                'cart_grand_total' => number_format($grandTotal / $currencyCost, 2, '.', ''),
                'discount_value' => number_format($discountValue / $currencyCost, 2, '.', ''),
                'discount_text' => $discountText,
                'currency_name' => $currencyName
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء التحديث: ' . $e->getMessage()
            ], 500);
        }
    }
}

