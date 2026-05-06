<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TypeProduct;
use App\Models\Product;
use App\Models\Slide;

echo "CATEGORIES:\n";
print_r(TypeProduct::all(['id', 'name'])->toArray());

echo "\nPRODUCTS (first 5):\n";
print_r(Product::take(5)->get(['id', 'name', 'id_type'])->toArray());

echo "\nSLIDES:\n";
print_r(Slide::all()->toArray());
