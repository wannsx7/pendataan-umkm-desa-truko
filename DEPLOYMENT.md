# Cara Deploy ke Render.com (Gratis)

Render.com menyediakan hosting gratis dengan:
- PostgreSQL database gratis
- SSL otomatis (HTTPS)
- Auto-deploy dari GitHub
- Region Singapore (dekat Indonesia)

## Langkah 1: Push ke GitHub

1. Buat repository baru di GitHub
2. Push kode Anda ke GitHub:

```bash
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/USERNAME/pendataan-umkm.git
git push -u origin main
```

## Langkah 2: Deploy ke Render.com

1. Buka [render.com](https://render.com) dan sign up (gratis)
2. Klik **"New +"** → **"Web Service"**
3. Klik **"Connect GitHub"** dan izinkan akses
4. Pilih repository `pendataan-umkm` Anda
5. Render akan otomatis mendeteksi `render.yaml`
6. Klik **"Advanced"** dan pastikan:
   - Runtime: Docker
   - Plan: Free
   - Region: Singapore
7. Klik **"Create Web Service"**

Render akan otomatis:
- Membuat database PostgreSQL gratis
- Menginstall dependencies
- Menjalankan migrations
- Deploy aplikasi Anda

## Langkah 3: Tunggu Deployment

Deployment pertama akan memakan waktu 5-10 menit. Anda bisa melihat progress di dashboard Render.

## Langkah 4: Akses Aplikasi

Setelah deployment selesai:
- URL aplikasi akan seperti: `https://pendataan-umkm.onrender.com`
- Admin panel: `https://pendataan-umkm.onrender.com/admin`
- Login: `admin@umkm.test` / `password`

## Fitur yang Otomatis Dikonfigurasi

✅ Database PostgreSQL gratis  
✅ SSL/HTTPS otomatis  
✅ Auto-deploy dari GitHub  
✅ Health check  
✅ Environment variables otomatis  
✅ Storage link  
✅ Database migrations  
✅ Admin user otomatis dibuat  

## Update Kedepannya

Setiap kali Anda push ke GitHub, Render akan otomatis redeploy:

```bash
git add .
git commit -m "Update fitur"
git push
```

## Troubleshooting

**Deployment gagal?**
- Cek log di dashboard Render
- Pastikan semua file sudah di-commit ke GitHub
- Pastikan `render.yaml` dan `Dockerfile` ada di root repository

**Database error?**
- Render akan otomatis membuat dan connect database
- Tidak perlu konfigurasi manual

**Storage link error?**
- Script `docker/start.sh` akan otomatis menjalankan `php artisan storage:link`

## Biaya

- **Web Service**: Gratis (dengan sleep mode setelah 15 menit tidak aktif)
- **PostgreSQL**: Gratis (90 hari, kemudian perlu re-deploy)
- **Total**: Rp 0

## Alternatif Hosting Gratis Lainnya

1. **Railway.app** - $5 credit gratis per bulan
2. **Vercel** - Gratis untuk static sites (tidak support PHP)
3. **Netlify** - Gratis untuk static sites (tidak support PHP)
4. **Fly.io** - Gratis allowance untuk small apps

Render.com adalah pilihan terbaik untuk Laravel karena mendukung PHP dan Docker secara native.
