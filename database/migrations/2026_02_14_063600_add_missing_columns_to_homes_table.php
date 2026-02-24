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
        Schema::table('homes', function (Blueprint $table) {
            if (!Schema::hasColumn('homes', 'phone')) {
                $table->string('phone')->nullable();
            }
            if (!Schema::hasColumn('homes', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('homes', 'adress')) {
                $table->string('adress')->nullable();
            }
            if (!Schema::hasColumn('homes', 'facebook')) {
                $table->string('facebook')->nullable();
            }
            if (!Schema::hasColumn('homes', 'instagram')) {
                $table->string('instagram')->nullable();
            }
            if (!Schema::hasColumn('homes', 'twitter')) {
                $table->string('twitter')->nullable();
            }
            if (!Schema::hasColumn('homes', 'linkedin')) {
                $table->string('linkedin')->nullable();
            }
            if (!Schema::hasColumn('homes', 'pinterest')) {
                $table->string('pinterest')->nullable();
            }
            if (!Schema::hasColumn('homes', 'youtube')) {
                $table->string('youtube')->nullable();
            }
            if (!Schema::hasColumn('homes', 'googleplay')) {
                $table->string('googleplay')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('homes', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'email',
                'adress',
                'facebook',
                'instagram',
                'twitter',
                'linkedin',
                'pinterest',
                'youtube',
                'googleplay'
            ]);
        });
    }
};
