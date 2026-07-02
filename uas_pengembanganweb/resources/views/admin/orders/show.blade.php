<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - GrosirKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f8fafc] flex font-sans antialiased min-h-screen">
    @include('admin.components.admin-sidebar')

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        @include('admin.components.admin-header')

        <main class="p-6 flex-1 overflow-y-auto">
            <div class="max-w-2xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Detail Pesanan</h2>
                    <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-gray-800">← Kembali</a>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">No. Pesanan</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $order->no_pesanan }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Pelanggan</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $order->user->name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Total</p>
                        <p class="text-lg font-semibold text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Status</p>
                        <p>
                            <span class="px-3 py-1 rounded text-sm font-semibold 
                                {{ $order->status === 'Baru' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $order->status === 'Diproses' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $order->status === 'Dikirim' ? 'bg-purple-100 text-purple-800' : '' }}
                                {{ $order->status === 'Selesai' ? 'bg-green-100 text-green-800' : '' }}
                            ">
                                {{ $order->status }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Catatan</p>
                        <p class="text-gray-800">{{ $order->catatan ?? 'Tidak ada catatan' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Tanggal Dibuat</p>
                        <p class="text-gray-800">{{ $order->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>

                    <div class="border-t pt-4 flex gap-3">
                        <a href="{{ route('orders.edit', $order) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Edit</a>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        @include('admin.components.admin-footer')
    </div>
</body>
</html>
