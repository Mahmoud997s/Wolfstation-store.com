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
        Schema::create('plans', function (Blueprint $table) {
            $table->id('plan_id');
            $table->string('title')->nullable();
            $table->Text('describe')->nullable();
            $table->string('cost')->nullable();
            $table->string('le')->nullable();
            $table->string('discount')->nullable();
            $table->string('img')->nullable();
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
        Schema::dropIfExists('plans');
    }
};
