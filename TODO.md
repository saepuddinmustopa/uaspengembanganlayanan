# TODO - Fitur Login & Akses Khusus Pembeli

- [x] Tambah kolom `role` pada tabel `users` lewat migration
- [x] Buat middleware `RoleMiddleware` untuk membatasi route berdasarkan role
- [x] Update `routes/web.php`:
  - [x] Bungkus route admin dengan `middleware(['auth','role:admin'])`
  - [x] Tambah route buyer `/buyer/dashboard` dengan `middleware(['auth','role:buyer'])`
- [x] Update `app/Http/Controllers/Auth/LoginController.php` supaya redirect berdasarkan role
- [x] Buat view pembeli `resources/views/buyer/buyer-dashboard.blade.php`
- [x] Tambah `app/Http/Kernel.php` untuk registrasi route middleware `role`
- [ ] Jalankan `php artisan migrate` (pastikan migration sukses)
- [ ] Test manual:
  - [ ] Login admin -> masuk `/admin/dashboard`
  - [ ] Login buyer -> masuk `/buyer/dashboard`
  - [ ] Buyer tidak bisa akses `/admin/dashboard`

