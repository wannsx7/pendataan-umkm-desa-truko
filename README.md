# Pendataan UMKM (Laravel + Filament)

Aplikasi web pendataan UMKM dengan panel admin Filament dan formulir publik lewat scan QR / barcode.

## Fitur

- Data UMKM: nama usaha, pemilik, kontak, lokasi, jenis usaha, sosial media, QRIS, foto, catatan
- Status pendataan: **Bersedia di data**, **Masih ragu**, atau **Belum diisi** (bisa diubah kapan saja)
- Beranda menampilkan QR utama → scan HP untuk buka formulir
- Setiap UMKM punya QR sendiri untuk buka / ubah datanya
- Panel admin Filament di `/admin` (kelola data, filter status, lihat QR)

## Login admin

- URL: `/admin`
- Email: `admin@umkm.test`
- Password: `password`

## Cara menjalankan

```bash
composer install
copy .env.example .env   # jika belum ada
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```

Buka:

- Publik: http://127.0.0.1:8000
- Admin: http://127.0.0.1:8000/admin

### Agar QR bisa di-scan dari HP

Set `APP_URL` di `.env` ke IP lokal komputer (bukan `localhost`), contoh:

```env
APP_URL=http://192.168.1.10:8000
```

Lalu jalankan:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

HP dan komputer harus satu jaringan Wi‑Fi.

## Alur singkat

1. Cetak / tampilkan QR di beranda
2. Scan QR → buka **daftar UMKM** yang sudah di data
3. Ketuk UMKM → lihat detail (lokasi, sosmed, QRIS, status)
4. Tombol **Ubah data** untuk mengubah status / data
5. Admin pantau semua di Filament (`/admin`)

QR utama mengarah ke `/daftar`. QR per UMKM mengarah ke halaman detail masing-masing.

## Stack

- Laravel 13
- Filament 5
- SQLite (default) / bisa diganti MySQL di `.env`
- chillerlan/php-qrcode (QR SVG)
