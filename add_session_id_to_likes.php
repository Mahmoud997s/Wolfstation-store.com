<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

if (!Schema::hasColumn('likes', 'session_id')) {
    Schema::table('likes', function (Blueprint $table) {
        $table->string('session_id')->nullable()->after('user_id');
    });
    echo "Added session_id column to likes.\n";
} else {
    echo "Column session_id already exists in likes.\n";
}
