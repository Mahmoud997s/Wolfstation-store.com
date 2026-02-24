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
        Schema::table('order_cons', function (Blueprint $table) {
            // ✅ التحقق من وجود العمود لتجنب الأخطاء (Check column existence to avoid errors)
            if (!Schema::hasColumn('order_cons', 'delivery_file')) {
                $table->string('delivery_file')->nullable()->after('le');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_cons', function (Blueprint $table) {
            $table->dropColumn('delivery_file');
        });
    }
};
