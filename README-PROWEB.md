# PROWEB — E-Kantin STT Cipasung

Aplikasi pemesanan dan pengelolaan kantin berbasis web. Dokumen presentasi kelompok menjadi acuan ruang lingkup awal: pembeli melihat menu, mengelola keranjang, checkout dan memantau status pesanan; admin mengelola menu, pesanan, stok dan laporan penjualan.

## Kebutuhan
- Docker Desktop aktif (WSL2 backend)
- Git
- VS Code (opsional)

PHP dan Composer lokal tidak wajib; keduanya dijalankan di container.

## Menjalankan di komputer anggota
1. Clone repository.
2. Salin `.env.example` menjadi `.env`.
3. Jalankan `docker compose up -d --build`.
4. Jalankan `docker compose exec app composer install`.
5. Jalankan `docker compose exec app php artisan key:generate`.
6. Jalankan `docker compose exec app php artisan migrate --seed`.
7. Buka http://localhost:8081.

Jika project baru pertama kali dijalankan, pastikan migration dan seeder sudah tersedia. Jangan jalankan `migrate:fresh` pada database yang berisi data penting.

## Perintah sehari-hari
- `docker compose up -d` — nyalakan layanan
- `docker compose down` — hentikan layanan (data database tetap tersimpan)
- `docker compose logs -f app` — lihat log Laravel
- `docker compose exec app php artisan migrate` — jalankan migration baru
- `docker compose exec app composer install` — sinkronkan dependency
- `docker compose exec app php artisan test` — jalankan test

## Port
- Web: 8081
- MySQL dari host: 3308 (dari container gunakan host `db`, port `3306`)
- Redis dari host: 6380 (dari container gunakan host `redis`, port `6379`)

Jika port bentrok, ubah sisi kiri mapping port di `docker-compose.yml`, bukan port internal container.

## Kolaborasi Git
- `main`: versi stabil.
- Buat branch fitur: `feat/nama-fitur` atau `fix/nama-masalah`.
- Commit perubahan kecil dan jelas.
- Push branch lalu buat Pull Request ke `main`.
- Jangan commit `.env`, password, file `vendor/`, atau `node_modules/`.
- Setelah pull perubahan anggota lain, jalankan `docker compose exec app composer install` jika `composer.lock` berubah dan `docker compose exec app php artisan migrate` jika ada migration baru.

## Catatan keamanan
Kredensial database di contoh ini hanya untuk development lokal. Ganti sebelum deployment. Jangan gunakan `APP_DEBUG=true` di production. Setiap anggota membuat `.env` sendiri dari `.env.example`; jangan berbagi `APP_KEY` atau file `.env`.
