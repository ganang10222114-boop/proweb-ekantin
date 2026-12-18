<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = [
            ['code' => 'ORD-2026-001', 'buyer' => 'Andi', 'total' => 25000, 'status' => 'Menunggu'],
            ['code' => 'ORD-2026-002', 'buyer' => 'Sinta', 'total' => 17000, 'status' => 'Diproses'],
            ['code' => 'ORD-2026-003', 'buyer' => 'Raka', 'total' => 22000, 'status' => 'Selesai'],
        ];

        return view('admin.orders.index', compact('orders'));
    }
}
