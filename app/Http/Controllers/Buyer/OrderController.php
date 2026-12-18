<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = [
            ['code' => 'ORD-2026-001', 'date' => '19 Desember 2026', 'total' => 25000, 'status' => 'Diproses'],
            ['code' => 'ORD-2026-002', 'date' => '18 Desember 2026', 'total' => 17000, 'status' => 'Selesai'],
        ];

        return view('buyer.orders.index', compact('orders'));
    }

    public function show(string $order): View
    {
        return view('buyer.orders.show', ['orderCode' => $order]);
    }
}
