# Panduan Git dan GitHub untuk Tim PROWEB

## 1. Apa fungsi Git dan GitHub?

- **Git** mencatat riwayat perubahan kode di komputer.
- **GitHub** menyimpan repository secara online dan membantu anggota tim bekerja bersama.

GitHub bukan tempat untuk mengunggah password atau file rahasia.

## 2. Aturan awal repository

Sebelum mulai:
1. Tentukan satu repository resmi untuk PROWEB.
2. Tentukan satu anggota sebagai penjaga integrasi awal.
3. Pastikan `.env` tidak ikut diunggah.
4. Pastikan `.gitignore` Laravel tetap mengecualikan file lokal dan rahasia.
5. Semua anggota menggunakan repository yang sama.

## 3. Alur kerja yang disarankan

Gunakan branch terpisah untuk tiap fitur. Contoh:

- `main` — versi utama yang sudah diperiksa.
- `feature/buyer-menu` — halaman menu pembeli.
- `feature/admin-dashboard` — dashboard admin.
- `feature/order-flow` — alur pesanan.
- `feature/sales-report` — laporan penjualan.

Alur anggota:

1. Ambil perubahan terbaru dari `main`.
2. Buat branch fitur.
3. Kerjakan dan uji fitur.
4. Commit perubahan.
5. Push branch ke GitHub.
6. Buat Pull Request (PR).
7. Minta anggota lain memeriksa.
8. Gabungkan ke `main` setelah disetujui.

## 4. Perintah dasar Git

```powershell
# Melihat status file
git status

# Melihat branch
git branch

# Mengambil informasi branch terbaru dari server
git fetch origin

# Berpindah ke main
git switch main

# Memperbarui main lokal
git pull origin main

# Membuat dan berpindah ke branch baru
git switch -c feature/nama-fitur

# Menambahkan perubahan
git add .

# Membuat commit
git commit -m "Menambahkan halaman menu pembeli"

# Mengirim branch ke GitHub
git push -u origin feature/nama-fitur
```

Ganti nama branch dan pesan commit sesuai pekerjaan sebenarnya.

## 5. Contoh pesan commit

- `Membuat tampilan halaman menu`
- `Menambahkan validasi formulir registrasi`
- `Membuat migration tabel orders`
- `Memperbaiki tampilan dashboard admin`

Satu commit sebaiknya berisi perubahan yang saling berkaitan.

## 6. Konflik Git

Konflik dapat terjadi ketika dua orang mengubah bagian file yang sama. Jika terjadi:

1. Jangan langsung menghapus perubahan orang lain.
2. Baca penanda konflik di file.
3. Diskusikan versi yang benar dengan pemilik fitur.
4. Selesaikan konflik.
5. Jalankan aplikasi dan uji kembali.
6. Commit hasil penyelesaian.

Hindari mengerjakan `routes/web.php` atau layout utama secara bersamaan tanpa pembagian yang jelas.

## 7. File yang tidak boleh diunggah

Jangan commit:
- `.env` yang berisi password/key lokal.
- kredensial database.
- API key dan token.
- file hasil backup database yang berisi data pribadi.
- file sementara atau hasil build yang tidak diperlukan.

Gunakan `.env.example` untuk contoh nama variabel tanpa password rahasia.

## 8. Jika belum pernah menggunakan Git

Minta koordinator repository membantu menyiapkan Git, akun GitHub, dan akses repository terlebih dahulu. Jangan melakukan force push atau menghapus branch utama tanpa persetujuan tim.

Dokumentasi Git: https://git-scm.com/doc
GitHub Docs: https://docs.github.com/
