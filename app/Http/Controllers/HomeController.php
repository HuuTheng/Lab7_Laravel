<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Nguyen Van A',
            'age' => 20,
            'school' => 'Đại học CNTT'
        ];

        return view('welcome', compact('data'));
    }

    public function multiplication($n)
    {
        // Kiểm tra xem n có phải là số nguyên dương hay không
        $isValid = is_numeric($n) && $n > 0;

        return view('multiplication', compact('n', 'isValid'));
    }

}