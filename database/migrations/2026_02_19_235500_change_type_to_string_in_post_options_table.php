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
        Schema::table('post_options', function (Blueprint $table) {
            // Change enum to string to allow 'op' and future types without truncation
            $table->string('type', 50)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_options', function (Blueprint $table) {
            $table->enum('type', ['options', 'input', 'select'])->change();
        });
    }
};
