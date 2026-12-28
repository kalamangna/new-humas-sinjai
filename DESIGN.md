# Sistem Desain Portal Humas Sinjai

Acuan token visual, tipografi, radius, dan aturan aksesibilitas untuk halaman publik Portal Humas Kabupaten Sinjai.

## Palet Warna

| Peran | Token / Kelas Tailwind | Nilai Hex | Penggunaan |
|-------|------------------------|-----------|------------|
| Utama | `blue-900` / `brand-900` | `#1e3a8a` | Navbar, footer border, aksen heading, tombol utama |
| Interaktif | `blue-800` / `brand-800` | `#1e40af` | Tombol sekunder, badge aktif, link hover |
| Permukaan gelap | `blue-950` / `brand-950` | `#172554` | Menu mobile, input pencarian navbar |
| Aksen fokus | `sky-400` | `#38bdf8` | Ring `focus-visible` pada permukaan gelap |
| Latar halaman | `slate-50` | `#f8fafc` | Latar `<body>` dan blok sekunder |
| Permukaan kartu | `white` | `#ffffff` | Kartu berita, tabel, panel informasi |
| Border | `slate-200` | `#e2e8f0` | Garis pemisah kartu, input, tabel |
| Teks utama | `slate-900` | `#0f172a` | Judul dan teks utama |
| Teks sekunder | `slate-600` | `#475569` | Label, meta, empty state pada latar terang (kontras >7:1) |
| Status populer/peringatan | `orange-700` / `orange-50` | `#c2410c` | Indikator jumlah pembaca |
| Status sukses | `emerald-600` | `#059669` | Konfirmasi salin tautan/kode, tombol WhatsApp |
| Status galat/wajib | `red-600` / `red-700` | `#dc2626` / `#b91c1c` | Status galat pemutar radio, badge `Wajib` |

## Radius Sudut

- **Kartu utama / kontainer halaman**: `rounded-3xl`
- **Gambar dalam kartu / panel ringkas / kartu pejabat mobile**: `rounded-2xl`
- **Tombol, input, badge, item navigasi**: `rounded-xl` atau `rounded-lg`
- **Chip indikator status / tag**: `rounded-full` atau `rounded-lg`

## Tipografi

- Skala minimum teks informasi: `11px` (`text-[11px]` / `text-micro`). Hindari `text-[8px]` dan `text-[9px]` untuk teks informasi.
- Teks panjang artikel memakai `@tailwindcss/typography` (`prose max-w-prose`) di dalam pembungkus `overflow-x-auto`.
- Angka metrik dan paginasi memakai pemisah ribuan titik (`number_format(..., 0, ',', '.')`).

## Interaksi, Fokus, dan Responsivitas

- **Target sentuh**: tombol aksi, tautan navigasi mobile/footer, dan chip interaktif memakai minimal `min-h-10` (atau `min-h-11` untuk aksi utama). Indikator carousel minimal `36×36px` (`min-w-9 min-h-9`).
- **Indikator fokus**: gunakan `focus-visible:outline-none focus-visible:ring-2` (jangan memakai `focus:outline-none` tanpa pengganti).
- **Navigasi**: skip link `#main-content` pada layout publik, `aria-expanded` dan `aria-controls` sinkron pada dropdown/drawer, dukungan `Escape`, dan `aria-current="page"` pada breadcrumb/paginasi aktif.
- **Gerakan**: bungkus animasi dekoratif dengan `motion-safe:` atau `@media (prefers-reduced-motion: no-preference)`. Carousel berhenti saat hover atau fokus, mematikan autoplay ketika `prefers-reduced-motion` aktif, dan menyediakan tombol jeda.
- **Safe area**: `<meta name="viewport">` menyertakan `viewport-fit=cover` dan footer memakai `env(safe-area-inset-bottom)`.
- **Tabel pada mobile**: tampilkan sebagai daftar kartu di bawah breakpoint `md` untuk mencegah geser horizontal (contoh: `profiles/index.php`).

## Aksesibilitas Ikon dan Media

- Beri `aria-hidden="true"` pada ikon Font Awesome dekoratif.
- Beri `alt="" aria-hidden="true"` pada gambar dekoratif; tulis `alt` deskriptif untuk gambar informatif.
- Optimalkan gambar dengan `getOptimizedImageUrl()`, sertakan `width`, `height`, dan `decoding="async"`; pakai `fetchpriority="high"` tanpa `loading="lazy"` untuk gambar LCP.
