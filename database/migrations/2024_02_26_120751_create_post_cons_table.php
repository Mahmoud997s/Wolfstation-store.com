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
        Schema::create('post_cons', function (Blueprint $table) {
            $table->id('post_con_id');
            $table->foreignId('post_id')->nullOnDelete('posts');
            $table->Text('text')->nullable();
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
        Schema::dropIfExists('post_cons');
    }
};
