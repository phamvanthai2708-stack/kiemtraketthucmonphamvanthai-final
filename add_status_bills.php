<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

if (!Schema::hasColumn('bills', 'status')) {
    Schema::table('bills', function (Blueprint $table) {
        $table->string('status')->default('mới');
    });
    echo "Added status column to bills.";
} else {
    echo "status column already exists.";
}
