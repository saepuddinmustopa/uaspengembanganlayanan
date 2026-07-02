<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50">
<div class="min-h-screen p-6">
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-blue-900">Dashboard Pembeli</h1>
                <p class="text-sm text-blue-700">Akun Anda: {{ auth()->user()->name }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800" type="submit">Logout</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow p-4">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold text-gray-900">Daftar Pesanan Anda</h2>
            </div>

            @if($orders->count() === 0)
                <div class="text-gray-600">Belum ada pesanan.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left">
                                <th class="p-2 border-b">No Pesanan</th>
                                <th class="p-2 border-b">Total</th>
                                <th class="p-2 border-b">Status</th>
                                <th class="p-2 border-b">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td class="p-2 border-b">{{ $order->no_pesanan }}</td>
                                    <td class="p-2 border-b">{{ $order->total }}</td>
                                    <td class="p-2 border-b">{{ $order->status }}</td>
                                    <td class="p-2 border-b">{{ $order->created_at?->format('Y-m-d') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
</body>
</html>

