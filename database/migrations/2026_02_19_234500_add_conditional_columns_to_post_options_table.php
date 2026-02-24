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
        Schema::table('post_options', function (Blueprint $column) {
            $column->unsignedBigInteger('depends_on_option_id')->nullable()->after('type');
            $column->string('depends_on_value')->nullable()->after('depends_on_option_id');
            
            // Optional: Index for performance
            $column->index('depends_on_option_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_options', function (Blueprint $column) {
            $column->dropColumn(['depends_on_option_id', 'depends_on_value']);
        });
    }
};
