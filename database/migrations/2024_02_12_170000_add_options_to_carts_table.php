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
        Schema::table('carts', function (Blueprint $table) {
            // ✅ تعليق عربي: إضافة أعمدة لتخزين الخيارات بصيغة JSON، الهاش لمنع التكرار، والسعر الإضافي للخيارات
            if (!Schema::hasColumn('carts', 'options_json')) {
                $table->longText('options_json')->nullable();
            }
            if (!Schema::hasColumn('carts', 'options_hash')) {
                $table->string('options_hash', 64)->nullable()->index();
            }
            if (!Schema::hasColumn('carts', 'options_extra')) {
                $table->decimal('options_extra', 10, 2)->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn(['options_json', 'options_hash', 'options_extra']);
        });
    }
};
