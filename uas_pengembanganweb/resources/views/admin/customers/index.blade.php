<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan - GrosirKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f8fafc] flex font-sans antialiased min-h-screen">
    @include('admin.components.admin-sidebar')

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        @include('admin.components.admin-header')

        <main class="p-6 flex-1 overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Daftar Pelanggan</h2>
                <a href="{{ route('customers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    + Tambah Pelanggan
                </a>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Customers Table -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Telepon</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Kota</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm text-gray-800 font-medium">{{ $customer->nama }}</td>
                                <td class="px-6 py-3 text-sm text-gray-800">{{ $customer->email }}</td>
                                <td class="px-6 py-3 text-sm text-gray-800">{{ $customer->telepon }}</td>
                                <td class="px-6 py-3 text-sm text-gray-800">{{ $customer->kota ?? '-' }}</td>
                                <td class="px-6 py-3 text-sm">
                                    <span class="px-2 py-1 rounded text-xs font-semibold {{ $customer->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($customer->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-sm space-x-2 flex">
                                    <a href="{{ route('customers.edit', $customer) }}" class="px-3 py-1 bg-blue-100 text-blue-600 rounded hover:bg-blue-200">Edit</a>
                                    <a href="{{ route('customers.show', $customer) }}" class="px-3 py-1 bg-gray-100 text-gray-600 rounded hover:bg-gray-200">Lihat</a>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-100 text-red-600 rounded hover:bg-red-200" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada pelanggan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $customers->links() }}
            </div>
        </main>

        @include('admin.components.admin-footer')
    </div>
</body>
</html>
