# Workflow pengembangan

## Status pekerjaan
Gunakan GitHub Projects atau Issues untuk status: Backlog → Ready → In Progress → Review → Done.

## Definition of Done
- Fitur sesuai kebutuhan.
- Validasi dan otorisasi diterapkan.
- Tidak ada secret di commit.
- Migration berjalan.
- Test relevan lulus.
- Pull Request direview dan dokumentasi diperbarui.

## Konvensi
- Branch: `feat/...`, `fix/...`, `docs/...`
- Commit: `feat:`, `fix:`, `docs:`, `test:`, `refactor:`
- Nama tabel: plural snake_case (contoh `menu_items`, `orders`).
- Gunakan migration, jangan mengubah database anggota secara manual.
