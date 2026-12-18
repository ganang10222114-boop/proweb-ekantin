# Panduan kerja kelompok

## Aturan umum
1. Satu fitur dikerjakan pada satu branch.
2. Jangan mengedit branch `main` secara langsung.
3. Setiap perubahan database harus berupa migration.
4. Setiap fitur penting memiliki validasi dan test.
5. Pull Request harus menjelaskan perubahan dan cara mengujinya.

## Alur Pull Request
1. `git checkout main`
2. `git pull origin main`
3. `git checkout -b feat/nama-fitur`
4. Kerjakan dan uji fitur.
5. `git add .`
6. `git commit -m "feat: deskripsi fitur"`
7. `git push -u origin feat/nama-fitur`
8. Buat Pull Request dan minta review.

## Pembagian awal (sesuaikan dengan nama dan kemampuan anggota)
- Anggota 1 / koordinator: integrasi, review, autentikasi dan dokumentasi.
- Anggota 2: antarmuka pembeli, katalog dan pencarian menu.
- Anggota 3: database, model, migration dan API/backend inti.
- Anggota 4: dashboard admin dan CRUD menu/stok.
- Anggota 5: keranjang, checkout, status pesanan, laporan dan pengujian.

Pembagian ini rancangan awal. Tetapkan satu penanggung jawab utama untuk setiap fitur agar tidak terjadi konflik file.
