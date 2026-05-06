<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$newProducts = [
    ['name' => 'Mực rim me', 'id_type' => 1, 'image' => 'chan_ga.png', 'unit_price' => 65000, 'promotion_price' => 60000, 'unit' => 'hũ', 'new' => 1],
    ['name' => 'Da heo cháy tỏi', 'id_type' => 1, 'image' => 'kho_bo.png', 'unit_price' => 40000, 'promotion_price' => 0, 'unit' => 'hũ', 'new' => 0],
    ['name' => 'Bánh tráng phơi sương', 'id_type' => 5, 'image' => 'banh_trang.png', 'unit_price' => 35000, 'promotion_price' => 0, 'unit' => 'túi', 'new' => 1],
    ['name' => 'Cơm cháy lắc khô gà', 'id_type' => 2, 'image' => 'banh_trang.png', 'unit_price' => 45000, 'promotion_price' => 40000, 'unit' => 'túi', 'new' => 0],
    ['name' => 'Khoai tây sấy phô mai', 'id_type' => 3, 'image' => 'banh_trang.png', 'unit_price' => 30000, 'promotion_price' => 0, 'unit' => 'túi', 'new' => 0],
    ['name' => 'Mít sấy giòn', 'id_type' => 3, 'image' => 'chan_ga.png', 'unit_price' => 55000, 'promotion_price' => 50000, 'unit' => 'túi', 'new' => 0],
    ['name' => 'Trà đào cam sả', 'id_type' => 4, 'image' => 'tra_sua.png', 'unit_price' => 25000, 'promotion_price' => 0, 'unit' => 'ly', 'new' => 1],
    ['name' => 'Sữa tươi trân châu đường đen', 'id_type' => 4, 'image' => 'tra_sua.png', 'unit_price' => 35000, 'promotion_price' => 30000, 'unit' => 'ly', 'new' => 0],
    ['name' => 'Cá viên chiên mắm', 'id_type' => 6, 'image' => 'chan_ga.png', 'unit_price' => 20000, 'promotion_price' => 0, 'unit' => 'phần', 'new' => 0],
    ['name' => 'Xúc xích Đức chiên', 'id_type' => 6, 'image' => 'kho_bo.png', 'unit_price' => 15000, 'promotion_price' => 0, 'unit' => 'cái', 'new' => 0],
    ['name' => 'Chè dưỡng nhan', 'id_type' => 7, 'image' => 'tra_sua.png', 'unit_price' => 25000, 'promotion_price' => 0, 'unit' => 'chai', 'new' => 1],
    ['name' => 'Bánh tráng cuốn', 'id_type' => 2, 'image' => 'banh_trang.png', 'unit_price' => 20000, 'promotion_price' => 0, 'unit' => 'phần', 'new' => 0],
];

foreach ($newProducts as $data) {
    Product::create(array_merge($data, ['description' => 'Món ăn vặt thơm ngon, sạch sẽ, đảm bảo vệ sinh an toàn thực phẩm.']));
}

echo "Added " . count($newProducts) . " new products.\n";
