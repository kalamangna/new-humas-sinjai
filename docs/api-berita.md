# API Berita Publik (v1)

Gunakan endpoint REST JSON baca-saja ini untuk integrasi portal Pemerintah Kabupaten Sinjai dan situs OPD. Endpoint ini menyajikan berita berstatus `published` dengan `published_at` pada atau sebelum waktu permintaan.

Base URL:

```text
https://humas.sinjaikab.go.id/v1/api/v1
```

## Endpoint

### Daftar Berita

```http
GET /api/v1/posts
```

Parameter query (opsional):

| Parameter | Default | Keterangan |
|-----------|---------|------------|
| `page` | `1` | Nomor halaman, minimal `1`. |
| `per_page` | `12` | Jumlah data per halaman, antara `1` hingga `50`. |
| `q` | - | Kata kunci pencarian pada judul atau isi berita (maksimal 100 karakter). |
| `category` | - | Slug kategori. |
| `tag` | - | Slug tag. |
| `from` | - | Tanggal awal terbit (`YYYY-MM-DD`). |
| `to` | - | Tanggal akhir terbit (`YYYY-MM-DD`). |
| `sort` | `latest` | `latest` (terbaru) atau `oldest` (terlama). |

Contoh respons `200 OK`:

```json
{
  "status": "success",
  "data": [
    {
      "id": 128,
      "title": "Pemkab Sinjai Gelar Musrenbang RKPD",
      "slug": "pemkab-sinjai-gelar-musrenbang-rkpd",
      "url": "https://humas.sinjaikab.go.id/v1/post/pemkab-sinjai-gelar-musrenbang-rkpd",
      "excerpt": "Pemerintah Kabupaten Sinjai menggelar Musrenbang RKPD di ruang pola kantor bupati.",
      "thumbnail": "https://humas.sinjaikab.go.id/v1/uploads/thumbnails/2026/12/contoh.jpg",
      "thumbnail_caption": "Suasana pembukaan Musrenbang RKPD.",
      "published_at": "2026-12-28T08:30:00+08:00",
      "updated_at": "2026-12-28T09:00:00+08:00",
      "categories": [
        { "id": 2, "name": "Pemerintahan", "slug": "pemerintahan" }
      ],
      "tags": [
        { "id": 15, "name": "Musrenbang", "slug": "musrenbang" }
      ]
    }
  ],
  "meta": {
    "page": 1,
    "per_page": 12,
    "total": 120,
    "total_pages": 10,
    "sort": "latest"
  }
}
```

### Detail Berita

```http
GET /api/v1/posts/{slugOrId}
```

Kirim `slug` atau `id` numerik berita. Respons memuat field yang sama dengan daftar berita, ditambah `content` berisi HTML bersih tanpa skrip atau atribut berbahaya. Server mengirim HTTP `404` bila berita tidak ada atau belum terbit.

### Daftar Kategori

```http
GET /api/v1/categories
```

Endpoint ini mengembalikan kategori dengan minimal 1 berita terbit beserta `parent_id` dan `post_count`.

### Daftar Tag

```http
GET /api/v1/tags
```

Endpoint ini mengembalikan tag dengan minimal 1 berita terbit beserta `post_count`.

## Batas Akses, Cache, dan CORS

- **Autentikasi**: endpoint terbuka tanpa API key.
- **Rate limit**: `60` permintaan per menit per IP. Jika melewati batas, server mengirim HTTP `429` dengan header `Retry-After`.
- **Cache**: server menyimpan respons sukses selama 5 menit (`Cache-Control: public, max-age=300, stale-while-revalidate=60`).
- **CORS**: browser hanya mengakses endpoint ini dari `sinjaikab.go.id` dan subdomain `*.sinjaikab.go.id`. Klien server-to-server mengakses langsung tanpa batasan CORS.
- **Override CORS lewat `.env`**: atur `API_CORS_ALLOWED_ORIGINS` (daftar origin, pisahkan dengan koma) atau `API_CORS_ALLOWED_ORIGIN_PATTERNS` (pola regex, pisahkan dengan koma).

## Contoh Galat

```json
{
  "status": "error",
  "message": "Parameter from harus berformat YYYY-MM-DD."
}
```

Kode status galat: `400` untuk parameter salah, `404` jika berita tidak ada, dan `429` saat melewati batas permintaan.

## Contoh Integrasi

```bash
curl "https://humas.sinjaikab.go.id/v1/api/v1/posts?per_page=5&sort=latest"
```

```javascript
const res = await fetch('https://humas.sinjaikab.go.id/v1/api/v1/posts?per_page=5');
if (!res.ok) {
  throw new Error(`HTTP ${res.status}`);
}
const { data } = await res.json();
```
