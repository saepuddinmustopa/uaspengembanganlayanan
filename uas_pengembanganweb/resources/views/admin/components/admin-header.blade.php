<!-- Header -->
<header class="bg-white border-b border-gray-200 px-6 py-4">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
            <p class="text-sm text-gray-400 mt-1">Selamat datang kembali</p>
        </div>
        <div class="flex items-center gap-4">
            <!-- Search -->
            <input type="text" placeholder="Cari..." class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

            <!-- Notification -->
            <button class="p-2 hover:bg-gray-50 rounded-lg relative">
                🔔
                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg text-sm font-medium">
                    🚪 Logout
                </button>
            </form>
        </div>
    </div>
</header>
