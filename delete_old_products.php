<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\BillDetail;

// Xóa chi tiết hóa đơn liên quan đến các sản phẩm sắp xóa
BillDetail::where('id_product', '>=', 6)->delete();

// Xóa các sản phẩm từ ID 6 trở đi
$deletedCount = Product::where('id', '>=', 6)->delete();

echo "Deleted $deletedCount products (ID >= 6) and their related bill details.\n";
