<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_cons', function (Blueprint $table) {
            $table->longText('options_json')->nullable()->after('img_post');
            $table->string('options_hash')->nullable()->after('options_json');
            $table->decimal('options_extra', 10, 2)->default(0)->after('options_hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_cons', function (Blueprint $table) {
            $table->dropColumn(['options_json', 'options_hash', 'options_extra']);
        });
    }
};
