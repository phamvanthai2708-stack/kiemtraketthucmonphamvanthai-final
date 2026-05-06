<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TypeProduct;
use App\Models\Product;
use App\Models\Slide;

// 1. Cập nhật Loại sản phẩm
$cates = [
    1 => 'Đồ ăn vặt cay',
    2 => 'Bánh tráng & Snack',
    3 => 'Trái cây sấy',
    4 => 'Trà sữa & Đồ uống',
    5 => 'Ăn vặt Hot Trend',
    6 => 'Đồ chiên',
    7 => 'Chè & Tráng miệng'
];

foreach ($cates as $id => $name) {
    TypeProduct::where('id', $id)->update(['name' => $name]);
}
echo "Updated Categories.\n";

// 2. Cập nhật một số Sản phẩm mẫu
$products = [
    ['name' => 'Chân gà sả tắc', 'id_type' => 1, 'image' => 'chan_ga.png', 'unit_price' => 50000],
    ['name' => 'Bánh tráng trộn', 'id_type' => 2, 'image' => 'banh_trang.png', 'unit_price' => 25000],
    ['name' => 'Khô bò lá chanh', 'id_type' => 1, 'image' => 'kho_bo.png', 'unit_price' => 75000],
    ['name' => 'Trà sữa trân châu', 'id_type' => 4, 'image' => 'tra_sua.png', 'unit_price' => 35000],
    ['name' => 'Cơm cháy chà bông', 'id_type' => 2, 'image' => 'com_chay_cha_bong.png', 'unit_price' => 45000],
];

// Cập nhật 5 sản phẩm đầu tiên thành sản phẩm mới
$firstProducts = Product::take(5)->get();
foreach ($firstProducts as $index => $prod) {
    if (isset($products[$index])) {
        $prod->update($products[$index]);
    }
}
echo "Updated Sample Products.\n";

// 3. Cập nhật Slide
Slide::where('id', 1)->update(['image' => 'banner_snack.png']);
Slide::where('id', 2)->update(['image' => 'banner_snack.png']);
echo "Updated Slides.\n";
