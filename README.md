# Portal Humas Sinjai

Portal berita dan informasi publik Pemerintah Kabupaten Sinjai berbasis CodeIgniter 4, Tailwind CSS, dan Vite.

## Fitur Utama

- Manajemen berita dengan editor teks kaya, galeri foto, dan hierarki kategori dua tingkat
- Saran tag otomatis berbasis Google Gemini API serta optimasi gambar ke format WebP
- Visualisasi statistik kunjungan Google Analytics 4 pada dasbor admin
- Pembuatan laporan PDF dengan Dompdf dan berbagi konten ke media sosial
- API berita publik baca-saja (`/api/v1`, dokumentasi pada `docs/api-berita.md`)

## Prasyarat Sistem

- PHP 8.1 atau lebih baru dengan ekstensi `intl`, `mbstring`, `gd`, dan `mysqli`
- Composer 2
- Node.js 20 atau lebih baru dan npm
- MySQL 8.0 atau MariaDB 10.6

## Langkah Instalasi

```bash
composer install
npm install
cp env .env
php spark key:generate
php spark migrate
npm run build
```

## Perintah Operasional Utama

```bash
# Jalankan server pengembangan lokal
php spark serve

# Jalankan server aset Vite mode pengembangan
npm run dev

# Kompilasi aset produksi
npm run build

# Jalankan pengujian otomatis
composer test
```
