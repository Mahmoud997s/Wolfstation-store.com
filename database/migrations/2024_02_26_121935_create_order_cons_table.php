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
        Schema::create('order_cons', function (Blueprint $table) {
            $table->id('order_con_id');
            $table->foreignId('order_id')->nullOnDelete('orders');
            $table->foreignId('post_id')->nullOnDelete('posts');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_cons');
    }
};
