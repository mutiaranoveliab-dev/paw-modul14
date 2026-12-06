# Modul 11 - file pendukung (timpa ke project modul11)

Zip ini BUKAN project Laravel utuh, hanya file yang dibuat/diubah pada Modul 11.

1. Salin modul10 -> modul11, hapus folder .git.
2. Salin semua isi folder ini ke modul11 (struktur folder sudah sama, pilih Replace).
3. routes/web.php: ganti route / bawaan dengan: Route::redirect(\x27/\x27, \x27/employees\x27);
   Pastikan route home, profile, dan Route::resource(\x27employees\x27, EmployeeController::class) ada.
4. .env: ganti blok DB_* dengan isi .env.database.example
5. Buat database data_master di phpMyAdmin (MySQL XAMPP aktif).
6. index.blade.php: ganti tabel sesuai subbab 6.2 modul. create.blade.php: tambah dropdown Position sesuai subbab 7.2.
7. Jalankan: php artisan migrate:fresh --seed, lalu npm run dev dan php artisan serve.
8. Upload ke GitHub: subbab 11.2 modul.
