# Panduan Visual Studio Code untuk Tim PROWEB

## 1. Membuka proyek

1. Jalankan Visual Studio Code.
2. Pilih **File → Open Folder**.
3. Pilih folder `C:\Users\USER\Projects\proweb`.
4. Pastikan Explorer menampilkan folder Laravel seperti `app`, `routes`, `resources`, `database`, dan file `docker-compose.yml`.

Buka folder utama proyek, bukan hanya folder `resources` atau `routes`.

## 2. Extension yang dapat membantu

Extension berikut bersifat opsional:

- PHP Intelephense — bantuan penulisan kode PHP.
- Laravel Blade Snippets — snippet untuk Blade.
- Laravel Extra Intellisense — bantuan autocomplete Laravel.
- Docker — melihat dan mengelola resource Docker dari VS Code.
- GitLens — melihat riwayat perubahan Git.
- Prettier — memformat beberapa jenis file frontend.

Gunakan extension yang disepakati tim. Extension tidak menggantikan proses pengujian aplikasi.

## 3. File yang sering dibuka

| Kebutuhan | Lokasi |
|---|---|
| Mengatur URL | `routes/web.php` |
| Mengatur proses halaman | `app/Http/Controllers/` |
| Mengatur tampilan | `resources/views/` |
| CSS dan JavaScript | `public/` |
| Model database | `app/Models/` |
| Struktur tabel | `database/migrations/` |
| Konfigurasi Docker | `docker-compose.yml` |
| Konfigurasi lokal | `.env` |

## 4. Terminal di VS Code

Buka terminal dengan menu **Terminal → New Terminal**. Pastikan terminal berada di folder utama proyek.

Contoh perintah:

```powershell
docker compose ps
docker compose exec app php artisan route:list
```

Jika terminal tidak berada di folder proyek, pindah menggunakan `cd` terlebih dahulu.

## 5. Cara mengedit dengan aman

1. Buka file yang menjadi tanggung jawab anggota.
2. Baca kode yang sudah ada sebelum mengubahnya.
3. Simpan perubahan dengan `Ctrl+S`.
4. Buka browser dan uji hasilnya.
5. Periksa tab **Problems** dan terminal jika ada error.
6. Beri tahu tim file apa saja yang diubah.

## 6. Jangan mengubah file bersama tanpa koordinasi

File yang perlu dikoordinasikan:
- `routes/web.php`
- `docker-compose.yml`
- `Dockerfile` dan konfigurasi Nginx
- `.env.example`
- migration database
- layout utama yang dipakai banyak halaman

File `.env` adalah konfigurasi lokal. Jangan mengirimkan isinya ke grup publik atau memasukkannya ke commit Git.

## 7. Saran struktur kerja

Setiap anggota sebaiknya mengerjakan fitur pada folder yang sudah disepakati. Gunakan nama file yang konsisten dan hindari membuat dua file berbeda untuk fungsi yang sama.
