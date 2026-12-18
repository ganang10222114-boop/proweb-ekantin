# Instalasi lokal anggota kelompok

1. Install dan jalankan Docker Desktop serta Git.
2. Clone repository: `git clone URL-REPOSITORY`.
3. Masuk ke folder repository.
4. Buat file environment: Windows CMD `copy .env.example .env`; PowerShell `Copy-Item .env.example .env`.
5. Build dan nyalakan container: `docker compose up -d --build`.
6. Install dependency: `docker compose exec app composer install`.
7. Buat application key: `docker compose exec app php artisan key:generate`.
8. Jalankan migration dan seeder: `docker compose exec app php artisan migrate --seed`.
9. Buka `http://localhost:8081`.

Jika aplikasi belum memiliki seeder, jalankan `php artisan migrate` saja. Jangan membuat akun admin dengan password tetap di source code; gunakan seeder development yang aman atau instruksi pembuatan akun lokal.
