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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id('promotion_id');
            $table->foreignId('plan_id')->nullOnDelete('plans');
            $table->foreignId('user_id')->nullOnDelete('users');
            $table->string('count')->nullable();
            $table->string('free')->nullable();
            $table->string('pay')->nullable();
            $table->string('date')->nullable();
            $table->string('shoo')->nullable();
            $table->string('instok')->nullable();
            $table->string('updated')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
