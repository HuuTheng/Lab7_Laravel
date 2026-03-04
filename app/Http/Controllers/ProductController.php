<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list() // Kiểm tra tên hàm có khớp với Route không
    {
        $products = [
            ['name' => 'iPhone 15', 'price' => 32000000],
            ['name' => 'Sạc dự phòng', 'price' => 500000],
        ];

        return view('products', compact('products'));
    }
} // Đảm bảo có đủ ngoặc đóng của Class