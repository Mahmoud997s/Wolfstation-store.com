<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Restore missing cat_id column
            if (!Schema::hasColumn('posts', 'cat_id')) {
                $table->bigInteger('cat_id')->unsigned()->nullable()->after('post_id');
            }
            // Restore missing brand_id column
            if (!Schema::hasColumn('posts', 'brand_id')) {
                $table->bigInteger('brand_id')->unsigned()->nullable()->after('bab_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'cat_id')) {
                $table->dropColumn('cat_id');
            }
            if (Schema::hasColumn('posts', 'brand_id')) {
                $table->dropColumn('brand_id');
            }
        });
    }
};
