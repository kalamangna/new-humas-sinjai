# Changelog

Berkas ini mencatat perubahan proyek mengikuti format [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

---

## [Unreleased]

## [2026-12-28]
### Ditambahkan
- **Dokumentasi Sistem Desain (`DESIGN.md`, `tailwind.config.js`)**: Menambahkan acuan token visual, tipografi minimum `11px`, radius, aksesibilitas, dan responsivitas pada `DESIGN.md`, serta token `brand.800`/`brand.900`/`brand.950` dan `fontSize.micro` di `tailwind.config.js`.
- **API Berita Publik v1 (`Api\V1\NewsController`, `ApiThrottleFilter`, `Cors`, `Filters`, `Routes`, `PostModel`, `CategoryModel`, `TagModel`)**: Menambahkan endpoint baca-saja `/api/v1/posts`, `/api/v1/posts/{slugOrId}`, `/api/v1/categories`, dan `/api/v1/tags` beserta preflight `OPTIONS`. Endpoint menyaring berita `status = 'published'` dengan `published_at <= now`, mengambil kategori dan tag secara batch tanpa N+1, tidak memanggil Google Analytics, dan tidak mengirim `views` maupun `author_name`. Dilengkapi rate limit `60` permintaan/menit per IP (`Retry-After` pada HTTP `429`), cache server 5 menit, pembatasan CORS untuk `sinjaikab.go.id` dan `*.sinjaikab.go.id` (override opsional lewat `.env`), sanitasi HTML berbasis allowlist `DOMDocument` + `DOMXPath`, dokumentasi `docs/api-berita.md`, dan pengujian unit `tests/unit/NewsApiV1Test.php`.

### Diubah
- **Aksesibilitas, Responsivitas, dan Optimasi Halaman Publik (`frontend.php`, `head.php`, `navbar.php`, `footer.php`, `scripts.php`, `carousel.js`, `components/*`, `frontend/*`, `error_404_frontend.php`, `pagination.php`, `navbar_admin.php`)**: Menambahkan skip link `#main-content`, akses keyboard dropdown desktop (`group-focus-within`, klik toggle, `Escape`), sinkronisasi `aria-expanded` dan `aria-controls`, indikator `focus-visible:ring-2`, `aria-current="page"`, `aria-live="polite"` pada status radio, `aria-hidden="true"` pada ikon dekoratif, dan dukungan `prefers-reduced-motion` (termasuk tombol jeda carousel `#carousel-pause`). Menambahkan `viewport-fit=cover` dan `env(safe-area-inset-bottom)`, memperbesar area sentuh indikator carousel (36–40px), tautan footer, chip kategori/tag, tombol navigasi peta, dan slider volume radio (`touch-pan-x`), membatasi lebar dropdown kategori `xl`, mengubah tabel pejabat mobile menjadi kartu (`profiles/index.php`), menaikkan kontras `text-slate-400` di latar terang ke `text-slate-600`, menaikkan teks mikro `8px–9px` ke minimal `11px`, menyeragamkan radius kartu beranda ke `rounded-3xl`, mengganti `glob()` di `posts/detail.php` dengan `is_file()` + `getOptimizedImageUrl()`/`srcset`, memindahkan stylesheet pratinjau `widget_guide.php` ke section `styles` di `<head>`, dan merapikan microcopy (pesan 404, status radio, empty state, fallback gagal salin, sapaan `Anda`, `rawurlencode()` pada share URL).
- **Standarisasi Dokumentasi (`README.md`)**: Menyelaraskan `README.md` menjadi empat bagian baku (`Fitur Utama`, `Prasyarat Sistem`, `Langkah Instalasi`, `Perintah Operasional Utama`) dan menambahkan butir API berita publik `/api/v1`.
- **Penyederhanaan Prosa dan Komentar (`docs/api-berita.md`, `README.md`, `CHANGELOG.md`, `DESIGN.md`, file PHP API v1)**: Menghapus kalimat pasif, adverbia, dan komentar yang mengulang kode tanpa mengubah fakta teknis.

### Diperbaiki
- **Escaping URL Metadata SEO, `noindex` 404, dan Deskripsi UTF-8 (`seo_helper.php`, `Frontend\Home`)**: Mengganti `esc(..., 'attr')` dengan `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` pada `generate_seo_tags()` agar `canonical`, `og:url`, `og:image`, dan `twitter:image` tetap berformat `https://...` utuh (bukan `https&#x3A;&#x2F;&#x2F;...`) untuk crawler media sosial dan mesin pencari, menambahkan `noindex, nofollow` pada `Home::error404()`, memakai `html_entity_decode()` serta `mb_strlen()`/`mb_substr()` di batas kata pada `limit_char()`, dan memberi fallback `keywords` default saat berita tidak memiliki tag.
- **Keamanan & Metadata SEO Halaman Publik (`seo_helper.php`, `head.php`, `scripts.php`, `navbar_admin.php`)**: Menghapus nomor telepon placeholder `+62-XXX-XXXX-XXXX` dan membaca `sameAs` dari `get_setting()`, menambahkan `JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT` pada seluruh `json_encode` JSON-LD, meng-escape atribut `$canonical`, `$image`, dan `$ogType` dengan `esc(..., 'attr')`, mengubah default `og:type` menjadi `'website'`, menambahkan `og:locale`, `apple-touch-icon`, dan `theme-color`, menjaga `generate_schema_news()` dari tanggal kosong/`0000-00-00 00:00:00`, menambahkan `rel="noopener noreferrer"` pada 2 tautan `target="_blank"` di `navbar_admin.php`, serta mengunci widget `kalamangna/a11y-sinjaikab` ke commit SHA `34e27e2fa7a8aee93c9bafe207ffcd534f8af24b` dengan hash SRI `sha384`.
- **Format Offset Zona Waktu API v1 (`NewsController`, `docs/api-berita.md`, `tests/unit/NewsApiV1Test.php`)**: Memformat `published_at` dan `updated_at` ke ISO 8601 (`DATE_ATOM`) memakai `Config\App::$appTimezone` (`Asia/Makassar`, `+08:00`) dan mengubah nilai kosong atau `0000-00-00 00:00:00` menjadi `null`.
- **Header `Cache-Control` dan Base URL Dokumentasi (`NewsController`, `CacheControlFilter`, `docs/api-berita.md`)**: Memanggil `removeHeader('Cache-Control')` sebelum `setHeader('Cache-Control', ...)` agar nilai default `no-store` dari CI4 tidak menumpuk pada respons API dan publik, serta memperbarui Base URL dan contoh pada `docs/api-berita.md` menjadi `https://humas.sinjaikab.go.id/v1/api/v1`.

## [2026-12-03]
### Changed
- **Urutan Berita Laporan Bulanan dan Harian (`PostModel`)**: Mengubah pengurutan pada `PostModel::getPostsByMonthYear()` dan `PostModel::getPostsByDate()` dari terbaru ke terlama (`published_at DESC`) menjadi kronologis terlama ke terbaru (`published_at ASC`, diikuti `id ASC` untuk waktu terbit yang sama).

## [2026-12-02]
### Added
- **Komponen Reusable Halaman Publik (`components/social_links.php`, `components/breadcrumb.php`, `components/page_header.php`)**: Mengekstrak komponen tampilan untuk tautan media sosial, breadcrumb, dan header judul halaman, lalu memasangnya pada halaman publik dan footer.
- **Laporan Harian Panel Admin (`Routes`, `PostModel`, `AnalyticsService`, `Admin\Reports`, `admin/reports/index.php`, `admin/reports/print.php`)**: Menambahkan mode Laporan Harian beserta pengalih mode Bulanan dan Harian, rute `admin/reports/daily`, `admin/reports/daily/(:segment)`, dan `admin/reports/download-daily-pdf/(:segment)`, kueri `PostModel::getPostsByDate()`, normalisasi rentang tanggal pada `Reports::resolveDate()`, dan ekspor PDF lewat `AnalyticsService::generateDailyReportPdf()`.

### Changed
- **Konsistensi UI Halaman Publik (`navbar.php`, `post_card.php`, `search/results.php`, `posts/detail.php`, `profiles/detail.php`, `pages/*`, `live/*`, `tags/index.php`)**: Menambahkan penanda aktif pada submenu Profil dan Live (desktop dan mobile), mengganti placeholder pencarian ke contoh kata kunci, menyamakan empty state dan paginasi pencarian tanpa nested card, menyeragamkan radius kartu ke `rounded-3xl`, menghapus elemen dekoratif non-fungsional, mengganti warna arbitrer tombol bagikan ke token Tailwind baku, dan menambahkan `type="button"` serta `min-h-10` pada tombol `Salin Kode`.
- **Pratinjau PDF dan Spinner Tombol Laporan (`Admin\Reports`, `admin/reports/index.php`)**: Mengubah header `Content-Disposition` pada `Reports::buildPdfResponse()` menjadi `inline` (opsi `?download=1` untuk unduh), mengubah label tombol ke `Lihat Laporan PDF`, dan mengganti timer 10 detik statis ke `fetch()` asinkron agar spinner berhenti saat PDF selesai dimuat.
- **Tata Letak PDF Laporan Admin (`AnalyticsService`, `admin/reports/print.php`)**: Merapikan margin `@page`, header dua sisi dengan logo `logo.png` (base64 data URI) dan ringkasan metrik, footer tetap dengan waktu cetak dan nomor halaman `Halaman X dari Y` lewat canvas Dompdf, zebra striping tabel dengan `page-break-inside: avoid`, dan pembersihan entitas HTML pada ringkasan berita.

### Fixed
- **Status Pemutar Radio (`frontend/live/radio.php`)**: Menampilkan elemen `#status-msg` agar status koneksi dan galat siaran terlihat, lalu menghapus referensi elemen DOM yang tidak terpakai.
- **Nama Berkas Unduhan dari Pratinjau PDF (`Admin\Reports`, `admin/reports/index.php`)**: Menetapkan format nama berkas `laporan-bulanan-humas-sinjai-YYYY-MM.pdf` dan `laporan-harian-humas-sinjai-YYYY-MM-DD.pdf` dengan `filename*=UTF-8''...` pada `Content-Disposition`, dan membuka URL HTTP PDF di tab pratinjau agar browser tidak menyimpan berkas dengan nama UUID acak.
- **Entitas Elipsis pada Ringkasan PDF Laporan (`admin/reports/print.php`)**: Menetapkan akhiran `'...'` pada `word_limiter()` agar `esc()` tidak meng-escape ganda entitas default `&#8230;`.
- **Urutan Data, Validasi Periode, dan Template PDF Laporan (`PostModel`, `Admin\Reports`, `admin/reports/index.php`, `admin/reports/print.php`)**: Menambahkan `published_at DESC` pada `PostModel::getPostsByMonthYear()`, validasi rentang tahun dan bulan pada `Reports::resolvePeriod()`, penyesuaian filter bulan JavaScript, penonaktifan tombol `Unduh Laporan PDF` saat data kosong, perbaikan total lebar kolom tabel PDF dari 110% ke 100%, pembersihan kelas Bootstrap tidak terpakai dan pemotongan konten HTML mentah pada template PDF, serta pemformatan angka tampilan dan jumlah berita.

### Removed
- **Blok Status Server Sidebar Admin (`sidebar_admin.php`, `layouts/admin.php`)**: Menghapus bagian footer `#sidebar-footer-content` (`Status Server`) pada sidebar admin beserta aturan CSS terkait.

## [2026-11-24]
### Added
- **Deteksi Duplikat Tag Berbasis AI (`GeminiService`, `TagService`, `Admin\Tags`, `admin/tags/index.php`)**: Menambahkan penyaringan kandidat duplikat di PHP (`TagService::getMergeCandidateTags()`), evaluasi semantik JSON lewat `GeminiService::suggestTagMerges()`, endpoint `POST admin/tags/detect-duplicates` dan `POST admin/tags/merge-batch`, tombol `Deteksi Duplikat AI` dengan modal persetujuan admin pada halaman Kelola Tag, dan pengujian unit di `tests/unit/GeminiTagSuggestionTest.php`.
- **Fitur Gabung Tag Panel Admin (`Admin\Tags`, `TagService`, `admin/tags/index.php`)**: Menambahkan endpoint pencarian tag tujuan (`GET admin/tags/search`) dan penggabungan tag (`POST admin/tags/merge`) dalam satu transaksi database (`TagService::mergeTags()`) beserta pencatatan `audit_logs`, reset cache tag eksisting, dan modal terarah pada halaman Kelola Tag Admin.

### Changed
- **Isi Ulang 5 Tag Pasca Penggabungan (`TagService::mergeTags`)**: Mendeteksi berita yang memuat tag sumber dan tag tujuan saat penggabungan lalu melengkapinya kembali menjadi 5 tag dari daftar tag eksisting paling relevan (`backfillPostsToTargetTagCount` dan `rankBackfillTags`), disertai pengujian unit `tests/unit/TagServiceBackfillTest.php`.
- **Controlled Vocabulary pada Saran Tag AI (`TagModel`, `TagService`, `GeminiService`)**: Menambahkan `TagModel::getPreferredTags()` dan cache `TagService::getPreferredExistingTags()` (150 tag populer minimal 3 berita) untuk prompt `GeminiService::suggestTags()`, memperluas `GENERIC_TAG_BLOCKLIST`, menormalisasi variasi huruf, spasi, dan tanda baca ke bentuk kanonis eksisting pada `parseTags()`, dan menambahkan pengujian unit `tests/unit/GeminiTagSuggestionTest.php`.
- **Optimasi SEO Tag, Sitemap, UTM Bagikan, dan Pemuatan GA4 (`Home`, `detail.php`, `head.php`)**: Menetapkan batas minimal 3 berita (`Home::MIN_INDEXABLE_TAG_POSTS`) untuk pengindeksan halaman tag (`noindex, follow` untuk tag kurang dari 3 berita), menyaring halaman `/tags` dan `sitemap.xml` hanya untuk tag dengan minimal 3 berita terbit, menambahkan parameter UTM dan judul berita pada tombol bagikan WhatsApp, Facebook, X, dan Telegram di `frontend/posts/detail.php`, serta memuat `gtag.js` secara non-blocking (`async`) di `layouts/partials/head.php`.

### Fixed
- **Kelengkapan 5 Saran Tag AI (`GeminiService`)**: Menaikkan permintaan kandidat prompt ke 10 (`PROMPT_CANDIDATE_TAGS = 10`), memperkuat `parseTags()` untuk memecah koma, baris baru, dan titik koma serta menghapus penomoran dan tanda baca penutup, menambahkan satu kali permintaan top-up AI (`buildTopUpPrompt()`) bila jumlah tag relevan kurang dari 5 setelah penyaringan dan `padSuggestedTags()`, serta memperbarui pengujian unit di `tests/unit/GeminiTagSuggestionTest.php`.
- **Relevansi Saran Tag AI & Isi Ulang Tag (`GeminiService`, `TagService`)**: Memperpanjang potongan konten AI menjadi 1.000 karakter, melarang pemilihan tag eksisting yang tidak dibahas di berita, mengganti fallback buta ke tag populer pada `GeminiService::padSuggestedTags()` dan `TagService::rankBackfillTags()` dengan kecocokan kata kunci pada judul, isi, dan kategori, serta memperbarui pengujian unit di `tests/unit/GeminiTagSuggestionTest.php` dan `tests/unit/TagServiceBackfillTest.php`.
- **Jumlah Hasil Saran Tag AI (`GeminiService::suggestTags`)**: Menyaring `GENERIC_TAG_BLOCKLIST` sebelum mengirim `Daftar Tag Eksisting` ke prompt, menaikkan permintaan kandidat AI ke 7 (`PROMPT_CANDIDATE_TAGS = 7`), dan menambahkan `padSuggestedTags()` agar saran tag tidak menyusut menjadi 3–4 tag dan tetap tepat 5 tag bersih, disertai pembaruan unit test `tests/unit/GeminiTagSuggestionTest.php`.
- **Jumlah Berita, Statistik, dan Pencarian Kelola Tag Admin (`Admin\Tags::index`)**: Menambahkan subquery penghitung `post_count` dari `post_tags`, mengirim statistik `total_tags` dan `total_posts`, dan mengaktifkan filter pencarian `search` berdasarkan nama serta slug tag agar halaman `admin/tags` menampilkan jumlah berita sesuai data aktual.

### Removed
- **Tombol Gabung Tag Manual Per Baris (`Routes`, `Admin\Tags`, `admin/tags/index.php`)**: Menghapus tombol ikon gabung tag per baris, modal `#merge-tag-modal`, route `tags/search` dan `tags/merge`, serta metode `Admin\Tags::search()` dan `Admin\Tags::merge()` agar penggabungan terpusat pada tombol `Deteksi Duplikat`.

## [2026-11-23]
### Added
- **Pilihan Jabatan Plt. dan Pj. Kepala Desa (`ProfileService` & Form Profil Admin)**: Menambahkan konstanta `ProfileService::KEPALA_DESA_POSITIONS` (`Kepala Desa`, `Plt. Kepala Desa`, `Pj. Kepala Desa`), validasi `in_list` khusus tipe `kepala-desa`, dropdown jabatan dinamis pada `admin/profiles/new.php` dan `admin/profiles/edit.php`, pembaruan aturan di `GEMINI.md`, dan pengujian unit `tests/unit/ProfileServiceTest.php`.
- **Fitur Sarankan Kategori dengan AI (`GeminiService` & Form Berita Admin)**: Menambahkan metode `GeminiService::suggestCategories()`, endpoint `POST api/categories/suggest` (`Api\CategorySuggestion`), dan tombol `Sarankan Kategori` pada `admin/posts/new.php` dan `admin/posts/edit.php` untuk memilih 1 hingga 3 ID sub-kategori sesuai `PostService::MAX_CATEGORIES`.

### Changed
- **Standardisasi Form, Cache Wilayah, dan Konfigurasi Terpusat Modul Profil**: Memperluas `ProfileService::STATIC_POSITIONS` untuk `Camat` (`Camat`, `Plt. Camat`, `Pj. Camat`) dan `Lurah` (`Lurah`, `Plt. Lurah`, `Pj. Lurah`), mengubah input kecamatan `Camat` menjadi dropdown dengan normalisasi `normalizeRegionName`, menambahkan cache server 24 jam dengan fallback 30 hari pada `ProfileService::getKecamatan()` dan `getWilayah()`, memusatkan konstanta tipe profil (`TYPE_LABELS`, `OFFICIAL_DIRECTORY_TYPES`, `MANUAL_ORDER_TYPES`, `SLUG_TYPES`, `REGION_TYPES`) di `ProfileService` untuk `ProfileModel`, `Page`, dan tampilan profil, menghapus field sisa `#kelurahan-container` dan `#desa-container`, serta memperluas pengujian unit di `tests/unit/ProfileServiceTest.php`.
- **Penyempurnaan Prompt dan Filter Saran Tag AI (`GeminiService::suggestTags`)**: Menurunkan jumlah saran tag dari 10 ke maksimal 5 tag (`MAX_SUGGESTED_TAGS`), melarang tag generik (`GENERIC_TAG_BLOCKLIST`) dan duplikasi singkatan beserta kepanjangannya, mewajibkan format Title Case 1–3 kata, dan menambahkan sanitasi serta deduplikasi server-side pada `parseTags()`.
- **Perapian Menu Kategori Navbar dan Halaman Kategori Induk**: Menyederhanakan dropdown `Kategori` pada `layouts/partials/navbar.php` ke kategori induk (grid 2 kolom desktop, daftar ramah sentuh mobile dengan penanda aktif), menyertakan sub-kategori pada filter kategori `PostService::getAdminPosts()`, dan menampilkan tombol filter sub-kategori pada halaman kategori induk (`Home::category` dan `frontend/categories/detail.php`).

### Fixed
- **Auto Logout, Sinkronisasi Multi-Tab, dan Relogin Panel Admin (`Session`, `Login`, `AdminFilter`, `scripts_admin.php`)**: Mengubah `Session::$regenerateDestroy` menjadi `false` untuk mencegah galat 401 saat request AJAX atau multi-tab bersamaan ketika regenerasi ID sesi, menyimpan dan memvalidasi URL admin terakhir lewat `Login::sanitizeRedirectPath()` agar relogin kembali ke halaman sebelumnya, menangani sesi kedaluwarsa di `Login::index()`, menambahkan `MutationObserver` untuk aktivitas iframe TinyMCE, pengecekan `visibilitychange` saat perangkat bangun dari sleep, sinkronisasi logout manual antar tab via `localStorage`, dan pengujian unit `tests/unit/AuthRedirectTest.php`.
- **Pemulihan Konten dan Pesan Validasi Form Berita Admin**: Memulihkan `old('content')`, `old('thumbnail_caption')`, dan `old('pasted_thumbnail')` pada `admin/posts/new.php` agar isi berita tidak hilang saat validasi gagal, menambahkan `tinymce.triggerSave()` saat submit, menampilkan pesan galat inline untuk `thumbnail` dan `tags`, dan menyeragamkan pesan validasi Bahasa Indonesia lewat `PostService::getValidationMessages()` serta `BaseService::validate()`.
- **Logika Berita Terkait (`PostModel::getRelatedNewsOptimized`)**: Menggabungkan pencocokan kategori (bobot 3) dan tag (bobot 1) dalam satu kueri skor ber-`GROUP BY post_id` untuk menghilangkan duplikasi `post_id` dan dominasi tag generik, mengisolasi query builder pada fallback fulltext dan berita terbaru, menyertakan `$limit` pada kunci cache, menormalisasi urutan `FIELD(id, ...)` dengan escape `false`, dan meneruskan `$tagIds` dari `Home::post()` untuk menghemat 1 kueri SQL.

### Removed
- **Input Tag Manual Form Berita Admin**: Menghapus kolom input tag manual beserta tombol tambah pada `admin/posts/new.php` dan `admin/posts/edit.php` agar pengisian tag terpusat di fitur `Sarankan Tag` AI.

## [2026-11-21]
### Added
- **Auto Logout Panel Admin (30 Menit)**: Menambahkan auto logout setelah 30 menit tidak aktif untuk role `admin` dan `author` di server (`AdminFilter`, `Auth`, `Login::IDLE_TIMEOUT_SECONDS`) dan browser (`scripts_admin.php`), lengkap dengan sinkronisasi aktivitas dan logout antar tab via `localStorage`, deteksi aktivitas iframe editor, keep-alive `GET admin/session/ping` saat penulis aktif, pengalihan ke halaman login tanpa mencatat auto logout ke `audit_logs`, dan respons `404` untuk pengunjung tanpa sesi.

### Fixed
- **Tombol Sarankan Tag (`GeminiService` & Form Berita Admin)**: Memperbarui `GeminiService::MODEL_CHAIN` menjadi `gemini-3.5-flash-lite`, `gemini-flash-lite-latest`, `gemini-2.5-flash-lite`, dan `gemini-2.5-flash`, menurunkan `timeout` ke 10 detik, menggunakan `mb_substr()` UTF-8 pada `prepareContent()`, dan menambahkan pengecekan `r.ok`, penanganan `401`, validasi array sebelum mereset tag lama, serta `.catch()` pada `admin/posts/new.php` dan `admin/posts/edit.php`.

## [2026-11-19]
### Added
- **Batas Maksimal 3 Kategori Berita**: Menambahkan validasi batas maksimal 3 kategori per berita (`PostService::MAX_CATEGORIES`) pada `Posts::create()`, `Posts::update()`, dan deduplikasi relasi pada `PostService::syncCategories()`, disertai penghitung pilihan langsung, penonaktifan kotak centang saat batas tercapai, dan pesan galat kontekstual pada `admin/posts/new.php` serta `admin/posts/edit.php`.

### Changed
- **Form Admin Profil Tipe `Camat` & Dokumentasi Proyek**: Menyesuaikan label kolom instansi menjadi `Kecamatan` beserta placeholder contoh nyata saat memilih tipe `Camat` pada `admin/profiles/new.php`, `admin/profiles/edit.php`, dan `ProfileService`, mengganti label `Instansi / OPD` menjadi `Instansi atau OPD`, serta memperbarui dokumentasi `GEMINI.md`.
- **Perombakan Kategori Profil Pejabat Daerah**: Mengubah tipe profil `eselon-ii` dan `eselon-iii` menjadi 4 kategori spesifik (`asisten-staf-ahli`, `kepala-opd`, `kabag-setda`, dan `camat`) di seluruh validasi model (`ProfileModel`), layanan (`ProfileService`), tampilan publik (`/profil/pejabat-daerah`), panel admin profil, migrasi database (`RestructureEselonCategoriesInProfiles`), serta skrip sinkronisasi `database_updates_2026_11_19.sql`.
- **Halaman Live Sinjai TV**: Menonaktifkan sementara pemanggilan Facebook Graph API pada `Live::tv()` sambil menunggu izin Live Video API agar halaman tetap dapat diakses dengan status `OFF AIR` tanpa memicu error di log server.

### Fixed
- **Normalisasi Slug Non-ASCII**: Menambahkan helper `BaseService::createAsciiSlug()` menggunakan `convert_accented_characters()` dan pembersihan karakter non-ASCII pada `PostService`, `TagService`, `CategoryService`, serta `ProfileService` guna mencegah slug beraksen memicu error `BadRequestException` pada router CodeIgniter 4.
- **Embed Iframe Kosong pada Sinjai TV**: Merender elemen `<iframe>` pada `frontend/live/tv.php` hanya ketika `$is_live` bernilai benar dan `$stream_url` tersedia, sehingga mencegah pemuatan ulang halaman di dalam iframe saat status `OFF AIR`.
- **Integrasi Facebook Graph API (Sinjai TV)**: Memperbaiki pengiriman parameter query pada `FacebookService::getLiveStreamData()` agar dibungkus dalam key `query` sesuai spesifikasi `CURLRequest` CodeIgniter 4, menonaktifkan `http_errors` dengan batas waktu 5 detik, serta menyimpan cache status fallback 60 detik saat terjadi kegagalan agar tidak memicu error HTTP 403 berulang di log server.
- **Beban Koneksi Database pada `BaseController`**: Menambahkan cache 1 jam (`global_categories`) untuk daftar kategori global di `BaseController::initController()` dengan invalidasi lewat callback `afterInsert`, `afterUpdate`, dan `afterDelete` pada `CategoryModel` untuk mencegah `Too many connections`.

## [2026-11-17]
### Changed
- **Responsivitas Mobile dan Tablet**: Menyesuaikan padding, jarak grid, tipografi, radius kartu, proporsi tabel, pembungkus teks panjang, serta ukuran area sentuh minimal `h-10` pada komponen bersama (`pagination.php`, `post_card.php`), tata letak navigasi dan footer (`navbar.php`, `footer.php`), seluruh halaman publik (`home`, `posts`, `categories`, `tags`, `search`, `profiles`, `about`, `contact`, `widget_guide`, `program_prioritas`, `live/radio`, `error_404_frontend`), serta formulir kategori dan tag, profil pengguna, dan tabel dashboard admin.
- **Standardisasi UI & Konsistensi Halaman Publik**: Menyeragamkan komponen header halaman, kartu empty state, format pemisah angka Indonesia (`number_format(..., 0, ',', '.')`), informasi pagination, indikator navigasi aktif di `navbar.php`, atribut `rel="noopener noreferrer"` serta `aria-label` pada seluruh tautan eksternal/media sosial, visibilitas tombol `Salin Kode` di layar ponsel dan teks umpan balik `Kode Disalin` pada `widget_guide.php`, teks umpan balik `Tautan Disalin` pada `posts/detail.php`, serta animasi equalizer dan aksesibilitas pemutar pada `live/radio.php`.

### Fixed
- **Pagination Detail Kategori Publik**: Memperbaiki pemanggilan grup pager `'posts'` pada `frontend/categories/detail.php` agar navigasi halaman kategori berfungsi sesuai konfigurasi `PostService`.
- **Isolasi Status Berita Publik**: Menambahkan filter `status = 'published'` pada halaman kategori publik (`Home::category`), penghitungan jumlah berita di halaman daftar kategori serta tag publik (`Home::categories`, `Home::tags`), dan kueri laporan bulanan (`PostModel::getPostsByMonthYear`) agar berita berstatus `draft` tidak bocor ke publik atau laporan.

### Security
- **Validasi Server-Side & Proteksi Akun Manajemen User**: Menambahkan validasi ketat (`name`, `email` unik, `password` minimal 8 karakter, dan whitelist `role` `admin`/`author`) serta pembatasan field eksplisit pada `Users::create()` dan `Users::update()`, disertai pemblokiran penghapusan atau penurunan role akun sendiri pada `Users::delete()` dan `Users::update()`.
- **Validasi Upload & Pemrosesan Gambar**: Menambahkan aturan validasi `is_image`, `mime_in`, dan `max_size` saat pembaruan berita (`PostService`), slide (`CarouselService`), dan profil (`ProfileService`); menerapkan whitelist ekstensi, batas ukuran payload base64, serta verifikasi `getimagesize()` pada `Posts::generateArticleImages()`.
- **Sanitasi HTML & Keamanan Widget RSS**: Menghapus atribut berbahaya `srcdoc` dan `formaction` pada `BaseService::sanitizeHtml()`; menambahkan fungsi `escapeHtml()`, validasi skema URL `http`/`https`, `rel="noopener noreferrer"` pada `public/rss-widget/loader.js`, serta timeout cURL dan flag `LIBXML_NONET | LIBXML_NOCDATA` pada `public/rss-widget/index.php`.
- **CSRF Berbasis Sesi, Hardening Proxy, & Proteksi `.htaccess`**: Mengubah penyimpanan token CSRF menjadi berbasis sesi (`$csrfProtection = 'session'` pada `Config\Security`), membatasi pencocokan ID numerik pada `PostModel::getPosts()` hanya untuk akses admin internal, menerapkan whitelist `tipe` dan timeout pada proxy wilayah `Profiles`, serta menambahkan pemblokiran berkas sensitif dan header `X-Content-Type-Options: nosniff` serta `Referrer-Policy` pada `public/.htaccess`.

## [2026-11-15]
### Added
- **Komponen Bersama Analitik**: Mengekstrak banner status API (`partials/analytics_error_banner.php`) dan helper skrip sub-halaman (`partials/analytics_subpage_scripts.php`) untuk penanganan error, escaping HTML, dan sinkronisasi periode aktif.

### Changed
- **Standardisasi UI & Copywriting Halaman Admin**: Menyeragamkan tinggi kontrol filter dan tombol aksi (`h-10`), format pemisah angka Indonesia, placeholder konkret, tombol `Filter`, label `Simpan Pengaturan` dengan pencegahan klik ganda, fallback gambar pada carousel dan pengaturan, serta pesan konfirmasi hapus yang spesifik di seluruh halaman admin (`dashboard`, `posts`, `categories`, `tags`, `profiles`, `carousel`, `users`, `reports`, `settings`).
- **Format Angka Pemisah Indonesia**: Menggunakan lokalisasi `id-ID` (titik untuk ribuan dan koma untuk desimal) pada seluruh metrik, grafik, persentase, dan tabel di halaman analitik serta widget artikel populer dashboard.
- **Tata Letak Sebaran Lokasi & Statistik Perangkat**: Mengatur ulang halaman `geo.php` dengan proporsi negara selebar penuh beserta progress bar dan tabel rincian dengan tinggi terukur (`max-h-96`) serta header `sticky`; menambahkan ringkasan persentase di bawah grafik donat pada `device_category.php` serta kolom `No`, `Sesi`, dan `Tayangan` pada tabel.
- **Tata Letak Overview & Sub-halaman Analitik**: Memindahkan kontainer rentang tanggal kustom pada `overview.php` ke baris tersendiri agar header tetap lega, menaikkan keterbacaan deskripsi metrik, menyelaraskan label `Sumber Kunjungan`, serta merapikan tabel pada `top_pages.php` dan `traffic_sources.php`.

### Fixed
- **Pagination Filter Status & Aksesibilitas Admin**: Menambahkan parameter `status` pada pagination daftar berita (`posts/index.php`), memperbaiki kelas tinggi non-standar `h-18` pada `carousel/index.php` menjadi `h-16 sm:h-24`, menghapus variabel `$lastPost` yang tidak terpakai di `Dashboard.php`, serta melengkapi `aria-label`, `title`, dan `rel="noopener noreferrer"` pada seluruh tombol ikon dan tautan eksternal panel admin.
- **Statistik & UI Halaman Audit Log**: Memperbaiki `AuditLogService::getStats()` agar mereset query di setiap penghitungan sehingga jumlah `Autentikasi` dan `Aktivitas Konten` akurat; merapikan tinggi elemen filter (`h-10`), format angka pemisah Indonesia, label kolom `Alamat IP dan Perangkat`, badge modul `settings`, serta tombol `Reset` pada empty state.
- **Penanganan Error, Zona Waktu, & Cache Analitik**: Memperbaiki penanganan `.catch()` dan empty state pada seluruh halaman analitik, perhitungan tanggal lokal (`formatLocalDate`) pada `overview.php`, pembulatan durasi kunjungan, validasi rentang tanggal kustom inline, pengurutan dan pembatasan data pada `GoogleAnalyticsModel`, serta caching hasil kosong pada `GoogleAnalyticsService`.

### Security
- **Sanitasi Output Analitik**: Menerapkan `escapeHtml` pada seluruh data teks Google Analytics di halaman analitik dan widget artikel populer dashboard untuk mencegah potensi XSS.

### Removed
- **Dead View Analitik**: Menghapus berkas `app/Views/admin/analytics/summary.php` yang tidak terpakai dan tidak memiliki rute aktif.

## [2026-11-13]
### Fixed
- **SEO Canonical & Sitemap**: Menyelaraskan canonical URL beranda dengan sitemap dan konfigurasi `base_url` guna mengeliminasi duplikasi canonical versi Google.
- **Pencegahan Soft 404 & Thin Content**: Menambahkan meta robots `noindex, follow` pada halaman kategori dan tag tanpa artikel terbit, serta pada halaman hasil pencarian (`/search`).
- **Sitemap Optimization**: Membatasi entri kategori dan tag pada `sitemap.xml` hanya untuk entri dengan artikel terbit.

### Security
- **Anti-Reconnaissance & Panel Obfuscation**: Mengubah respons akses `/admin` dan sub-jalurnya bagi pengguna tanpa sesi login menjadi HTTP 404 Not Found untuk menyembunyikan keberadaan panel admin dan rute login.
- **Robots.txt Crawl Protection**: Menambahkan pembatasan perayapan mesin pencari untuk endpoint API (`/api/`, `/v1/api/`) dan pencarian (`/search`, `/v1/search`) pada `public/robots.txt`.

### Removed
- **Temporary & Obsolete Files**: Menghapus draf berkas laporan insiden lama (`laporan_insiden_siber_2026-09-11.md`) dan skrip observasi SSH kadaluwarsa (`check_prod_logs.exp`) dari repositori.

## [2026-10-19]
### Security
- **Security Headers & Information Disclosure**: Menyembunyikan header `X-Powered-By` melalui konfigurasi `.htaccess` dan penanganan *runtime* pada `public/index.php` guna mencegah kebocoran versi PHP.
- **HTTP Strict Transport Security (HSTS)**: Mengaktifkan header `Strict-Transport-Security` dengan durasi 1 tahun (`max-age=31536000; includeSubDomains; preload`) pada `.htaccess`.
- **Permissions-Policy**: Membatasi izin akses fitur peramban yang tidak relevan (`geolocation`, `microphone`, `camera`) melalui `.htaccess`.
- **Content Security Policy (CSP)**: Menerapkan kebijakan CSP pada `.htaccess` untuk membatasi eksekusi skrip, gaya, fon, dan media hanya dari sumber tepercaya (Google Tag Manager, CDN FontAwesome, ApexCharts, sematan siaran langsung, dan peta).
- **Admin Crawl Protection**: Menambahkan tag `<meta name="robots" content="noindex, nofollow">` pada layout panel admin dan header HTTP `X-Robots-Tag: noindex, nofollow` pada rute admin dan autentikasi melalui `CacheControlFilter`.
- **Robots.txt Hygiene**: Menyederhanakan `public/robots.txt` dengan menghapus eksposur rute autentikasi internal guna mencegah pengintaian oleh bot penyerang.

## [2026-09-21]
### Added
- **Post Views Counter**: Menampilkan jumlah pembaca/dilihat (ikon mata dan angka terformat) pada metadata artikel di halaman detail berita (`frontend/posts/detail.php`) bersumber dari metrik GA4.

### Fixed
- **CSRF Token Exemption**: Menambahkan pengecualian proteksi filter CSRF untuk endpoint asynchronous `admin/posts/upload_image` pada `Config\Filters` guna mencegah error *"Akses ditolak atau token CSRF kedaluwarsa"* saat mengunggah gambar via TinyMCE editor.
### Changed
- **Accessibility Widget**: Mengganti integrasi widget UserWay dengan widget aksesibilitas web mandiri Kabupaten Sinjai (`a11y-sinjaikab`) berbasis Web Component & Shadow DOM.

## [2026-09-14]
### Added
- **Open Graph & Meta Tags**: Menambahkan meta image (`meta.png`), Open Graph, dan Twitter Card pada layout autentikasi (`layouts/auth.php`) untuk halaman login (`/masuk`).

### Fixed
- **Meta Description**: Menyelaraskan teks meta deskripsi pada layout autentikasi (`layouts/auth.php`) dengan standar tagline portal (`#samasamaki`) dan melengkapi tag `<meta name="description">`.

### Removed
- **Unused Assets**: Menghapus berkas aset publik yang sudah tidak digunakan (`custom.css`, `custom.css.map`, `banner.png`, `poster.png`, dan `sinjaitv.png`).

## [2026-09-11]
### Security
- **Search Query Protection**: Memperbaiki kueri pencarian pada `PostModel::searchAndAddGAData` dengan pembungkusan grup kondisi (`groupStart()`/`groupEnd()`) untuk mencegah kebocoran berita berstatus draft pada pencarian publik.
- **SQL Injection Prevention**: Membersihkan karakter khusus pada kata kunci pencarian berita terkait dan menerapkan escaping string pada kueri `MATCH AGAINST` di `PostModel::getRelatedNewsOptimized`.
- **Role-Based Access Control**: Menutup celah bypass pembaruan konfigurasi situs oleh role Author pada `admin/settings/update`, mengizinkan pembaruan profil akun mandiri (`admin/users/update_settings`), serta menambahkan validasi otorisasi ganda langsung di `Admin\Settings`.
- **Stored XSS Prevention**: Memusatkan dan memperkuat metode sanitasi HTML di `BaseService::sanitizeHtml` dan menerapkannya pada field biografi profil pejabat (`ProfileService::saveProfile`).
- **Upload Directory Hardening**: Menambahkan direktif Apache 2.4+ (`Require all denied`) pada berkas `public/uploads/.htaccess` untuk memastikan perlindungan eksekusi skrip aktif di seluruh versi web server.
- **Authentication**: Mengubah rute login dari `/login` menjadi `/masuk`, serta memblokir akses rute `/login` dan `/auth/login` dengan respon 404 untuk mitigasi serangan otomatis dan *brute force*.
- **Rate Limiting**: Menerapkan CodeIgniter Throttler pada endpoint login (maksimum 5 percobaan per menit per alamat IP) dan regenerasi session ID saat login sukses untuk mencegah *session fixation*.
- **Upload Hardening**: Memperketat validasi berkas pada `Posts::upload_image`, `MediaService`, dan `image_helper.php` dengan pengecekan MIME type dan verifikasi gambar (`getimagesize()`), serta menolak penyimpanan berkas berbahaya.
- **Upload Hardening**: Menambahkan berkas proteksi `public/uploads/.htaccess` untuk mematikan eksekusi script engine PHP (`php_flag engine off`) dan melarang eksekusi script.
- **Access Control (IDOR & BOLA)**: Menambal celah IDOR pada `Users::update_settings` dan memvalidasi kepemilikan artikel pada `Posts::edit`, `update`, dan `delete` sehingga role Author tidak dapat mengedit/menghapus berita milik user lain.
- **Access Control (RBAC)**: Memperbaiki deteksi rute pada `AdminFilter` agar kebal terhadap prefix subdirektori (`/v1/`), serta membatasi akses role Author ke `admin/users` dan `admin/site-settings`.
- **Content Sanitization (Anti-XSS)**: Menambahkan filter sanitasi HTML pada `PostService::savePost` untuk membuang tag berbahaya (`<script>`, `<iframe>`, atribut `onerror`/`onload`) guna mitigasi Stored XSS.
- **Security Headers & Cookies**: Mengaktifkan kembali filter global `secureheaders` (`X-Frame-Options`, `X-Content-Type-Options`), mengaktifkan `Cookie::$secure = true`, dan mengaktifkan `Session::$regenerateDestroy = true`.
- **SSRF & MITM Defense**: Mengalihkan proxy API data pegawai wilayah di `Profiles.php` menggunakan protokol terenkripsi `https://apps.sinjaikab.go.id`.
- **API Endpoint Protection**: Menempatkan seluruh rute `/api/*` (analitik Google Analytics dan saran tag) di bawah proteksi autentikasi `AdminFilter` serta mengembalikan respons HTTP 401 JSON jika diakses tanpa autentikasi.
- **CSRF Protection on TinyMCE**: Mengintegrasikan `images_upload_handler` pada TinyMCE dengan token CSRF, menghapus pengecualian CSRF pada endpoint `admin/posts/upload_image`, dan mengonfigurasi `Security::$regenerate = false` agar formulir berita tetap valid saat melakukan unggahan media AJAX.
- **Input Sanitization & Injection Prevention**: Memperketat penanganan parameter unduh PDF laporan bulanan dengan konversi tipe numerik (`(int)$year`, `(int)$month`) dan sanitasi teks kata kunci pencarian (`strip_tags`) untuk mencegah kegagalan tipe data dan injeksi header.

### Added
- **Audit Logging**: Menambahkan sistem audit log aktivitas menyeluruh mencakup migrasi `audit_logs`, `AuditLogModel`, `AuditLogService`, helper `audit_log()`, pencatatan aksi autentikasi dan CRUD pada seluruh modul admin, antarmuka admin di `/admin/audit-logs` dengan filter & statistik, CLI spark `audit:prune`, serta pembersihan retensi 90 hari otomatis saat login Admin.
- **SEO & Structured Data**: Menambahkan schema Google Sitelinks Searchbox JSON-LD (`generate_schema_website()`) di Beranda dan BreadcrumbList JSON-LD pada seluruh halaman publik.
- **SEO & Google Image Sitemap**: Memperbarui sitemap XML dengan namespace `xmlns:image` dan tag `<image:image>` untuk berita bergambar, menyertakan URL profil pejabat ber-slug (`/profil/{slug}`), indeks kategori dan tag, serta memfilter berita sesuai waktu terbit aktual (`published_at <= NOW()`).
- **Open Graph Optimization**: Menambahkan generator gambar Open Graph otomatis (1200×630 px, kompresi bertahap di bawah 200 KB) agar pratinjau berita di WhatsApp dan media sosial konsisten tampil penuh di atas (*large card*), dilengkapi mekanisme *on-demand / lazy generation* saat tautan diakses tanpa perlu akses terminal, tombol sinkronisasi batch di Pengaturan Situs Admin, serta perintah CLI `php spark og:generate`.
- **Search Engine Directive**: Menambahkan aturan pelarangan perayapan pada endpoint `/masuk` dan `/logout` di `robots.txt`, menyesuaikan URL sitemap ke lingkungan produksi (`/v1/`), dan menyematkan tag `<meta name="robots" content="noindex, nofollow">` pada halaman autentikasi.
- **UI/UX**: Menambahkan logo ASN BerAKHLAK dan EVP ke dalam layout footer secara berdampingan.
- **UI/UX**: Menambahkan blok "Tag Populer" (*Trending Tags*) di Beranda untuk menampilkan 10 tag dengan interaksi terbanyak.
- **UI/UX**: Menambahkan seksi "Berita Terpopuler" di Beranda dengan desain kartu *trending* dan daftar angka.
- **Database**: Menambahkan `ProfileSeeder.php` dan `SinjaiPostSeeder.php` untuk pasokan data pengujian (*dummy data*) yang stabil.

### Changed
- **Accessibility Widget**: Mengembalikan integrasi widget UserWay ke konfigurasi skrip default bawaan UserWay dengan menghapus tombol pemicu kustom dan skrip pemuatan manual (*on-demand*).
- **Hero Carousel Mobile UX**: Menambahkan dukungan touch gesture (*swipe left/right*) pada carousel, menampilkan indikator titik navigasi di layar ponsel, mengunci rasio kontainer banner (`aspect-ratio: 1440 / 456`) untuk mencegah *height collapse*, serta memuat `src` dan `srcset` langsung tanpa *lazy-load* bermasalah guna mengatasi slide kedua dan ketiga kosong (*blank*) di mobile.
- **Open Graph Metadata**: Menyeragamkan gambar Open Graph default (`meta.png` 1200×630 px) untuk seluruh halaman publik non-berita, termasuk halaman streaming siaran langsung Radio SBFM, Sinjai TV, dan detail profil pejabat guna menjamin kesesuaian rasio pratinjau media sosial.
- **Admin UI & RBAC**: Menyesuaikan menu navigasi sidebar admin berdasarkan peran pengguna (*role*); membatasi seluruh grup menu `Sistem` (`User`, `Audit Log`, dan `Pengaturan`) hanya untuk Admin (`admin`) dan menyembunyikannya dari Penulis (`author`), memperkuat `AdminFilter` untuk memblokir akses rute `admin/audit-logs` dari role non-admin, serta menyeragamkan penamaan label peran pengguna menjadi **Admin** dan **Penulis** pada navbar, halaman profil, dan form user.
- **UI/UX**: Merapikan teks placeholder dan perataan vertikal pada halaman login (`/masuk`) untuk peramban seluler, mengganti placeholder password dari karakter bullet menjadi teks deskriptif standar (`Masukkan email` dan `Masukkan password`), serta menambahkan atribut `autocomplete` untuk kemudahan pengisian otomatis.
- **Open Graph Metadata**: Menyesuaikan tipe Open Graph (`og:type = website`) dan gambar pratinjau artikel terkini pada halaman arsip kategori, tag, dan semua berita.
- **Performance Optimization**: Mengoptimalkan LCP mobile dengan menghapus `loading="lazy"` dan menambahkan `fetchpriority="high"` serta `srcset` responsif pada gambar headline dan carousel, menunda Google Tag Manager ke kondisi *idle* untuk memangkas TBT, membersihkan rantai unduhan font pada jalur kritis, dan menerapkan konversi WebP untuk memangkas beban gambar hingga 90%+.
- **Performance & Best Practices**: Mengubah pemuatan widget aksesibilitas UserWay menjadi *On-Demand* (dimuat saat tombol diklik) dengan tombol melayang ber-CSS *inline* di sudut kanan bawah, dan menghapus injeksi skrip pada halaman login serta admin untuk menghilangkan cookie pihak ketiga dan menaikkan skor Lighthouse Best Practices.
- **UI/UX**: Menyederhanakan komponen *empty state* pada widget Beranda, widget Halaman Detail, dan lima halaman indeks penuh (Berita, Kategori, Tag, Program, Profil).
- **UI/UX**: Mengubah teks *footer* dari "Dikembangkan oleh Diskominfo-SP Sinjai" menjadi teks instansi dinamis tanpa awalan ("Dikembangkan oleh").
- **UI/UX**: Mengubah judul seksi "Berita Terpopuler" menjadi "Berita Populer" dan menukar posisinya ke bagian bawah "Program Prioritas".
- **Accessibility**: Meningkatkan aksesibilitas tombol Hero Carousel dengan menambahkan `aria-label` yang deskriptif pada kontrol *prev/next* & indikator slide, serta memperbesar area sentuh (*touch target*) pada indikator.
- **Accessibility**: Meningkatkan rasio kontras warna (*color contrast*) pada elemen mikro (seperti ikon *views* dan teks *empty state*) dari abu-abu muda (`slate-400`) ke gelap (`slate-500`) dan oranye (`orange-600` ke `orange-700`) demi memenuhi standar aksesibilitas Lighthouse.
- **System**: Mengubah respon *endpoint* `upload_image` di `Admin\Posts` agar mengembalikan `JSON` murni tanpa menyertakan pesan *Error HTML* dari server guna mencegah kegagalan *JSON Parse* pada sisi klien (TinyMCE).
- **UI/UX**: Memusatkan markup kartu artikel ke komponen tunggal `post_card.php` dan menghapus kode duplikat pada halaman Cari, Tag, Kategori, dan Daftar Berita.
- **UI/UX**: Memindahkan *badge* kategori keluar dari gambar menuju bagian bawah ringkasan teks pada komponen kartu artikel.
- **UI/UX**: Menghapus teks subjudul ganda (eyebrow text) dari atas judul utama pada 12 tampilan halaman untuk menghasilkan tampilan bersih/minimalis.
- **UI/UX**: Mengatur jarak lega antara elemen hero (slider) dengan bagian daftar Berita Terbaru menjadi `pt-16` / `pt-24` di halaman utama.
- **UI/UX**: Memodifikasi `breadcrumb` (navigasi halaman) agar responsif dan bisa membungkus/jatuh ke baris baru (*wrap*) pada layar ponsel dengan menggunakan `flex-wrap` dan `gap`.
- **UI/UX**: Mengubah *tagline* di footer sehingga tidak bertabrakan (duplikat) dengan elemen badge `#samasamaki`.
- **UI/UX**: Memperkecil ukuran judul (`h1`) pada halaman detail berita menjadi lebih proporsional (`text-3xl` hingga `text-5xl`) untuk meningkatkan kenyamanan membaca (readability).
- **UI/UX**: Merombak tampilan Beranda dengan desain *Magazine-Split* (1 Headline utama dan 4 sub-berita di sampingnya) untuk meminimalisir penumpukan elemen visual.
- **UI/UX**: Memperbarui desain *card* pada seksi "Berita Terpopuler" untuk menampilkan *thumbnail* besar (*aspect-video*) dan angka urutan bergaya *glassmorphism*.
- **UI/UX**: Menyeragamkan identitas visual jumlah *views* pada Berita Terpopuler dengan menggunakan ikon mata (`fa-eye`) dan warna oranye terang (`text-orange-600`) agar selaras dengan desain *widget* di halaman detail.
- **UI/UX**: Menyeragamkan seluruh desain *Header* halaman dalam (Indeks Kategori, Detail Kategori, Hasil Pencarian, dll) dengan struktur rata kiri dan aksen garis biru yang seragam dengan Beranda.
- **UI/UX**: Merombak komponen navigasi *Pagination* menjadi gaya *Clean Corporate Flat* tanpa efek layang berlebih agar sejalan dengan identitas visual korporat.
- **UI/UX**: Memastikan elemen struktur *Footer* secara konsisten menerapkan perataan kiri di semua dimensi layar (terkecuali elemen teks *Copyright* pada *mobile*).
- **System**: Menaikkan batas paginasi baris dari 10 menjadi 12 *post* per halaman agar tampilan katalog 3-kolom, 2-kolom, maupun 1-kolom selalu proporsional dan tidak berlubang.
- **System**: Mengubah fungsi `getPopularPosts` di `PostModel` untuk memiliki *fallback* data sekunder dari kolom *views* lokal apabila API Google Analytics gagal mengembalikan data atau artikel tidak ditemukan (meningkatkan stabilitas *Production*).
- **System**: Menambahkan mekanisme *buffering* pada permintaan API Google Analytics untuk Berita Terpopuler (`$limit + 5`) guna mencegah berkurangnya jumlah berita akibat ketidakcocokan data di *database*.
- **System**: Membuka blokir pada kolom `views` di `allowedFields` milik `PostModel` agar nilai popularitas simulasi dari seeder dapat tersimpan secara lokal.
- **Performance**: Menurunkan batas kompresi ukuran gambar dari 300KB ke 100KB di `image_helper.php` untuk menekan beban jaringan dan memperbaiki LCP pada audit Lighthouse.
- **Performance**: Menambahkan `fetchpriority="high"` pada gambar utama, serta `loading="lazy"` dengan atribut `width` dan `height` pada logo dan *thumbnail* untuk mencegah *Cumulative Layout Shift* (CLS).
- **Accessibility**: Memperbarui atribut ARIA pada *navbar* (pencarian, menu) dan kontras warna pada *footer* untuk mencapai skor aksesibilitas Lighthouse 96+.
- **Server/Deployment**: Mengubah struktur deployment production Hostinger: folder `v1` kini berupa *symlink* ke `new-humas-sinjai/public` sehingga perubahan frontend (CSS/JS/Views) aktif lewat GitHub Webhook tanpa *upload* FTP manual.

## [2026-08-07]

### Fixed
- **GeminiService**: Ganti `getenv('GEMINI_API_KEY')` ke `env('GEMINI_API_KEY')` agar API key terbaca dengan benar di production (CI4 menggunakan helper `env()`, bukan PHP native `getenv()`).
- **GeminiService**: Update `GEMINI_API_KEY` dengan key baru yang valid.
- **GeminiService**: Perbaiki fallback tag hardcoded dari tag generik menjadi 10 tag kontekstual Sinjai (`Sinjai`, `Berita Sinjai`, `Kabupaten Sinjai`, dll.).
- **GeminiService**: Refactor dari 2 model hardcoded (`PRIMARY_MODEL` + `FALLBACK_MODEL`) ke array `MODEL_CHAIN` yang berpindah ke model berikutnya saat gagal. Chain: `gemini-3.6-flash` → `gemini-3.5-flash` → `gemini-2.5-flash` → `gemini-2.5-flash-lite` → `gemini-2.0-flash` → hardcoded fallback.
- **PostModel**: Perbaiki algoritma berita terkait (Phase 3 FULLTEXT) yang selalu fallback ke "berita terbaru" karena `NATURAL LANGUAGE MODE` MySQL mengabaikan kata yang muncul di >50% dokumen. Ganti ke `BOOLEAN MODE` dengan logika OR dan tambahkan `try-catch` agar turun ke Phase 4 jika index FULLTEXT belum ada.

### Changed
- **.gitignore**: Tambahkan `FTP.md` agar file konfigurasi FTP tidak ter-commit ke repository.
- **Admin/Posts (new & edit)**: Reset daftar tag sebelum mengisi hasil saran Gemini, agar tag lama tidak tertumpuk dengan tag baru dari API.
