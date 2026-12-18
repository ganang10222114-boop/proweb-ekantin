# Alur Kerja Pengembangan PROWEB

## 1. Gambaran proyek

PROWEB merupakan proyek sistem informasi E-Kantin berbasis web. Berdasarkan rancangan kelompok, sistem ditujukan untuk membantu proses pemesanan makanan/minuman dan pengelolaan kantin.

Permasalahan yang menjadi latar belakang rancangan:
- Antrean saat waktu istirahat.
- Pemesanan dan pencatatan yang masih manual.
- Rekap penjualan yang berpotensi memerlukan waktu dan menimbulkan kesalahan.

Tujuan rancangan:
- Mempermudah pembeli melihat menu dan melakukan pemesanan.
- Membantu pengelola mengatur menu dan stok.
- Membantu pencatatan pesanan dan penyusunan laporan penjualan.

## 2. Alur pengguna pembeli

Alur konseptual pembeli:

1. Pembeli membuka website.
2. Pembeli melihat halaman beranda dan daftar menu.
3. Pembeli memilih menu.
4. Pembeli memasukkan pilihan ke keranjang.
5. Pembeli memeriksa keranjang.
6. Pembeli melakukan checkout.
7. Sistem menyimpan pesanan.
8. Pembeli melihat informasi/status pesanan.

Detail pembayaran, metode pengambilan, dan aturan perubahan status perlu ditetapkan oleh kelompok sebelum implementasi.

## 3. Alur pengguna admin

Alur konseptual admin:

1. Admin membuka halaman login.
2. Admin masuk ke dashboard.
3. Admin mengelola data menu.
4. Admin memperbarui harga atau stok.
5. Admin memeriksa pesanan masuk.
6. Admin memperbarui status pesanan sesuai proses yang disepakati.
7. Admin melihat laporan penjualan.

## 4. Alur teknis Laravel

Contoh alur ketika pembeli mengakses menu:

`Browser → Nginx → Laravel Route → Controller → Model → MySQL → Controller → Blade View → Browser`

Penjelasan:
- Browser mengirim permintaan.
- Nginx menerima permintaan web.
- Route menentukan Controller.
- Controller menjalankan proses.
- Model berinteraksi dengan database jika diperlukan.
- Blade menampilkan hasil kepada pengguna.

## 5. Alur lingkungan Docker

Docker Compose menjalankan layanan proyek yang didefinisikan pada `docker-compose.yml`:

- `nginx`: pintu masuk HTTP.
- `app`: lingkungan PHP/Laravel.
- `db`: database MySQL.
- `redis`: layanan Redis jika dipakai.

Anggota menjalankan proyek melalui Docker Desktop dan terminal pada folder utama repository.

## 6. Alur kerja harian kelompok

1. Diskusikan target pekerjaan hari itu.
2. Setiap anggota memperbarui branch dari `main`.
3. Anggota mengerjakan fitur masing-masing.
4. Anggota menguji fitur secara lokal.
5. Anggota mengirim branch ke GitHub.
6. Anggota membuat Pull Request.
7. Koordinator dan anggota terkait melakukan review.
8. Perubahan digabungkan setelah lolos pemeriksaan.
9. Tim menjalankan aplikasi bersama dan melakukan pengujian integrasi.
10. Catat hasil, bug, dan pekerjaan berikutnya.

## 7. Checklist pengujian aplikasi

### Pembeli
- [ ] Beranda dapat dibuka.
- [ ] Daftar menu tampil.
- [ ] Detail menu dapat dilihat.
- [ ] Menu dapat dimasukkan ke keranjang.
- [ ] Isi dan jumlah keranjang dapat diperiksa.
- [ ] Checkout menampilkan validasi yang sesuai.
- [ ] Pesanan tersimpan dan dapat dilihat statusnya.

### Admin
- [ ] Halaman login dapat dibuka.
- [ ] Admin dapat mengakses dashboard setelah login.
- [ ] Menu dapat ditambahkan.
- [ ] Menu dapat diubah.
- [ ] Menu dapat dinonaktifkan/dihapus sesuai aturan sistem.
- [ ] Stok dan harga tampil sesuai data.
- [ ] Pesanan dapat diperiksa dan statusnya diperbarui.
- [ ] Laporan menampilkan data yang sesuai.

### Teknis
- [ ] Container Docker berjalan.
- [ ] Koneksi database berhasil.
- [ ] Tidak ada error utama pada log.
- [ ] Tampilan dapat digunakan di desktop dan mobile.
- [ ] File rahasia tidak masuk repository.

## 8. Catatan keputusan kelompok

Isi bagian ini ketika kelompok sudah menyepakati detail yang belum ditentukan:

- Metode pembayaran: ................................
- Proses pengambilan pesanan: ................................
- Status pesanan yang digunakan: ................................
- Peran pengguna dan hak akses: ................................
- Aturan pengurangan/pembaruan stok: ................................
- Format dan periode laporan: ................................

Jangan menganggap detail di atas sudah diterapkan sebelum benar-benar diputuskan dan dibuat di aplikasi.
