# SisaBagi
Platform penyelamatan makanan surplus kantin dan warung di sekitar kampus.
Kelompok 9 - Pemrograman Berorientasi Objek (PHP OOP + MySQL).

## Cara menjalankan
1. Jalankan Apache dan MySQL di XAMPP.
2. Import `sisabagi_schema.sql` melalui phpMyAdmin.
3. Salin folder ini ke `C:\xampp\htdocs\sisabagi`.
4. Buka `http://localhost/sisabagi/`.

## Struktur
- `src/` : kelas OOP (Entitas, TawaranMakanan, Pemesanan, TawaranRepository, PemesananService)
- `config/Database.php` : koneksi PDO
- `index.php` daftar tawaran, `tambah.php` unggah makanan, `pesan.php` pemesanan + kode pengambilan
