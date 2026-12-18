# Panduan Docker untuk Tim PROWEB

## 1. Docker itu apa?

Docker menjalankan aplikasi di dalam lingkungan terpisah yang disebut **container**. Tujuannya agar anggota tim menggunakan lingkungan pengembangan yang relatif sama tanpa harus memasang semua layanan secara manual di Windows.

Pada proyek PROWEB, Docker Compose mengatur beberapa layanan:

| Layanan | Fungsi |
|---|---|
| `app` | Menjalankan PHP dan kode Laravel. |
| `nginx` | Menerima permintaan browser dan meneruskannya ke aplikasi. |
| `db` | Menjalankan MySQL untuk menyimpan data. |
| `redis` | Layanan cache/penyimpanan data sementara jika digunakan aplikasi. |

Nama layanan mengikuti konfigurasi `docker-compose.yml`. Jangan mengganti nama layanan tanpa koordinasi karena nama tersebut dapat dipakai oleh konfigurasi lain.

## 2. Yang perlu dipasang

- Docker Desktop untuk Windows.
- WSL 2 yang aktif jika Docker Desktop menggunakan backend WSL.
- Visual Studio Code.
- Git.

Pastikan Docker Desktop sudah berjalan sebelum menjalankan perintah Docker.

## 3. Menjalankan proyek

Buka PowerShell di folder proyek:

```powershell
cd C:\Users\USER\Projects\proweb
docker compose up -d
docker compose ps
```

Jika semua layanan berjalan, buka:

`http://localhost:8082`

Port tersebut sesuai konfigurasi yang sebelumnya dipakai tim. Jika `docker-compose.yml` berubah, periksa kembali bagian `ports`.

## 4. Perintah Docker yang sering digunakan

```powershell
# Menjalankan container di latar belakang
docker compose up -d

# Melihat status container
docker compose ps

# Melihat log semua layanan
docker compose logs

# Mengikuti log aplikasi
docker compose logs -f app

# Masuk menjalankan perintah Laravel di container app
docker compose exec app php artisan about

# Menghentikan container tanpa menghapus volume database
docker compose down

# Membangun ulang image jika Dockerfile berubah
docker compose build app
docker compose up -d
```

Tekan `Ctrl+C` untuk menghentikan tampilan log yang sedang diikuti.

## 5. Perhatian penting tentang database

Database MySQL menggunakan Docker volume agar data tetap tersimpan ketika container dihentikan.

**Jangan menjalankan perintah berikut sembarangan:**

```powershell
docker compose down -v
```

Opsi `-v` dapat menghapus volume database dan menyebabkan data lokal hilang. Gunakan hanya jika tim memang sepakat menghapus seluruh data lokal dan sudah memiliki backup.

Jangan membagikan password database atau isi `.env` ke GitHub.

## 6. Jika website tidak bisa dibuka

Lakukan pemeriksaan berurutan:

1. Pastikan Docker Desktop aktif.
2. Jalankan `docker compose ps`.
3. Pastikan container `app`, `nginx`, dan `db` berjalan.
4. Periksa log dengan `docker compose logs --tail=100 app nginx db`.
5. Pastikan alamat dan port browser sesuai konfigurasi.
6. Jika error database, periksa `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`, lalu cocokkan dengan konfigurasi layanan database di `docker-compose.yml`.
7. Jangan mengubah atau menghapus volume database sebagai percobaan pertama.

## 7. Perbedaan perintah

- `docker compose stop`: menghentikan container, tetapi tidak menghapusnya.
- `docker compose down`: menghentikan dan menghapus container/network proyek; volume bernama tetap ada secara default.
- `docker compose up -d`: membuat/menjalankan layanan di latar belakang.
- `docker compose exec app ...`: menjalankan perintah di container `app` yang sedang aktif.

Dokumentasi resmi: https://docs.docker.com/
