<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - GrosirKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f8fafc] flex font-sans antialiased min-h-screen">
    @include('admin.components.admin-sidebar')

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        @include('admin.components.admin-header')

        <main class="p-6 flex-1 overflow-y-auto">
            <div class="max-w-2xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Detail Produk</h2>
                    <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-800">← Kembali</a>
                </div>

                <!-- Detail -->
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Nama Produk</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $product->nama }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Deskripsi</p>
                        <p class="text-gray-800">{{ $product->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Harga</p>
                            <p class="text-lg font-semibold text-blue-600">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Stok</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $product->stok }} pcs</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 font-medium">Kategori</p>
                        <p class="text-gray-800">{{ $product->kategori ?? 'Tidak ada kategori' }}</p>
                    </div>

                    <div class="border-t pt-4 flex gap-3">
                        <a href="{{ route('products.edit', $product) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Edit
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700" onclick="return confirm('Yakin hapus?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        @include('admin.components.admin-footer')
    </div>
</body>
</html>
