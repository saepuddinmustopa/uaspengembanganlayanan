<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - GrosirKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f8fafc] flex font-sans antialiased min-h-screen">
    @include('admin.components.admin-sidebar')

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        @include('admin.components.admin-header')

        <main class="p-6 flex-1 overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Daftar Pesanan</h2>
                <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    + Tambah Pesanan
                </a>
            </div>

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No. Pesanan</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Total</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm text-gray-800 font-medium">{{ $order->no_pesanan }}</td>
                                <td class="px-6 py-3 text-sm text-gray-800">{{ $order->user->name }}</td>
                                <td class="px-6 py-3 text-sm text-gray-800">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="px-6 py-3 text-sm">
                                    <span class="px-2 py-1 rounded text-xs font-semibold 
                                        {{ $order->status === 'Baru' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $order->status === 'Diproses' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $order->status === 'Dikirim' ? 'bg-purple-100 text-purple-800' : '' }}
                                        {{ $order->status === 'Selesai' ? 'bg-green-100 text-green-800' : '' }}
                                    ">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3 text-sm space-x-2 flex">
                                    <a href="{{ route('orders.edit', $order) }}" class="px-3 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200">Edit</a>
                                    <a href="{{ route('orders.show', $order) }}" class="px-3 py-1 bg-gray-100 text-gray-600 rounded hover:bg-gray-200">Lihat</a>
                                    <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada pesanan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </main>

        @include('admin.components.admin-footer')
    </div>
</body>
</html>
