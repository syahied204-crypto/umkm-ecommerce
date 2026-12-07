# Pasar UMKM (E-Commerce + Rekomendasi Produk)
PHP native + MySQL + HTML + CSS responsif + JavaScript (`app.js`: filter otomatis, total keranjang langsung).

## Instalasi
1. Jalankan Apache & MySQL (XAMPP), salin folder ke `htdocs`.
2. Sesuaikan host/user/password di `config.php` (di hosting: pakai kredensial & nama database dari panel; buat database kosong lebih dulu, lalu ubah `dbname` dan hapus baris `CREATE DATABASE`/`USE` di `install.php`).
3. Buka `/install.php` sekali (membuat database `umkm`, tabel, produk, dan histori contoh), lalu **hapus** `install.php`.
4. Login Admin: `admin@umkm.test` / `password123`. Pelanggan contoh: `budi@umkm.test` (sandi sama). Atau daftar akun baru.

## Struktur
`config.php` koneksi, helper, fungsi rekomendasi · `index.php` katalog, cari, filter, rekomendasi · `product.php` detail + "juga dibeli" · `cart.php` keranjang, checkout, simulasi bayar · `orders.php` pesanan (Admin ubah status) · `admin.php` produk & stok · `app.js` interaksi JS · `login.php`/`logout.php` · `docs/analisis_uml.md` analisis, UML, UI/UX, logika rekomendasi.
