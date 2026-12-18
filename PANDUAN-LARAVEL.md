# Panduan Laravel untuk Tim PROWEB

## 1. Laravel itu apa?

Laravel adalah framework PHP untuk membangun aplikasi web. Laravel membantu mengatur kode agar tidak semuanya ditulis dalam satu file. Di PROWEB, Laravel digunakan untuk mengatur halaman E-Kantin, proses pemesanan, pengelolaan menu, akun pengguna, dan laporan.

Laravel bukan pengganti HTML, CSS, atau JavaScript:
- **HTML** menyusun isi halaman.
- **CSS** mengatur tampilan.
- **JavaScript** menambahkan interaksi di browser.
- **PHP dan Laravel** mengatur proses di sisi server.
- **MySQL** menyimpan data aplikasi.

## 2. Alur kerja halaman Laravel

Contoh ketika pengguna membuka halaman menu:

1. Pengguna membuka URL `/menu`.
2. Laravel memeriksa alamat tersebut di `routes/web.php`.
3. Route memanggil method pada Controller.
4. Controller mengambil atau mengolah data.
5. Controller mengirim data ke file Blade.
6. Blade menghasilkan HTML yang ditampilkan browser.

Gambaran singkat:

`Browser → Route → Controller → Model/Database → Blade View → Browser`

## 3. Folder dan file penting

| Lokasi | Kegunaan |
|---|---|
| `app/Http/Controllers/` | Tempat Controller yang menangani permintaan pengguna. |
| `app/Models/` | Model untuk berinteraksi dengan tabel database. |
| `routes/web.php` | Daftar URL/route aplikasi web. |
| `resources/views/` | Halaman Blade yang ditampilkan kepada pengguna. |
| `resources/views/layouts/` | Kerangka/layout yang dapat dipakai banyak halaman. |
| `public/` | File publik seperti CSS, JavaScript, dan gambar. |
| `database/migrations/` | File untuk membuat atau mengubah struktur tabel. |
| `database/seeders/` | Data awal atau data contoh untuk database. |
| `config/` | Konfigurasi Laravel. |
| `.env` | Pengaturan lokal seperti koneksi database; jangan dibagikan ke publik. |

## 4. Istilah dasar

- **Route:** penghubung URL dengan fungsi aplikasi.
- **Controller:** tempat mengatur alur proses sebuah permintaan.
- **View/Blade:** tampilan halaman.
- **Model:** penghubung aplikasi dengan data.
- **Migration:** instruksi perubahan struktur database.
- **Seeder:** pengisi data awal.
- **Middleware:** pemeriksaan sebelum permintaan diteruskan, misalnya pemeriksaan login.
- **Validation:** pemeriksaan data yang dikirim pengguna.

## 5. Perintah Laravel yang sering digunakan

Jalankan dari PowerShell pada folder proyek, dengan perintah Docker:

```powershell
docker compose exec app php artisan about
docker compose exec app php artisan route:list
docker compose exec app php artisan make:controller NamaController
docker compose exec app php artisan make:model NamaModel -m
docker compose exec app php artisan make:migration create_nama_tabel_table
docker compose exec app php artisan migrate
docker compose exec app php artisan optimize:clear
```

Jangan menjalankan migration yang menghapus atau mengubah data penting tanpa persetujuan tim dan backup database.

## 6. Cara menambahkan halaman sederhana

Contoh route:

```php
use Illuminate\Support\Facades\Route;

Route::get('/contoh', function () {
    return view('contoh');
});
```

Buat file `resources/views/contoh.blade.php`:

```blade
<h1>Halaman Contoh PROWEB</h1>
<p>Ini halaman percobaan.</p>
```

Buka `http://localhost:8082/contoh` jika port lokal proyek masih menggunakan 8082.

## 7. Aturan kerja tim

1. Sebelum mengubah file, tarik perubahan terbaru dari GitHub.
2. Kerjakan fitur pada branch masing-masing.
3. Jangan mengubah `routes/web.php`, `.env`, migration, atau konfigurasi bersama tanpa koordinasi.
4. Gunakan nama Controller, Model, dan View yang jelas.
5. Uji halaman setelah perubahan.
6. Catat file yang diubah agar anggota lain mudah melakukan review.

## 8. Referensi belajar

Dokumentasi resmi Laravel: https://laravel.com/docs

Versi Laravel di proyek dapat dilihat dengan:

```powershell
docker compose exec app php artisan --version
```
