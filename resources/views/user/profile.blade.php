@extends('layouts.home')
@section('styles')
<!-- [تعليق عربي] إضافة CSS مخصص لمركزة البروفايل بحيث يصبح كارت الباقة هو الحاوية الرئيسية الأنيقة -->
<style>
/* WHY: Center container في منتصف الشاشة */
.profile-page .profile-shell {
  min-height: calc(100vh - 140px);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 28px 14px 60px;
}

/* تحسين شكل الباقة لتكون هي الحاوية الأنيقة (مستطيل كبير وسط الشاشة) */
.profile-page .user_packeges {
  width: 100%;
  max-width: 550px; /* عرض مناسب وأكبر من السابق ليعطي فخامة */
}

/* WHY: Glassmorphism متناسق مع ألوان وتصميم باقي الموقع على الباقة نفسها */
.profile-page .user_packeges .box {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(212, 175, 55, 0.22);
  box-shadow: 0 14px 40px rgba(0, 0, 0, 0.35);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-radius: 20px;
  padding: 40px 30px;
  text-align: center;
  transition: transform 0.3s ease, border-color 0.3s ease;
  position: relative;
  overflow: hidden;
  margin-bottom: 20px;
}
.profile-page .user_packeges .box:hover {
  transform: translateY(-5px);
  border-color: rgba(212, 175, 55, 0.4);
}

.profile-page .user_packeges .box img {
  max-width: 120px;
  margin-bottom: 20px;
  border-radius: 50%;
  border: 2px solid rgba(212, 175, 55, 0.3);
  padding: 5px;
}

.profile-page .user_packeges .box h3 {
  color: #fff;
  margin-bottom: 12px;
  font-size: 26px; /* تكبير الخط للأناقة */
}

.profile-page .user_packeges .box p {
  color: rgba(255, 255, 255, 0.75);
  line-height: 1.6;
  font-size: 16px;
  margin-bottom: 12px;
}

/* accent لرقم/نسبة/قيم بنفس ألوان الموقع (الذهبي) */
.profile-page .user_packeges .box .price-accent {
  color: #D4AF37;
  font-weight: bold;
  font-size: 22px;
  margin: 15px 0;
}

/* الزر بشكل أكبر وأكثر بروزاً */
.profile-page .user_packeges .add-to-cart {
  background: #D4AF37;
  color: #000;
  border: none;
  border-radius: 12px; /* زوايا مستديرة أنيقة */
  padding: 12px 35px; /* زر أعرض وأكبر */
  font-size: 18px;
  font-weight: bold;
  margin-top: 25px;
  transition: all 0.3s ease;
  width: 100%;
  max-width: 280px; /* التحكم بعرض الزر داخل الكارت */
  box-shadow: 0 4px 15px rgba(212, 175, 55, 0.25); /* توهج ذهبي خفيف للزر */
}
.profile-page .user_packeges .add-to-cart:hover {
  background: #b5952f;
  color: #fff;
  transform: scale(1.05); /* حركة خفيفة عند التأشير */
}

/* WHY: Responsive */
@media (max-width: 768px) {
  .profile-page .user_packeges .box {
    padding: 30px 20px;
    border-radius: 16px;
  }
}
</style>
@endsection

@section('content')
<!-- [تعليق عربي] إزالة الحاوية الخلفية الضخمة وجعل الكارت نفسه هو المركز الأساسي الأنيق -->
<section class="profile-page" dir="rtl">
  <div class="profile-shell">
    <div class="user_packeges">
        @foreach ($plans as $plan)
            @if ($plan->shoo == 1 && $plan->instok == 1)
                <!-- [تعليق عربي] تم إزالة الـ row/col لجعل الكارت يأخذ عرض الحاوية الأنيقة (max-width: 550px) -->
                <div class="box mx-auto">
                    @if($plan->img)
                        <img src="{{ url('imgs/plans', $plan->img) }}" alt="">
                    @endif
                    <h3> {{ $plan->title }}</h3>
                    <!-- إخفاء رقم الـ ID أو عرضه باختيارك، مجرد تكرار له في الكود الأصلي -->
                    @if($plan->describe)
                        <p>{{ $plan->describe }}</p>
                    @endif
                    
                    <div class="price-accent">
                        {{ $plan->le }}
                    </div>
                    
                    @if($plan->discount > 0)
                        <p>خصم {{ $plan->discount }}%</p>
                    @endif

                    <form class="Login_form" action="{{ route('add', $plan->plan_id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <button class="add-to-cart"> ترقيه </button>
                    </form>
                </div>
            @endif
        @endforeach
    </div>
  </div>
</section>
@endsection
