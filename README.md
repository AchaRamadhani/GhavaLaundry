# Ghava Laundry

Aplikasi manajemen transaksi laundry berbasis PHP native dan MySQL/MariaDB.

## Fitur

- Login admin
- Dashboard ringkas transaksi
- CRUD data pelanggan
- CRUD paket laundry
- Input transaksi dengan detail paket dan berat
- Update status cucian
- Tracking cucian berdasarkan nomor nota

## Database

Database mengikuti file `ghava_laundry_acha.sql`:

- `admin`
- `pelanggan`
- `paket_laundry`
- `transaksi`
- `detail_transaksi`

## Cara Menjalankan di XAMPP

1. Jalankan Apache dan MySQL dari XAMPP.
2. Buka `http://localhost/Project%20Ghava%20Laundry/public/?page=install`.
3. Setelah instalasi database berhasil, buka `http://localhost/Project%20Ghava%20Laundry/public/`.
4. Login dengan:
   - Username: `admin`
   - Password: `admin123`

## Konfigurasi

Ubah konfigurasi database di `config/database.php` bila user/password MySQL berbeda.
