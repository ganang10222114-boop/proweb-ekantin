<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = [
            ['name' => 'Nasi Ayam Geprek', 'category' => 'Makanan', 'price' => 15000, 'stock' => 18, 'status' => 'Tersedia'],
            ['name' => 'Mie Goreng Spesial', 'category' => 'Makanan', 'price' => 12000, 'stock' => 0, 'status' => 'Habis'],
            ['name' => 'Es Teh Manis', 'category' => 'Minuman', 'price' => 5000, 'stock' => 30, 'status' => 'Tersedia'],
        ];

        return view('admin.menus.index', compact('menus'));
    }
}
