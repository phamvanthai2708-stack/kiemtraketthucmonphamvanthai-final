<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$moreProducts = [
    ['name' => 'Gân bò dầm cóc', 'id_type' => 1, 'image' => 'chan_ga.png', 'unit_price' => 85000, 'promotion_price' => 80000, 'unit' => 'hũ', 'new' => 1],
    ['name' => 'Bánh tráng tỏi phi', 'id_type' => 2, 'image' => 'banh_trang.png', 'unit_price' => 15000, 'promotion_price' => 0, 'unit' => 'túi', 'new' => 0],
    ['name' => 'Khô heo giả bò', 'id_type' => 1, 'image' => 'kho_bo.png', 'unit_price' => 55000, 'promotion_price' => 0, 'unit' => 'túi', 'new' => 0],
    ['name' => 'Trà vải hạt sen', 'id_type' => 4, 'image' => 'tra_sua.png', 'unit_price' => 30000, 'promotion_price' => 0, 'unit' => 'ly', 'new' => 1],
    ['name' => 'Chè Thái sầu riêng', 'id_type' => 7, 'image' => 'tra_sua.png', 'unit_price' => 35000, 'promotion_price' => 0, 'unit' => 'ly', 'new' => 0],
    ['name' => 'Khoai lang kén', 'id_type' => 6, 'image' => 'chan_ga.png', 'unit_price' => 25000, 'promotion_price' => 0, 'unit' => 'phần', 'new' => 0],
    ['name' => 'Nem chua rán', 'id_type' => 6, 'image' => 'kho_bo.png', 'unit_price' => 30000, 'promotion_price' => 25000, 'unit' => 'phần', 'new' => 1],
    ['name' => 'Dồi sụn nướng', 'id_type' => 6, 'image' => 'chan_ga.png', 'unit_price' => 35000, 'promotion_price' => 0, 'unit' => 'phần', 'new' => 0],
    ['name' => 'Bánh tráng muối nhuyễn', 'id_type' => 2, 'image' => 'banh_trang.png', 'unit_price' => 10000, 'promotion_price' => 0, 'unit' => 'túi', 'new' => 0],
    ['name' => 'Trà tắc khổng lồ', 'id_type' => 4, 'image' => 'tra_sua.png', 'unit_price' => 15000, 'promotion_price' => 0, 'unit' => 'ly', 'new' => 0],
];

foreach ($moreProducts as $data) {
    Product::create(array_merge($data, ['description' => 'Món ăn vặt thơm ngon, được chế biến từ nguyên liệu sạch, đảm bảo an toàn vệ sinh thực phẩm.']));
}

echo "Added " . count($moreProducts) . " more diverse snack products.\n";
