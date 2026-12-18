PROWEB - STARTER TAMPILAN E-KANTIN

Paket ini adalah starter UI Laravel Blade. Berisi:
- Route pembeli dan admin
- Controller dengan data contoh
- Layout bersama dan sidebar
- Halaman beranda, menu, keranjang, pesanan, dashboard admin,
  kelola menu, pesanan masuk, laporan, dashboard umum, dan profil
- CSS responsif dan JavaScript pencarian menu

CARA MEMASANG
1. Ekstrak isi ZIP ke root project Laravel PROWEB:
   C:\Users\USER\Projects\proweb
   Pilih merge/replace jika diminta.
2. Backup routes/web.php lama sebelum mengganti.
3. Jalankan:
   docker compose exec app php artisan optimize:clear
   docker compose exec app php artisan route:list
4. Buka:
   http://localhost:8082

ROUTE PENTING
/                  Beranda pembeli
/buyer/menu        Daftar menu
/buyer/cart        Keranjang
/buyer/orders      Pesanan pembeli
/admin             Dashboard admin
/admin/menus       Kelola menu
/admin/orders      Pesanan masuk
/admin/reports     Laporan penjualan
/dashboard         Dashboard umum
/profile           Profil

CATATAN
- Data menu, pesanan, dan profil masih data contoh (hardcoded).
- Tombol tambah menu, edit, checkout, dan perubahan status belum melakukan
  penyimpanan database. Paket ini fokus pada struktur folder, route, controller,
  dan tampilan yang saling terhubung.
- Belum ada login/role middleware. Jangan dipakai untuk produksi sebelum
  autentikasi, otorisasi, validasi, dan CRUD database ditambahkan.
- Package ini tidak mengubah Dockerfile, docker-compose.yml, atau .env.
