<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $menus = [
            ['name' => 'Nasi Ayam Geprek', 'category' => 'Makanan', 'price' => 15000, 'emoji' => '🍗', 'tag' => 'Favorit'],
            ['name' => 'Mie Goreng Spesial', 'category' => 'Makanan', 'price' => 12000, 'emoji' => '🍜', 'tag' => 'Best seller'],
            ['name' => 'Es Teh Manis', 'category' => 'Minuman', 'price' => 5000, 'emoji' => '🧋', 'tag' => 'Segar'],
            ['name' => 'Roti Cokelat', 'category' => 'Snack', 'price' => 7000, 'emoji' => '🥐', 'tag' => 'Baru'],
        ];

        return view('buyer.home', compact('menus'));
    }
}
