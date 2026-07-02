<!-- Sidebar -->
<div class="w-64 bg-white border-r border-gray-200 flex flex-col min-h-screen">
    <!-- Logo -->
    <div class="p-4 border-b border-gray-200">
        <h1 class="text-xl font-bold text-gray-800">GrosirKita</h1>
        <p class="text-xs text-gray-400 mt-1">Dashboard Admin</p>
    </div>

    <!-- Menu Navigation -->
    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} font-medium text-sm">
            📊 Dashboard
        </a>
        <a href="{{ route('products.index') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('products.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} font-medium text-sm">
            📦 Produk
        </a>
        <a href="{{ route('orders.index') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('orders.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} font-medium text-sm">
            📋 Pesanan
        </a>
        <a href="{{ route('customers.index') }}" class="block px-4 py-2 rounded-lg {{ request()->routeIs('customers.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }} font-medium text-sm">
            👥 Pelanggan
        </a>
    </nav>

    <!-- User Profile -->
    <div class="p-4 border-t border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                <span class="text-blue-600 font-bold">AD</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-800 truncate">Admin</p>
                <p class="text-xs text-gray-400">Administrator</p>
            </div>
        </div>
    </div>
</div>
