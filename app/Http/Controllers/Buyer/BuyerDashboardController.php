<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class BuyerDashboardController extends Controller
{
    public function index()
    {
        $buyerId = auth()->id();
        $orders = Order::query()
            ->where('user_id', $buyerId)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('buyer.buyer-dashboard', compact('orders'));
    }
}

