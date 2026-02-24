@extends('layouts.home')
@section('content')
    <style>
        /* [تعليق عربي] تنسيقات خاصة بصفحة الطلبات لتوسيط المحتوى داخل الـ layout الرئيسي */
        .user_packeges { width: 100% !important; max-width: 1200px; margin: 0 auto; float: none; }
        .cart_page { padding-top: 50px; min-height: 60vh; direction: rtl; }
        /* [تعليق عربي] إخفاء سايدبار اليوزر في صفحة الطلبات فقط بدون لمس نافبار الموقع */
        #sidebar_prfile, #open_sidebar_prfile { display: none !important; }

        /* [تعليق عربي] متغيرات وتنسيقات الكارت مأخوذة من صفحة تسجيل الدخول لتوحيد التصميم */
        :root {
            --primary-color: #d4af37;
            --primary-hover: #b4932a;
            --card-bg: #1e1e1e;
            --text-color: #e0e0e0;
            --text-muted: #aaaaaa;
            --border-color: #333333;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        body.light-mode {
            --card-bg: #ffffff;
            --text-color: #333333;
            --text-muted: #666666;
            --border-color: #e1e1e1;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        .login-card {
            background: var(--card-bg);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 40px;
            width: 100%;
            max-width: 650px; /* Slightly wider for orders */
            text-align: center;
            transition: background 0.3s, color 0.3s;
            position: relative;
            margin: 20px auto;
            color: var(--text-color);
        }
        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 50px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            margin-bottom: 10px;
        }
        .btn-primary {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
        }
        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
        }
        .btn-outline {
            background: transparent;
            border: 2px solid var(--border-color);
            color: var(--primary-color);
        }
        .btn-outline:hover {
            background-color: rgba(212, 175, 55, 0.1);
            border-color: var(--primary-color);
        }
        .product_in_cart_container ul { padding: 0; list-style: none; }
        .num_of_order { font-weight: bold; color: var(--primary-color); margin-bottom: 15px; }
    </style>

    <div class="container my-5">
        {{-- [تعليق عربي] تغليف محتوى الطلبات داخل كارت بنفس ستايل صفحة تسجيل الدخول --}}
    <div class="container my-5" style="max-width: 800px;">
        <h3 class="text-center mb-5 text-gold fw-bold" style="font-size: 1.8rem;">
            <i class="fas fa-box-open me-2"></i> {{ __('قائمة طلباتي') }}
        </h3>

        @foreach ($orders as $order)
            @if ($user_id == $order->user_id)
                <div class="login-card mb-4" style="margin-top: 0; padding: 30px;">
                    <div class="order-item">
                        <?php $total = 0; ?>
                        <?php $allt = 0; ?>
                        <?php $all = 0; ?>
                        <?php $cost = 0; ?>

                        <div class="product_in_cart_container">
                            <ul class="mb-0">
                                <li class="p-0">
                                    <p class="num_of_order text-gold mb-4" style="font-size: 1.1rem; border-bottom: 1px solid rgba(212, 175, 55, 0.2); padding-bottom: 10px;"> 
                                                                                <i class="fas fa-hashtag me-1"></i> رقم الطلب : {{ $order->order_number }}
                                    </p>

                                    @foreach ($order_cons as $order_con)
                                        @if ($order_con->order_id == $order->order_id)
                                            <div class="pro mb-3">
                                                <?php $total = $order_con->cost - $order_con->le; ?>
                                                <div class="text ">
                                                    <div class="droduct_in_cart d-flex align-items-center gap-3 text-start">
                                                        <div class="imga" style="width: 70px;">
                                                            <img src="{{ url('imgs/posts/', $order_con->img_post) }}"
                                                                class="img-fluid rounded border border-secondary" alt="">
                                                        </div>
                                                        <div class="contendt">
                                                            <div class="fw-bold text-white">{{ $order_con->title_post }}</div>
                                                            <small class="text-muted">
                                                                {{ number_format($total / session('currencie_cost'), 2, '.', '') }}
                                                                {{ session('currencie_name') }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                    <hr class="my-2 opacity-10">
                                                    <?php $allt = $allt + $total; ?>
                                                    <?php $all = $all + $order_con->cost; ?>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach

                                    <div class="order-summary text-start mt-4 p-3 bg-dark bg-opacity-50 rounded border border-secondary border-opacity-25">
                                        <p class="mb-1 d-flex justify-content-between"> 
                                            <span class="text-muted">المجموع :</span>
                                            <span class="fw-bold">{{ number_format($all / session('currencie_cost'), 2, '.', '') }} {{ session('currencie_name') }}</span>
                                        </p>
                                        
                                        @foreach ($plans as $plan)
                                            @if (($plan->discount >= 1) && ($plan->Quantity <= $all))
                                                <?php $cost = $cost + $plan->discount; ?>
                                                <p class="mb-1 text-success d-flex justify-content-between">
                                                    <span>خصم خاص:</span>
                                                    <span>
                                                        <?php $avg = 100 / $cost; $avgtot = $all / $avg; ?> 
                                                        - {{ number_format($avgtot, 2, '.', '') }} {{ session('currencie_name') }}
                                                    </span>
                                                </p>
                                                <p class="mb-0 fw-bold text-gold d-flex justify-content-between pt-2 border-top border-secondary border-opacity-25 mt-2"> 
                                                    <span>صافي المطلوب:</span>
                                                    <span>
                                                        <?php $aftertot = $all - $avgtot; ?>
                                                        {{ number_format($aftertot, 2, '.', '') }} {{ session('currencie_name') }} 
                                                    </span>
                                                </p>
                                            @endif
                                        @endforeach
                                    </div>

                                    <div class="order-actions mt-4 d-flex flex-column gap-2">
                                        <a class="btn btn-outline py-2" href="{{ route('alfatoora', $order->order_id) }}">
                                            <i class="fa-solid fa-file-invoice me-2"></i> مراجعة الفاتورة
                                        </a>
                                        
                                        <form action="{{ route('orders.destroy', $order->order_id) }}" method="post" class="w-100">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-primary bg-danger bg-opacity-75 border-0 w-100 py-2">
                                                <i class="fa-solid fa-trash-can me-2"></i> حذف من الطلبات
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
    </div>
@endsection


{{-- عملات الاوبشن بالضرب و القسمة لحساب نتيجة العملة الجديدة  --}}
{{--  --}}
