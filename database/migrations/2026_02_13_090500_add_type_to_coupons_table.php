<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // إضافة عمود 'type' لتحديد نوع الخصم: 'percentage' (نسبة مئوية) أو 'fixed' (مبلغ ثابت)
            // القيمة الافتراضية 'percentage' للحفاظ على التوافق مع الكوبونات القديمة (التي كانت تعامل < 100 كنسبة)
            // لكن الأفضل أن نقوم بتحديث البيانات القديمة لاحقاً
            $table->string('type')->default('percentage')->after('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
