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
        Schema::create('offars', function (Blueprint $table) {
            $table->id('offar_id');
            $table->foreignId('cat_id')->nullOnDelete('cats');
            $table->foreignId('bab_id')->nullOnDelete('babs');
            $table->foreignId('brand_id')->nullOnDelete('brands');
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
        Schema::dropIfExists('offars');
    }
};
