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
        Schema::create('offers_cons', function (Blueprint $table) {
            $table->id('offers_con');
            $table->foreignId('offar_id')->nullOnDelete('offars');
            $table->foreignId('post_id')->nullOnDelete('posts');
            $table->foreignId('post_con_in_id')->nullOnDelete('post_con_ins');
            $table->string('add')->nullable();
            $table->string('cost')->nullable();
            $table->string('le')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers_cons');
    }
};
