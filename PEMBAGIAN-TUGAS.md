# Pembagian Tugas Kelompok PROWEB

## 1. Tujuan pembagian

Pembagian ini merupakan usulan pembagian awal untuk kelompok beranggotakan lima orang. Nama anggota dapat diisi dan pembagian dapat disesuaikan berdasarkan kesepakatan kelompok.

Setiap anggota bertanggung jawab pada fitur, pengujian, dan penjelasan bagian yang dikerjakan. Semua anggota tetap perlu memahami alur besar aplikasi.

## 2. Pembagian lima anggota

| Anggota | Fokus | Pekerjaan utama |
|---|---|---|
| Anggota 1 | Koordinator dan integrasi | Menjaga struktur proyek, route bersama, integrasi branch, konfigurasi Laravel/Docker, dan memastikan fitur dapat dijalankan bersama. |
| Anggota 2 | Fitur pembeli | Halaman beranda pembeli, daftar menu, detail menu, keranjang, dan tampilan checkout. |
| Anggota 3 | Fitur admin | Dashboard admin, pengelolaan menu, kategori, harga, dan stok. |
| Anggota 4 | Database dan pesanan | Perancangan tabel, migration, relasi data, proses checkout, penyimpanan pesanan, dan status pesanan. |
| Anggota 5 | Laporan dan pengujian | Laporan penjualan, riwayat pesanan bila disepakati, pengujian fitur, dokumentasi, dan pencatatan bug. |

## 3. Batas tanggung jawab

Pembagian di atas adalah pembagian fokus, bukan berarti satu anggota boleh mengubah semua file pada bagiannya tanpa koordinasi.

- Anggota 1 mengoordinasikan perubahan route dan integrasi.
- Anggota 2 dan 3 berkoordinasi jika menggunakan layout atau komponen tampilan yang sama.
- Anggota 4 mengumumkan perubahan struktur database sebelum migration digabungkan.
- Anggota 5 menguji hasil integrasi dan melaporkan bug kepada pemilik fitur.
- Semua anggota melakukan review dan membantu pengujian akhir.

## 4. Format identitas anggota

Lengkapi tabel berikut saat kelompok sudah menyepakati nama dan tugas:

| No. | Nama anggota | Tugas utama | Branch |
|---|---|---|---|
| 1 | ................................ | Koordinator dan integrasi | `main` / `integration` |
| 2 | ................................ | Fitur pembeli | `feature/buyer` |
| 3 | ................................ | Fitur admin | `feature/admin` |
| 4 | ................................ | Database dan pesanan | `feature/orders` |
| 5 | ................................ | Laporan dan pengujian | `feature/reports` |

## 5. Hasil kerja yang perlu diserahkan

Setiap anggota menyerahkan:
1. Daftar halaman atau fungsi yang dibuat.
2. Daftar file yang ditambah atau diubah.
3. Screenshot hasil fitur.
4. Cara menguji fitur.
5. Kendala yang ditemukan dan status penyelesaiannya.
6. Penjelasan singkat agar anggota lain dapat memahami kode.

## 6. Standar selesai

Sebuah fitur dianggap siap diintegrasikan jika:
- Tidak menimbulkan error pada halaman terkait.
- Tampilan sesuai rancangan dan responsif.
- Validasi dasar berjalan jika ada formulir.
- Tidak merusak fitur anggota lain.
- Perubahan sudah di-commit dan dibuatkan Pull Request.
- Pemilik fitur dapat menjelaskan alur kerjanya.
