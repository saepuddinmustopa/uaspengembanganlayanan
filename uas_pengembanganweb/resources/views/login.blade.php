<?php
// Simulasi penanganan login sederhana
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $message = "<div class='p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200'>Login berhasil! (Simulasi)</div>";
    } else {
        $message = "<div class='p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200'>Email/Username dan Password wajib diisi!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrosirKita - Belanja Grosir Mudah & Hemat</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col justify-between text-gray-800">

    <div class="max-w-7xl mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-8 p-4 md:p-8 items-center my-auto">

        <div class="lg:col-span-7 space-y-6 pr-0 lg:pr-8">
            <div class="text-2xl font-bold text-blue-600 flex items-center gap-2">
                <i class="fas fa-shopping-cart"></i> Grosir<span class="text-gray-900">Kita</span>
            </div>

            <div class="inline-block bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-blue-200">
                Platform E-Commerce Grosir Terpercaya
            </div>

            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-gray-900 leading-tight">
                Belanja Grosir<br><span class="text-blue-600">Mudah & Hemat</span>
            </h1>

            <p class="text-gray-600 text-base md:text-lg max-w-xl">
                Dapatkan produk berkualitas dengan harga terbaik untuk bisnis Anda. Bergabung bersama ribuan reseller & toko di seluruh Indonesia.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
                <div class="flex gap-4 p-4 bg-white rounded-xl shadow-xs border border-gray-100">
                    <div class="w-12 h-12 shrink-0 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xl"><i class="fas fa-tags"></i></div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Harga Grosir Terbaik</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Dapatkan harga spesial untuk pembelian jumlah besar.</p>
                    </div>
                </div>
                <div class="flex gap-4 p-4 bg-white rounded-xl shadow-xs border border-gray-100">
                    <div class="w-12 h-12 shrink-0 bg-green-100 text-green-600 rounded-lg flex items-center justify-center text-xl"><i class="fas fa-box-open"></i></div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Produk Lengkap</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Ribuan produk dari berbagai kategori bisnis Anda.</p>
                    </div>
                </div>
                <div class="flex gap-4 p-4 bg-white rounded-xl shadow-xs border border-gray-100">
                    <div class="w-12 h-12 shrink-0 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center text-xl"><i class="fas fa-truck"></i></div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Pengiriman Cepat</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Pengiriman cepat & aman ke seluruh Indonesia.</p>
                    </div>
                </div>
                <div class="flex gap-4 p-4 bg-white rounded-xl shadow-xs border border-gray-100">
                    <div class="w-12 h-12 shrink-0 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center text-xl"><i class="fas fa-shield-alt"></i></div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Aman & Terpercaya</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Transaksi aman dengan sistem terjamin.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 w-full max-w-md mx-auto lg:mx-0">
            <div class="bg-white p-6 md:p-8 rounded-2xl shadow-md border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-900">Selamat Datang Kembali</h2>
                <p class="text-sm text-gray-500 mt-1 mb-6">Login untuk melanjutkan ke akun Anda</p>

                {!! $message !!}

                <form action="" method="POST" id="loginForm" class="space-y-4">
                    @csrf
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-1.5">Email / Username</label>
                        <div class="relative">
                            <i class="far fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" id="username" name="username" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-blue-500 focus:bg-white transition" placeholder="Masukkan email atau username" required>
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="password" id="password" name="password" class="w-full pl-10 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-blue-500 focus:bg-white transition" placeholder="Masukkan password" required>
                            <i class="far fa-eye-slash absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer hover:text-gray-600" id="togglePassword"></i>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm pt-1">
                        <label class="flex items-center gap-2 text-gray-600 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded-sm border-gray-300 text-blue-600 focus:ring-blue-500"> Ingat saya
                        </label>
                        <a href="#" class="text-blue-600 font-medium hover:underline">Lupa password?</a>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-lg shadow-sm hover:shadow-md transition flex items-center justify-center gap-2 cursor-pointer group">
                        <i class="fas fa-user-check"></i> Login Sekarang <i class="fas fa-arrow-right transition-transform group-hover:translate-x-1"></i>
                    </button>
                </form>

                <div class="relative flex items-center justify-center my-6">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                    <span class="relative bg-white px-3 text-xs text-gray-400 uppercase tracking-wider">atau masuk dengan</span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <button class="flex items-center justify-center gap-2 border border-gray-200 rounded-lg py-2 text-sm font-medium hover:bg-gray-50 transition cursor-pointer">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" class="w-4 h-4" alt="Google"> Google
                    </button>
                    <button class="flex items-center justify-center gap-2 border border-gray-200 rounded-lg py-2 text-sm font-medium hover:bg-gray-50 transition cursor-pointer">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b9/2023_Facebook_icon.svg" class="w-4 h-4" alt="Facebook"> Facebook
                    </button>
                </div>

                <p class="text-center text-sm text-gray-600 mt-6">Belum punya akun? <a href="#" class="text-blue-600 font-semibold hover:underline">Daftar sekarang</a></p>
            </div>
        </div>
    </div>

    <footer class="bg-white border-t border-gray-100 w-full mt-8">
        <div class="max-w-7xl mx-auto px-4 md:px-8 py-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center md:text-left border-b border-gray-100 pb-6 mb-6">
                <div class="flex flex-col md:flex-row items-center gap-3">
                    <i class="fas fa-user-shield text-2xl text-blue-600"></i>
                    <div>
                        <strong class="block text-sm text-gray-900">100% Aman</strong>
                        <p class="text-xs text-gray-500">Data & transaksi terlindungi</p>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row items-center gap-3">
                    <i class="fas fa-headset text-2xl text-blue-600"></i>
                    <div>
                        <strong class="block text-sm text-gray-900">Customer Support</strong>
                        <p class="text-xs text-gray-500">Layanan pelanggan siap membantu</p>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row items-center gap-3">
                    <i class="fas fa-award text-2xl text-blue-600"></i>
                    <div>
                        <strong class="block text-sm text-gray-900">Kualitas Terjamin</strong>
                        <p class="text-xs text-gray-500">Produk original kualitas terbaik</p>
                    </div>
                </div>
            </div>
            <div class="text-center text-xs text-gray-400 leading-relaxed">
                &copy; 2026 GrosirKita. All rights reserved.<br>
                <span class="text-gray-400/80">Platform e-commerce grosir terpercaya di Indonesia.</span>
            </div>
        </div>
    </footer>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>
