<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $items = [
            ['name' => 'Nasi Ayam Geprek', 'price' => 15000, 'qty' => 1, 'emoji' => '🍗'],
            ['name' => 'Es Teh Manis', 'price' => 5000, 'qty' => 2, 'emoji' => '🧋'],
        ];

        return view('buyer.cart.index', compact('items'));
    }
}
