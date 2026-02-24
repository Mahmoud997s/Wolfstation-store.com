<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartCon;
use App\Models\Coupon;
use App\Models\Currency;
use App\Models\Home;
use App\Models\Language;
use App\Models\Like;
use App\Models\Order;
use App\Models\Order_con;
use App\Models\Plan;
use App\Models\Post;
use App\Models\Post_con;
use App\Models\Promotion;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $orders = Order::orderByDesc('order_id')->paginate($perPage);
        $order_cons = Order_con::get();

        $users = User::get();
        return view('admin.pages.orders.index', compact('orders', 'users', 'order_cons'));
    }
    public function orderuser()
    {
        if (!Auth::check()) {
            return redirect('/user/login');
        }
        $user = Auth::user();
        $user_id = $user->user_id;

        $carts = Cart::where('user_id', $user_id)->get();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('is_active')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
        $posts = Post::get();
        $orders = Order::where('user_id', $user_id)->get();
        $favs = Like::where('user_id', $user_id)->get();
        $plans = Plan::get();
        $promotions = Promotion::get();
        $order_cons = Order_con::where('user_id', $user_id)->get();
        $coupons = Coupon::get();
        $home_id = Home::where('language_id', session('language_id'))->first();

        return view('user.order', compact(
            'orders',
            'home_id',
            'carts',
            'all_langauges',
            'all_currencys',
            'posts',
            'favs',
            'user_id',
            'plans',
            'promotions',
            'order_cons',
            'coupons'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create_order()
    {
        if (!Auth::check()) {
            return redirect('/user/login');
        }
        $user = Auth::user();
        $user_id = $user->user_id;

        $all_langauges = Language::where('is_active', 1)->orderByDesc('language_id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        $promotions = Promotion::get();
        $coupons = Coupon::get();
        $posts = Post::get();
        $orders = Order::where('user_id', $user_id)->get();
        $carts = Cart::where('user_id', $user_id)->get();
        $user_data = User::where('user_id', $user_id)->first();
        $favs = Like::where('user_id', $user_id)->get();
        $plans = Plan::get();

        return view('home.Ar.manual_pay', compact(
            'all_langauges',
            'all_currencys',
            'posts',
            'favs',
            'orders',
            'carts',
            'user_data',
            'plans',
            'promotions',
            'coupons'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function addorder(Request $request, $cost_dis)
    {
        if (!Auth::check()) {
            return redirect('/user/login');
        }
        $user = Auth::user();

        $order = new Order();
        $order->user_id = $user->user_id;

        // Capture phone and address from form
        $order->phone = $request->input('phone');
        // $order->address = $request->input('address'); // Uncomment if address column exists

        // ✅ تعليق عربي: حفظ الطلب أولاً للحصول على ID
        $order->order_number = 'TEMP'; // قيمة مؤقتة
        $order->shoo = 0;
        $order->track = 1; // تعيين الحالة الأولى: تم الاستلام
        $order->instok = 0;
        $order->cost = $cost_dis;
        $order->total_amount = $cost_dis;
        $order->le = $cost_dis;

        // Check for applied coupon from request query string
        $couponCode = $request->query('coupon');
        if($couponCode && session()->has('applied_coupon')) {
            $appliedCoupon = session('applied_coupon');
            if($appliedCoupon['code'] === $couponCode) {
                $order->text_msg = "[تم استخدام كوبون مبدئي: " . $couponCode . " بقيمة خصم: " . $appliedCoupon['cost'] . "]";
            }
        }

        $order->save();

        $order->order_number = Order::generateOrderNumber();
        $order->save();

        return redirect('/manual_pay');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($order_id)
    {
        $orders = Order::where('order_id', $order_id)->get();
        $order_cons = Order_con::where('order_id', $order_id)->get();

        return view('admin.cp.order.editorder', compact('orders', 'order_cons'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $orderid)
    {
        $order = Order::where('order_id', $orderid)->first();

        if (!$order) {
            return back()->with('error', 'Order not found');
        }

        Log::info('Update method reached with order ID: ' . $orderid);
        
        $validated = $request->validate([
            'track' => 'nullable|integer|min:1|max:5',
            'iframe' => 'nullable|string|max:255',
            'reject_reason' => 'nullable|string|max:1000',
            'delivery_files' => 'nullable|array',
        ]);

        $order->update([
            'track' => $validated['track'] ?? $order->track,
            'iframe' => $validated['iframe'] ?? $order->iframe,
            'reject_reason' => $validated['reject_reason'] ?? $order->reject_reason,
            'text_msg' => $request->input('order_text_msg') ?? $order->text_msg,
        ]);

        // 🟢 1. معالجة الملفات أولاً بشيك مباشر على المصفوفة
        $deliveryFiles = $request->file('delivery_files');
        if (is_array($deliveryFiles) && count($deliveryFiles) > 0) {
            Log::info('Found delivery_files array in request. count: ' . count($deliveryFiles));
            
            foreach($deliveryFiles as $con_id => $fileData) {
                Log::info("Examining files for Order_con ID: $con_id");
                $orderCon = Order_con::find($con_id);
                if (!$orderCon) {
                    Log::warning("Order_con ID $con_id not found.");
                    continue;
                }

                $optionsJson = $orderCon->options_json ?? [];
                $optionsUpdated = false;

                // أ. الملف الرئيسي للمنتج
                if (isset($fileData['main']) && $fileData['main'] instanceof \Illuminate\Http\UploadedFile && $fileData['main']->isValid()) {
                    Log::info("Main file upload detected for Order_con: $con_id");
                    $filename = time() . '_main_' . $fileData['main']->getClientOriginalName();
                    $path = $fileData['main']->storeAs('deliveries', $filename, 'public');
                    
                    if ($orderCon->delivery_file && file_exists(storage_path('app/public/' . $orderCon->delivery_file))) {
                        unlink(storage_path('app/public/' . $orderCon->delivery_file));
                    }
                    
                    $orderCon->delivery_file = $path;
                    $orderCon->save();
                    Log::info("Main file saved at: $path");
                }

                // ب. ملفات الخيارات
                if (isset($fileData['options']) && is_array($fileData['options'])) {
                    Log::info("Processing options files for Order_con: $con_id");
                    foreach ($fileData['options'] as $label => $optVal) {
                        if (is_array($optVal)) { // خيارات متعددة
                            foreach ($optVal as $index => $subFile) {
                                if ($subFile instanceof \Illuminate\Http\UploadedFile && $subFile->isValid()) {
                                    Log::info("Found multi-select file for label [$label] index [$index]");
                                    $filename = time() . '_opt_' . $subFile->getClientOriginalName();
                                    $path = $subFile->storeAs('deliveries', $filename, 'public');

                                    // تأمين وجود المسار في المصفوفة
                                    if (!isset($optionsJson[$label][$index])) {
                                        $optionsJson[$label][$index] = [];
                                    }
                                    if (is_string($optionsJson[$label][$index])) {
                                        $optionsJson[$label][$index] = ['name' => $optionsJson[$label][$index]];
                                    }
                                    
                                    // حذف القديم
                                    if (isset($optionsJson[$label][$index]['delivery_file'])) {
                                        $oldPath = storage_path('app/public/' . $optionsJson[$label][$index]['delivery_file']);
                                        if (file_exists($oldPath)) unlink($oldPath);
                                    }

                                    $optionsJson[$label][$index]['delivery_file'] = $path;
                                    $optionsUpdated = true;
                                }
                            }
                        } elseif ($optVal instanceof \Illuminate\Http\UploadedFile && $optVal->isValid()) { // خيار فردي
                            Log::info("Found single-select file for label [$label]");
                            $filename = time() . '_opt_' . $optVal->getClientOriginalName();
                            $path = $optVal->storeAs('deliveries', $filename, 'public');

                            if (!isset($optionsJson[$label])) {
                                $optionsJson[$label] = [];
                            }
                            if (is_string($optionsJson[$label])) {
                                $optionsJson[$label] = ['name' => $optionsJson[$label]];
                            }

                            // حذف القديم
                            if (isset($optionsJson[$label]['delivery_file'])) {
                                $oldPath = storage_path('app/public/' . $optionsJson[$label]['delivery_file']);
                                if (file_exists($oldPath)) unlink($oldPath);
                            }

                            $optionsJson[$label]['delivery_file'] = $path;
                            $optionsUpdated = true;
                        }
                    }
                }

                if ($optionsUpdated) {
                    Log::info("Persisting updated options_json for Order_con: $con_id");
                    $orderCon->options_json = $optionsJson;
                    $orderCon->save();
                }
            }
        } else {
            Log::info('No delivery_files found in request or not an array.');
        }

        // 🟢 2. معالجة تحديثات نصوص وأسعار الجدول (Batch Updates)
        if ($request->has('item_updates')) {
            Log::info('Processing batch item_updates.');
            foreach ($request->item_updates as $item_id => $data) {
                // نعيد التحميل للتأكد من الحصول على أحدث مسارات الملفات التي حُفظت قبل لحظات
                $orderCon = Order_con::find($item_id);
                if (!$orderCon) continue;

                $orderCon->title_post = $data['title_post'] ?? $orderCon->title_post;
                $orderCon->cost = $data['cost'] ?? $orderCon->cost;
                $orderCon->text_msg = $data['text_msg'] ?? $orderCon->text_msg;
                $orderCon->anser = $data['anser_simple'] ?? $orderCon->anser;

                // تحديث الخيارات (Reconstruct options_json)
                if (isset($data['options']) && is_array($data['options'])) {
                    $oldOptions = $orderCon->options_json;
                    $newOptions = [];

                    foreach ($data['options'] as $oldLabel => $optData) {
                        $newLabel = $optData['label'] ?? $oldLabel;
                        
                        if (isset($optData['values']) && is_array($optData['values'])) {
                            // خيارات متعددة (Multi-select)
                            $subValues = [];
                            foreach ($optData['values'] as $idx => $subData) {
                                // نحتفظ بالملف الموجود في القاعدة (الذي ربما تم تحديثه في الخطوة 1)
                                $oldSub = (isset($oldOptions[$oldLabel]) && is_array($oldOptions[$oldLabel]) && isset($oldOptions[$oldLabel][$idx])) ? $oldOptions[$oldLabel][$idx] : [];
                                
                                $subValues[] = [
                                    'name' => $subData['name'] ?? '',
                                    'anser' => $subData['anser'] ?? '',
                                    'price' => $subData['price'] ?? 0,
                                    'note' => $subData['note'] ?? '',
                                    'delivery_file' => is_array($oldSub) ? ($oldSub['delivery_file'] ?? null) : null
                                ];
                            }
                            $newOptions[$newLabel] = $subValues;
                        } else {
                            // خيار مفرد
                            $oldSub = (isset($oldOptions[$oldLabel])) ? $oldOptions[$oldLabel] : [];
                            $newOptions[$newLabel] = [
                                'name' => $optData['name'] ?? '',
                                'anser' => $optData['anser'] ?? '',
                                'price' => $optData['price'] ?? 0,
                                'note' => $optData['note'] ?? '',
                                'delivery_file' => is_array($oldSub) ? ($oldSub['delivery_file'] ?? null) : null
                            ];
                        }
                    }
                    $orderCon->options_json = $newOptions;
                }

                $orderCon->save();
            }

            // 3. إعادة حساب إجمالي الطلب
            $newTotal = 0;
            $allItems = Order_con::where('order_id', $order->order_id)->get();
            foreach($allItems as $item) {
                $newTotal += ($item->cost * ($item->add ?? 1));
            }
            $order->update([
                'total_amount' => $newTotal,
                'cost' => $newTotal,
                'le' => $newTotal
            ]);
        }

        return back()->with('success', 'تم تحديث الطلب وحفظ البيانات والملفات بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Order::where('order_id', $id)->delete();
        return back();
    }

    public function visible($id)
    {
        $order = Order::where('order_id', $id);
        $order->update(['shoo' => 1]);
        return back();
    }
    public function hidden($id)
    {
        $order = Order::where('order_id', $id);
        $order->update(['shoo' => 0]);
        return back();
    }
    public function in_stock($id)
    {
        $order = Order::where('order_id', $id);
        $order->update(['instok' => 1]);
        return back();
    }
    public function out_of_stock($id)
    {
        $order = Order::where('order_id', $id);
        $order->update(['instok' => 0]);
        return back();
    }
}
