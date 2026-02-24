<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartCon;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Order_con;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderConController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort(404);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort(404);
    }


    public function addordercon(Request $request, $id)
    {
        $user_id = Auth::id();
        $carts = Cart::where('user_id', $user_id)->get();

        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'السلة فارغة!');
        }

        // البحث عن الطلب الموجود أصلاً (الذي تم إنشاؤه من السلة) أو إنشاء واحد جديد كحالة احتياطية
        $order = Order::find($id);
        
        if (!$order) {
            // حالة احتياطية إذا لم يتم العثور على الطلب الأول (مثلاً إذا انتهت الجلسة)
            $order = new Order();
            $order->user_id = $user_id;
            $order->order_number = Order::generateOrderNumber();
        }
        
        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->email = $request->email;
        $order->payment = $request->payment;
        $order->text_msg = $request->text_msg;
        $order->total_amount = 0; // سيتم تحديثه لاحقاً
        $order->save();

        $total_amount = 0;

        foreach ($carts as $cart) {
            $order_con = new Order_con();
            $order_con->order_id = $order->order_id;
            
            // نقل بيانات السلة
            $order_con->post_id = $cart->post_id;
            $order_con->user_id = $user_id;
            
            // ✅ حساب السعر الصحيح (سعر المنتج الأصلي + أي إضافات من الخيارات)
            $unit_price = $cart->cost ?: ($cart->post ? $cart->post->le : 0);
            $unit_price += (float) ($cart->options_extra ?? 0);
            
            $order_con->cost = $unit_price;
            $order_con->le = $unit_price; // Sync le with cost
            $total_amount += ($unit_price * ($cart->add ?? 1));
            
            // نقل الخيارات
            $order_con->options_json = $cart->options_json;
            $order_con->options_hash = $cart->options_hash;
            $order_con->options_extra = $cart->options_extra;

            // تعليق: نقوم بتخزين النص الكامل في options_json (longtext)
            // ونقوم بتقصير النص في anser (varchar) لتجنب خطأ Data too long
            $order_con->anser = $cart->options_json ? \Illuminate\Support\Str::limit(json_encode($cart->options_json, JSON_UNESCAPED_UNICODE), 250) : "";
            $order_con->title_post = $cart->post ? $cart->post->name : "Product";
            $order_con->img_post = $cart->post ? $cart->post->img : null;
            $order_con->add = $cart->add;
            
            // نقل بيانات العميل
            $order_con->name = $request->name;
            $order_con->payment = $request->payment;
            $order_con->phone = $request->phone;
            $order_con->email = $request->email;
            $order_con->text_msg = $request->text_msg;
            $order_con->user_id = $user_id;
            $order_con->save();

            // 🔥 زيادة عدد مرات الشراء للمنتج
            if ($cart->post_id) {
                Post::where('post_id', $cart->post_id)->increment('sales_count');
            }

            if ($order_con) {
                $cart->delete();
                // ✅ حذف CartCon القديمة إذا كانت موجودة
                CartCon::where('cart_id', $cart->cart_id)->delete();
            }
        }

        // ✅ تطبيق الخصم إذا كان هناك كوبون مستخدم
        $appliedCoupon = session('applied_coupon');
        $discountValue = 0;
        
        if ($appliedCoupon) {
            if ($appliedCoupon['type'] === 'percentage') {
                $discountValue = $total_amount * ($appliedCoupon['cost'] / 100);
            } else {
                $discountValue = $appliedCoupon['cost'];
            }
            if ($discountValue > $total_amount) {
                $discountValue = $total_amount;
            }
            $total_amount -= $discountValue;
            
            // إضافة ملاحظة عن الكوبون للطلب
            $order->text_msg = $order->text_msg . "\n[تم استخدام كوبون: " . $appliedCoupon['code'] . " بقيمة خصم: " . $discountValue . "]";
        }

        // ✅ تحديث إجمالي الطلب
        $order->total_amount = $total_amount;
        $order->cost = $total_amount;
        $order->le = $total_amount;
        $order->save();

        Session::put('countcart', 0);
        
        // تنظيف الكوبون من السيشن لمنع تكراره
        session()->forget('applied_coupon');

        // تعليق: حذف السلة بعد إنشاء الطلب (Duplicate safety)
        Cart::where('user_id', $user_id)->delete();

        // تعليق: دعم AJAX لإظهار الـ Overlay
        // إذا كان الطلب AJAX، نرجع JSON بدلاً من إعادة التوجيه
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'order_id' => $order->order_id,
                'next' => route('store_proof', $order->order_id)
            ], 200);
        }

        return redirect()->route('upload_proof', $order->order_id);
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        abort(404);
    }
    
    // دالة رفع إثبات الدفع
    public function store_proof(Request $request, $order_id)
    {
        $order = Order::find($order_id);
        
        if (!$order) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'الطلب غير موجود'], 404);
            }
            return redirect()->back()->with('error', 'الطلب غير موجود');
        }

        // تعليق: التحقق من وجود صورة الإيصال إلزامي (Mandatory Proof)
        // لمنع تجاوز هذه الخطوة، نتحقق من الملف ونرفض الطلب إذا كان فارغاً
        if (!$request->hasFile('img_pay')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'يرجى رفع صورة الإيصال'], 422);
            }
            return redirect()->back()->with('error', 'يرجى رفع صورة الإيصال للمتابعة');
        }

        if ($request->hasFile('img_pay')) {
            $file = $request->file('img_pay');
            $filename = 'receipt_order_' . $order->order_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(imgs_path('posts'), $filename);

            $order->img_pay = $filename;
            $order->save();
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('alfatoora', $order->order_id)
            ]);
        }

        return redirect()->route('alfatoora', $order->order_id);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Order_con  $order_con
     * @return \Illuminate\Http\Response
     */
    public function show(Order_con $order_con)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Order_con  $order_con
     * @return \Illuminate\Http\Response
     */
    public function edit(Order_con $order_con)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order_con  $order_con
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Order_con $order_con)
    {
        abort(404);
    }

    /**
     * Display the specified order.
     *
     * @param  int|string  $order_id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    // ✅ دالة عرض تفاصيل الطلب (Show Order)
    public function showorder($order_id)
    {
        // جلب جميع المنتجات في هذا الطلب
        $order_cons = Order_con::where('order_id', $order_id)->get();
        
        // جلب بيانات الطلب نفسه (نحتاج فقط الطلب الحالي ولكن الـ View قد يتوقع Collection)
        $orders = Order::where('order_id', $order_id)->get();

        if ($order_cons->isEmpty() && $orders->isEmpty()) {
            return redirect()->back()->with('error', 'الطلب غير موجود');
        }

        return view('admin.cp.order.order_con.order_con', compact('order_cons', 'orders'));
    }

    // ✅ دالة رفع ملف التسليم (Delivery File Upload)
    public function uploadDelivery(Request $request, $id)
    {
        $request->validate([
            'delivery_file' => 'required|file|max:10240', // Max 10MB
        ]);

        $orderCon = Order_con::findOrFail($id);

        if ($request->hasFile('delivery_file')) {
            $file = $request->file('delivery_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // تخزين الملف في مجلد public/storage (تأكد من عمل link)
            // أو في public مباشرة إذا لم يكن الـ storage link مفعلاً
            // سنستخدم الـ Storage Facade للأمان، أو move للسهولة حسب الكونفجريشن
            $path = $file->storeAs('delivery_files', $filename, 'public'); 

            $orderCon->delivery_file = $path;
            $orderCon->save();
            
            // تحديث حالة الطلب أوتوماتيكياً إذا لزم الأمر (اختياري)
            // $order = Order::find($orderCon->order_id);
            // $order->update(['track' => 4]); // تم التسليم
        }

    }

    // ✅ دالة تحديث عنصر الطلب (Admin Update Item)
    public function update_item(Request $request, $id)
    {
        $request->validate([
            'text_msg' => 'nullable|string',
            'anser' => 'nullable|string',
            'title_post' => 'nullable|string',
            'cost' => 'nullable|numeric',
            'delivery_file' => 'nullable|file|max:10240', // Max 10MB
        ]);

        $orderCon = Order_con::findOrFail($id);

        $orderCon->text_msg = $request->text_msg;
        $orderCon->anser = $request->anser;
        $orderCon->title_post = $request->title_post;
        $orderCon->cost = $request->cost;

        if ($request->hasFile('delivery_file')) {
            $file = $request->file('delivery_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('delivery_files', $filename, 'public'); 
            $orderCon->delivery_file = $path;
        }

        $orderCon->save();

        // ✅ تحديث إجمالي الطلب بعد تعديل سعر العنصر
        $order = Order::find($orderCon->order_id);
        if ($order) {
            $newTotal = Order_con::where('order_id', $order->order_id)->sum('cost');
            // ملاحظة: إذا كان هناك Quantity (add) يجب ضربها
            $newTotal = 0;
            $items = Order_con::where('order_id', $order->order_id)->get();
            foreach($items as $item) {
                $newTotal += ($item->cost * ($item->add ?? 1));
            }

            $order->update([
                'total_amount' => $newTotal,
                'cost' => $newTotal,
                'le' => $newTotal
            ]);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث البيانات بنجاح',
                'new_total' => number_format($newTotal, 2),
                'currency' => session('currencie_name', 'USD')
            ]);
        }

        return back()->with('success', 'تم تحديث بيانات المنتج بنجاح!');
    }
}
