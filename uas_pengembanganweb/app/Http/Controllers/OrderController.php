<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = Order::with('user')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        return view('admin.orders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_pesanan' => 'required|string|unique:orders',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:Baru,Diproses,Dikirim,Selesai',
            'catatan' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        Order::create($validated);
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil ditambahkan');
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:Baru,Diproses,Dikirim,Selesai',
            'catatan' => 'nullable|string',
        ]);

        $order->update($validated);
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil diperbarui');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus');
    }
}
