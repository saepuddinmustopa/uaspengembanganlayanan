<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrosirKita - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#f8fafc] flex font-sans antialiased min-h-screen">

    @include('admin.components.admin-sidebar')

<div class="flex-1 flex flex-col min-w-0 overflow-hidden">

    @include('admin.components.admin-header')

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <main class="p-6 space-y-6 flex-1 overflow-y-auto">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('products.index') }}" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition flex items-center gap-4">
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-xl text-xl">📦</div>
                    <div>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wider">Total Produk</p>
                        <h3 class="text-base font-bold text-gray-800 mt-0.5">{{ \App\Models\Product::count() }}</h3>
                        <p class="text-[11px] text-gray-400 mt-1">Klik untuk kelola</p>
                    </div>
                </a>

                <a href="{{ route('orders.index') }}" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition flex items-center gap-4">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl text-xl">📋</div>
                    <div>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wider">Total Pesanan</p>
                        <h3 class="text-base font-bold text-gray-800 mt-0.5">{{ \App\Models\Order::count() }}</h3>
                        <p class="text-[11px] text-gray-400 mt-1">Klik untuk kelola</p>
                    </div>
                </a>

                <a href="{{ route('customers.index') }}" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition flex items-center gap-4">
                    <div class="p-3 bg-purple-50 text-purple-600 rounded-xl text-xl">👥</div>
                    <div>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wider">Total Pelanggan</p>
                        <h3 class="text-base font-bold text-gray-800 mt-0.5">{{ \App\Models\Customer::count() }}</h3>
                        <p class="text-[11px] text-gray-400 mt-1">Klik untuk kelola</p>
                    </div>
                </a>

                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
                    <div class="p-3 bg-rose-50 text-rose-600 rounded-xl text-xl">💳</div>
                    <div>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wider">Total Pesanan</p>
                        <h3 class="text-base font-bold text-gray-800 mt-0.5">Rp {{ number_format(\App\Models\Order::sum('total'), 0, ',', '.') }}</h3>
                        <p class="text-[11px] text-gray-400 mt-1">Nilai keseluruhan</p>
                    </div>
                </div>
            </div>
            </div>

            <!-- Recent Orders Section -->
            <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-sm font-bold text-gray-800">Pesanan Terbaru</h3>
                    <a href="{{ route('orders.index') }}" class="text-xs text-blue-600 font-medium hover:underline">Lihat semua →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-600">
                        <thead>
                            <tr class="text-gray-400 border-b border-gray-100">
                                <th class="pb-3 font-semibold">No. Pesanan</th>
                                <th class="pb-3 font-semibold">Pelanggan</th>
                                <th class="pb-3 font-semibold">Total</th>
                                <th class="pb-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse (\App\Models\Order::latest()->take(5)->get() as $order)
                                <tr>
                                    <td class="py-3 font-bold text-blue-600">{{ $order->no_pesanan }}</td>
                                    <td class="py-3 text-gray-800 font-medium">{{ $order->user->name }}</td>
                                    <td class="py-3 font-semibold text-gray-700">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase 
                                            {{ $order->status === 'Baru' ? 'bg-blue-50 text-blue-600' : '' }}
                                            {{ $order->status === 'Diproses' ? 'bg-amber-50 text-amber-600' : '' }}
                                            {{ $order->status === 'Dikirim' ? 'bg-teal-50 text-teal-600' : '' }}
                                            {{ $order->status === 'Selesai' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                        ">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-3 text-center text-gray-500">Belum ada pesanan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        @include('admin.components.admin-footer')
    </div>
</div>

    <script>
        // Simple dashboard script
        console.log('Dashboard loaded successfully');
    </script>
