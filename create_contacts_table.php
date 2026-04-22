<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

if (!Schema::hasTable('contacts')) {
    Schema::create('contacts', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->text('message');
        $table->string('status')->default('Chưa liên hệ'); // Chưa liên hệ, Đã liên hệ
        $table->text('reply_message')->nullable();
        $table->timestamps();
    });
    echo "Created contacts table.";
} else {
    echo "contacts table already exists.";
}
