<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan - GrosirKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f8fafc] flex font-sans antialiased min-h-screen">
    @include('admin.components.admin-sidebar')

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        @include('admin.components.admin-header')

        <main class="p-6 flex-1 overflow-y-auto">
            <div class="max-w-2xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Tambah Pesanan Baru</h2>
                    <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-gray-800">← Kembali</a>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <form action="{{ route('orders.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No. Pesanan *</label>
                            <input type="text" name="no_pesanan" value="{{ old('no_pesanan', 'INV/' . date('dmy') . '/' . rand(1000, 9999)) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_pesanan') border-red-500 @enderror" placeholder="INV/DDMMYY/XXXX" required>
                            @error('no_pesanan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Total (Rp) *</label>
                            <input type="number" name="total" value="{{ old('total') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('total') border-red-500 @enderror" placeholder="0" step="0.01" min="0" required>
                            @error('total') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Baru" {{ old('status') === 'Baru' ? 'selected' : '' }}>Baru</option>
                                <option value="Diproses" {{ old('status') === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="Dikirim" {{ old('status') === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                <option value="Selesai" {{ old('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                            <textarea name="catatan" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('catatan') border-red-500 @enderror" placeholder="Catatan pesanan">{{ old('catatan') }}</textarea>
                            @error('catatan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Simpan Pesanan</button>
                            <a href="{{ route('orders.index') }}" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-medium">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        @include('admin.components.admin-footer')
    </div>
</body>
</html>
