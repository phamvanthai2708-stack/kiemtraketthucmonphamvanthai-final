<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use App\Models\User;

if (!Schema::hasColumn('users', 'level')) {
    Schema::table('users', function (Blueprint $table) {
        $table->integer('level')->default(3);
    });
    echo "Added level column. ";
}

$user = new User();
$user->full_name = 'Admin';
$user->email = 'admin@gmail.com';
$user->password = bcrypt('123456');
$user->level = 1;
$user->save();

echo "Admin user created: admin@gmail.com / 123456";
