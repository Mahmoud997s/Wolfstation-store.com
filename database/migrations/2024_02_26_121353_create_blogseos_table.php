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
        Schema::create('blogseos', function (Blueprint $table) {
            $table->id('blogseo_id');
            $table->string('tayeb')->nullable();
            $table->string('id')->nullable();
            $table->string('title')->nullable();
            $table->Text('describe')->nullable();
            $table->longText('kyword')->nullable();
            $table->string('name')->nullable();
            $table->longText('text')->nullable();
            $table->string('cost')->nullable();
            $table->string('le')->nullable();
            $table->string('url')->nullable();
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
        Schema::dropIfExists('blogseos');
    }
};
