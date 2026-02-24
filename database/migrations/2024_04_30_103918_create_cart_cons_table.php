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
        Schema::create('cart_cons', function (Blueprint $table) {
            $table->id('cart_con_id');
            $table->foreignId('cart_id')->nullOnDelete('carts');
            $table->foreignId('user_id')->nullOnDelete('users');
            $table->foreignId('post_id')->nullOnDelete('posts');
            $table->foreignId('post_con_id')->nullOnDelete('post_cons');
            $table->string('tayeb')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_cons');
    }
};
