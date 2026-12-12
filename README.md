# Website Perpustakaan Kelompok 3 (Laravel)

File di folder ini adalah "lapisan tambahan" untuk proyek Laravel baru. Tidak ada migration:
website memakai database `db_perpustakaan_kel3` yang sudah Anda buat di XAMPP.

## Prasyarat
Database sudah memuat hasil BAB V-VII: view (`vw_katalog_buku`, `vw_denda_anggota`), function
(`fn_hitung_denda`, `fn_eksemplar_tersedia`, `fn_denda_belum_lunas`), procedure (`sp_riwayat_anggota`,
`sp_cek_kuota_pinjam`), trigger 1-5, dan tabel `log_aktivitas`.

## Langkah pemasangan
1. Buat proyek baru (XAMPP: MySQL harus hidup):
   `composer create-project laravel/laravel perpustakaan-kel3`
2. Salin folder `app`, `routes`, dan `resources` dari zip ini ke dalam proyek (timpa jika diminta).
3. Ubah file `.env` pada bagian berikut:
   ```
   APP_TIMEZONE=Asia/Jakarta
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_perpustakaan_kel3
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
   `SESSION_DRIVER=file` penting: bawaan Laravel memakai tabel `sessions` di database, padahal kita tidak menjalankan migration.
4. JANGAN menjalankan `php artisan migrate`.
5. Jalankan `php artisan serve`, lalu buka http://127.0.0.1:8000

## Peta fitur terhadap laporan
| Halaman | Isi | BAB |
|---|---|---|
| /anggota, /buku | CRUD (tambah, lihat, ubah, hapus) | 9.1 |
| /peminjaman/create | Transaction (beginTransaction, commit, rollBack) | 9.2 |
| /peminjaman (Kembalikan) | Trigger 3 dan 4 (status eksemplar dan denda otomatis) | 9.2 |
| /denda | Function fn_hitung_denda dan fn_denda_belum_lunas, Trigger 5 saat bayar | 9.2 |
| /anggota/{id}/riwayat | Procedure sp_cek_kuota_pinjam dan sp_riwayat_anggota | 9.2 |
| /log | Isi log_aktivitas (trigger log) | 9.2 |
