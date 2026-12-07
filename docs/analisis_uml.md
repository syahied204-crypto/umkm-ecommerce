# Analisis, UML, UI/UX & Logika Rekomendasi – Pasar UMKM

## Kebutuhan fungsional
| Kode | Kebutuhan |
|---|---|
| F1 | Katalog produk dengan pencarian (nama/deskripsi), filter kategori, dan urutan harga |
| F2 | Keranjang belanja (tambah, ubah jumlah, hapus) tersimpan di sesi |
| F3 | Checkout dengan simulasi pembayaran (Transfer Bank, E-Wallet, COD) dalam satu transaksi database |
| F4 | Rekomendasi produk berbasis histori pembelian |
| F5 | Admin: kelola produk (tambah/ubah/hapus), stok, dan status pesanan |
| F6 | Tampilan responsif (CSS grid/flex, media query) |

Non-fungsional: prepared statement, `htmlspecialchars`, token CSRF, sandi bcrypt, stok dikunci (`FOR UPDATE`) saat checkout.

## Use Case
```mermaid
flowchart LR
 P([Pelanggan]) --> U1(Cari & filter produk) & U2(Lihat rekomendasi) & U3(Kelola keranjang) & U4(Checkout & bayar simulasi) & U5(Lihat pesanan)
 A([Admin]) --> U1 & B1(Kelola produk & stok) & B2(Ubah status pesanan)
```

## Activity (checkout)
```mermaid
flowchart TD
 S((Mulai)) --> L[Login] --> K[Isi keranjang] --> M[Pilih metode bayar] --> C{Stok cukup?}
 C -->|Tidak| X[Tampilkan pesan, batal] --> E((Selesai))
 C -->|Ya| T[Buat pesanan + kurangi stok] --> Y{Metode}
 Y -->|Transfer/E-Wallet| D[Status Dibayar] --> E
 Y -->|COD| N[Status Baru] --> E
```

## Class / ERD
```mermaid
classDiagram
 class User{id name email password role}
 class Product{id name category price stock emoji description}
 class Order{id total status method created_at}
 class OrderItem{id qty price}
 User "1" --> "*" Order : membuat
 Order "1" --> "*" OrderItem : berisi
 Product "1" --> "*" OrderItem : dipesan
```

## Desain UI/UX
- Palet hijau (identik dengan produk lokal/alami), latar abu terang, kartu putih dengan bayangan lembut.
- Navigasi satu baris: Katalog, Keranjang (dengan jumlah), Pesanan, Kelola (Admin), Masuk/Keluar.
- Katalog berbentuk grid kartu (emoji sebagai gambar produk, nama, kategori, harga); jumlah kolom menyesuaikan lebar layar.
- Pola alur singkat: Katalog → Detail → Keranjang → Checkout → Pesanan; pesan sukses/galat berwarna jelas.
- Mobile: grid 2 kolom, detail dan form login menjadi satu kolom, tabel dapat digeser horizontal.

## Logika rekomendasi (item-based collaborative filtering sederhana, PHP + SQL)
1. **Halaman produk – "Pelanggan yang membeli ini juga membeli":** hitung pasangan produk yang muncul pada pesanan yang sama (*co-purchase*): `COUNT(*)` atas self-join `order_items` pada `order_id` yang sama. Produk dengan hitungan terbesar (stok > 0, pesanan tidak dibatalkan) ditampilkan.
2. **Beranda (pelanggan login) – "Rekomendasi untuk Anda":** ambil semua produk yang pernah dibeli user; cari produk lain yang dibeli bersamaan oleh pelanggan mana pun dalam pesanan yang memuat produk tersebut; buang yang sudah pernah dibeli user; urutkan berdasarkan frekuensi.
3. **Cold start / fallback:** bila hasil kurang dari 4 (user baru atau data sedikit), sisa slot diisi **produk terlaris** (`SUM(qty)`). Pengunjung belum login selalu melihat produk terlaris.
4. Data awal (`install.php`) menyertakan histori contoh: Budi membeli Keripik Tempe, Siti membeli Keripik+Kopi, sehingga Budi langsung direkomendasikan Kopi dan Sambal.

Kelebihan: sederhana, transparan, dan mudah diaudit. Keterbatasan: belum memakai rating atau kemiripan konten, dan kualitas meningkat seiring jumlah transaksi.
