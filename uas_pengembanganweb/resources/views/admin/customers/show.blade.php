<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan - GrosirKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f8fafc] flex font-sans antialiased min-h-screen">
    @include('admin.components.admin-sidebar')

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        @include('admin.components.admin-header')

        <main class="p-6 flex-1 overflow-y-auto">
            <div class="max-w-2xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Detail Pelanggan</h2>
                    <a href="{{ route('customers.index') }}" class="text-gray-600 hover:text-gray-800">← Kembali</a>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Nama Lengkap</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $customer->nama }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Email</p>
                        <p class="text-gray-800">{{ $customer->email }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Telepon</p>
                        <p class="text-gray-800">{{ $customer->telepon }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Alamat</p>
                        <p class="text-gray-800">{{ $customer->alamat ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Kota</p>
                        <p class="text-gray-800">{{ $customer->kota ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Status</p>
                        <p>
                            <span class="px-3 py-1 rounded text-xs font-semibold {{ $customer->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($customer->status) }}
                            </span>
                        </p>
                    </div>

                    <div class="border-t pt-4 flex gap-3">
                        <a href="{{ route('customers.edit', $customer) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Edit</a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" style="display:inline;">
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
