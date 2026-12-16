# Pertemuan 13 · Hello World dengan Laravel

**Erlangga Rizqi Dwi Raswanto · 5025241179 · PBKK C 2026**

Praktikum ini mendemonstrasikan respons langsung dari route, respons dari controller, dan tampilan Blade yang menerima data dari controller. Aplikasi tidak memerlukan database maupun kompilasi aset frontend.

## Menjalankan proyek

Dengan PHP 8.4 atau lebih baru beserta Composer, jalankan dari folder pertemuan ini.

```powershell
Set-Location laravel-hello-world
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8130
```

Pada komputer yang dipakai untuk praktikum ini, PHP dan Composer tersedia secara portabel. Jalankan perintah berikut dari folder proyek jika keduanya belum tersedia di PATH.

```powershell
$laravelTools = Join-Path $env:LOCALAPPDATA 'PBKK\laravel-tools'
& "$laravelTools\php\php.exe" artisan serve --host=127.0.0.1 --port=8130
```

Buka [beranda praktikum](http://127.0.0.1:8130/).

| Rute | Implementasi | Hasil |
| --- | --- | --- |
| / | Route::view dan Blade | Beranda dan daftar rute |
| /helo | Closure | Hello World |
| /hello | GreetingController::hello | Hello World |
| /halo | Closure | Halo, bro |
| /halo-juga | GreetingController::reply dan Blade | Halo juga, bro |

Definisi rute ada di [web.php](laravel-hello-world/routes/web.php). Logika sapaan ada di [GreetingController.php](laravel-hello-world/app/Http/Controllers/GreetingController.php). Beranda dan tampilan sapaan ada di [folder views](laravel-hello-world/resources/views).

[Draf HTML laporan](draft-laporan.html)

## Bukti dan draf publikasi

Lima tangkapan layar hasil pengujian tersedia di [folder screenshots](screenshots). Untuk menerbitkan laporan, salin draf ke editor dalam mode HTML, unggah gambar, lalu ganti setiap sumber gambar relatif dengan URL gambar dari editor. Tambahkan tautan ke folder kode ketika versi ini sudah tersedia di repositori publik.
