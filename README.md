# Website Profil Desa Warurejo

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Tailwind-4.1-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/Alpine.js-3.15-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white" alt="Alpine.js">
  <img src="https://img.shields.io/badge/Vite-7.0-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite 7">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Status-Production%20Ready-success?style=flat-square" alt="Status">
  <img src="https://img.shields.io/badge/Tests-495%20Passed-brightgreen?style=flat-square" alt="Tests">
  <img src="https://img.shields.io/badge/Assertions-1257-brightgreen?style=flat-square" alt="Assertions">
  <img src="https://img.shields.io/badge/Test%20Files-40-brightgreen?style=flat-square" alt="Test Files">
  <img src="https://img.shields.io/badge/Security-Hardened-blue?style=flat-square" alt="Security">
  <img src="https://img.shields.io/badge/Architecture-Repository%20%2B%20Service-informational?style=flat-square" alt="Architecture">
  <img src="https://img.shields.io/badge/API-REST%20v1-orange?style=flat-square" alt="API">
</p>

> Website profil desa modern berbasis web dengan arsitektur enterprise-level (Repository + Service Pattern), dirancang khusus untuk digitalisasi tata kelola informasi publik Desa Warurejo, Kecamatan Balerejo, Kabupaten Madiun. Sistem mencakup manajemen konten terintegrasi, galeri dokumentasi kegiatan, transparansi publikasi berkas anggaran, forum pengaduan dan aspirasi masyarakat, analitik statistik pengunjung, serta penjadwalan penerbitan konten otomatis.

---

## Daftar Isi

- [Tentang Proyek](#tentang-proyek)
  - [Latar Belakang dan Tujuan](#latar-belakang-dan-tujuan)
  - [Keunggulan Arsitektur](#keunggulan-arsitektur)
- [Dokumentasi Visual (Screenshots)](#dokumentasi-visual-screenshots)
  - [Halaman Publik](#halaman-publik)
  - [Panel Administrasi](#panel-administrasi)
- [Fitur Utama Sistem](#fitur-utama-sistem)
  - [Portal Informasi Publik](#portal-informasi-publik)
  - [Panel Administrasi (CMS)](#panel-administrasi-cms)
  - [Sistem Penjadwalan Konten Otomatis](#sistem-penjadwalan-konten-otomatis)
  - [Sistem Analitik Pengunjung](#sistem-analitik-pengunjung)
- [Spesifikasi Teknologi](#spesifikasi-teknologi)
- [Arsitektur Perangkat Lunak](#arsitektur-perangkat-lunak)
  - [Penerapan Repository + Service Pattern](#penerapan-repository--service-pattern)
  - [Alur Eksekusi Data](#alur-eksekusi-data)
  - [Struktur Direktori Proyek](#struktur-direktori-proyek)
- [Struktur Basis Data dan Model](#struktur-basis-data-dan-model)
  - [Daftar Entitas dan Relasi](#daftar-entitas-dan-relasi)
- [Panduan Instalasi dan Menjalankan Sistem](#panduan-instalasi-dan-menjalankan-sistem)
  - [Kebutuhan Perangkat Lunak](#kebutuhan-perangkat-lunak)
  - [Langkah Instalasi Mandiri](#langkah-instalasi-mandiri)
  - [Penjelasan Data Seeder](#penjelasan-data-seeder)
  - [Kredensial Bawaan Administrator](#kredensial-bawaan-administrator)
- [Konfigurasi Lingkungan (.env)](#konfigurasi-lingkungan-env)
- [Perintah Pengembangan dan Operasional](#perintah-pengembangan-dan-operasional)
  - [Server Pengembangan](#server-pengembangan)
  - [Standardisasi Kode](#standardisasi-kode)
  - [Manajemen Cache](#manajemen-cache)
- [Pengujian Kualitas dan Otomasi Pengujian](#pengujian-kualitas-dan-otomasi-pengujian)
  - [Ringkasan Statistik Pengujian](#ringkasan-statistik-pengujian)
  - [Infrastruktur dan Struktur Pengujian](#infrastruktur-dan-struktur-pengujian)
  - [Menjalankan Test Suite](#menjalankan-test-suite)
- [Dokumentasi REST API v1](#dokumentasi-rest-api-v1)
  - [Arsitektur dan Autentikasi API](#arsitektur-dan-autentikasi-api)
  - [Daftar Endpoint API](#daftar-endpoint-api)
  - [Dokumentasi Interaktif Swagger](#dokumentasi-interaktif-swagger)
- [Aspek Keamanan Sistem](#aspek-keamanan-sistem)
- [Optimasi Performa](#optimasi-performa)
- [Panduan Penerapan ke Server Produksi](#panduan-penerapan-ke-server-produksi)
  - [Penyusunan Server (VPS / Linux Ubuntu)](#penyusunan-server-vps--linux-ubuntu)
  - [Konfigurasi Web Server Nginx](#konfigurasi-web-server-nginx)
  - [Konfigurasi Supervisor untuk Queue Worker](#konfigurasi-supervisor-untuk-queue-worker)
  - [Konfigurasi Cron Job untuk Scheduler](#konfigurasi-cron-job-untuk-scheduler)
  - [Checklist Rilis Produksi](#checklist-rilis-produksi)
- [Pemecahan Masalah (Troubleshooting)](#pemecahan-masalah-troubleshooting)
- [Informasi Pengembang dan Skripsi](#informasi-pengembang-dan-skripsi)
- [Lisensi](#lisensi)

---

## Tentang Proyek

Website Profil Desa Warurejo merupakan platform web terpadu yang dikembangkan sebagai wujud digitalisasi pelayanan dan keterbukaan informasi publik tingkat desa. Sistem ini ditujukan untuk menjembatani komunikasi antara Pemerintah Desa Warurejo dan masyarakat luas, mempromosikan potensi lokal desa secara transparan, serta memudahkan administrasi publikasi konten desa.

### Latar Belakang dan Tujuan

Desa Warurejo yang berlokasi di Kecamatan Balerejo, Kabupaten Madiun, memiliki kekayaan potensi di sektor pertanian, industri rumahan, serta kearifan lokal yang perlu dipublikasikan secara luas dan terstruktur. Melalui platform ini, dicapai beberapa tujuan utama:
1. **Penyebaran Informasi Real-Time:** Memudahkan masyarakat memperoleh berita, pengumuman, dan agenda pembangunan desa terbaru tanpa batasan jarak dan waktu.
2. **Keterbukaan Anggaran & Regulasi:** Menyediakan kanal resmi bagi masyarakat untuk meninjau dan mengunduh berkas APBDes, RPJMDes, dan RKPDes.
3. **Pemberdayaan Potensi Unggulan:** Menampilkan direktori potensi desa secara interaktif dengan tautan langsung ke kontak WhatsApp perajin/pengelola.
4. **Kanal Pengaduan & Aspirasi yang Transparan:** Memberikan wadah aman bagi warga untuk mengajukan aduan atau saran serta memantau status tindak lanjut aparat desa dengan tetap menjaga privasi nama pelapor.
5. **Data Analytics:** Memberikan visualisasi statistik kunjungan bagi jajaran perangkat desa untuk memahami interaksi dan minat publik terhadap program-program desa.

### Keunggulan Arsitektur

Aplikasi dibangun dengan standar rekayasa perangkat lunak modern:
- **Repository + Service Pattern:** Memisahkan lapisan penyajian (Controllers), logika bisnis dan validasi (Services), serta akses database (Repositories), menghasilkan basis kode yang modular, mudah diuji (*testable*), dan mudah dirawat (*maintainable*).
- **Security-First Approach:** Dilengkapi custom HTML Sanitizer berbasis Purifier, proteksi XSS berlapis, enkripsi token Sanctum, proteksi CSRF, MIME type verification untuk upload, serta Rate Limiting pada form publik dan panel otentikasi.
- **High-Performance Multi-Layer Caching:** Menyimpan hasil kalkulasi query ke dalam cache layer dengan mekanisme pembersihan otomatis (*cache invalidation*) saat data mengalami perubahan.
- **Reliable Task Scheduling:** Menerapkan strategi ganda (Dual-Strategy Scheduler) untuk memastikan konten terjadwal terbit tepat waktu.
- **Test-Driven Reliability:** Dilengkapi dengan 495 metode pengujian otomatis (Unit, Feature, Security, dan API tests) dengan 1257 assertions yang teruji 100% lulus.

---

## Dokumentasi Visual (Screenshots)

Seluruh tangkapan layar antarmuka sistem tersedia pada direktori `public/images/screenshots/`:

### Halaman Publik

#### 1. Halaman Utama (Homepage)
Halaman depan website menampilkan Hero Banner interaktif dengan animasi dynamic background slideshow, sambutan resmi Kepala Desa, sorotan berita terbaru, etalase potensi unggulan, serta cuplikan galeri dokumentasi desa.
![Halaman Utama](public/images/screenshots/homepage.png)

#### 2. Visi dan Misi Desa
Menyajikan arah kebijakan, visi jangka panjang, dan butir-butir misi pembangunan Desa Warurejo secara formal dan terstruktur.
![Visi dan Misi](public/images/screenshots/visi-misi.png)

#### 3. Sejarah Desa
Catatan historis asal-usul penamaan, babad desa, serta lini masa kepemimpinan Desa Warurejo dari masa ke masa.
![Sejarah Desa](public/images/screenshots/sejarah.png)

#### 4. Struktur Organisasi dan Tata Kerja (SOTK)
Bagan hierarki kelembagaan aparatur desa yang memuat nama, foto resmi, jabatan, serta rincian tugas pokok dan fungsi tiap perangkat desa.
![Struktur Organisasi](public/images/screenshots/sotk.png)

#### 5. Portal Berita dan Pengumuman
Daftar artikel berita desa yang dilengkapi fitur pencarian cepat berbasis judul dan konten serta navigasi halaman (pagination).
![Daftar Berita Desa](public/images/screenshots/berita-list.png)

#### 6. Detail Artikel Berita
Tampilan lengkap konten berita yang disanitasi secara aman dari skrip berbahaya, dilengkapi metadata waktu terbit, penulis, view counter, serta tombol berbagi sosial media.
![Detail Berita](public/images/screenshots/berita-detail.png)

#### 7. Direktori Potensi Desa
Katalog potensi ekonomi, pertanian, peternakan, pariwisata, kerajinan, dan UMKM Desa Warurejo yang dapat difilter menurut kategori.
![Potensi Desa](public/images/screenshots/potensi-list.png)

#### 8. Rincian Potensi Unggulan
Halaman spesifik potensi desa yang menyajikan galeri multi-foto resolusi tinggi, deskripsi komoditas/usaha, alamat lokasi, dan tombol terhubung ke WhatsApp pengelola.
![Detail Potensi](public/images/screenshots/potensi-detail.png)

#### 9. Galeri Dokumentasi Kegiatan
Album dokumentasi foto kegiatan masyarakat, pembangunan infrastruktur, seni budaya, dan agenda resmi desa dengan pratinjau responsif.
![Dokumentasi Desa](public/images/screenshots/galeri.png)

#### 10. Peta Wilayah Interaktif
Integrasi Google Maps API yang memetakan batas wilayah administratif, letak kantor desa, serta sarana fasilitas umum Desa Warurejo.
![Peta Desa](public/images/screenshots/peta-desa.png)

#### 11. Publikasi dan Transparansi Dokumen
Pusat pengarsipan dokumen publik (APBDes, RPJMDes, RKPDes) berformat PDF yang dapat dipratinjau atau diunduh secara langsung oleh publik lengkap dengan pencatatan jumlah unduhan.
![Transparansi Dokumen](public/images/screenshots/publikasi.png)

#### 12. Layanan Pengaduan Masyarakat
Formulir aspirasi dan pengaduan daring bagi warga desa, dilengkapi pelacak status aduan (Menunggu Verifikasi, Sedang Diproses, Selesai Ditanggapi) dan sensor otomatis nama pelapor untuk melindungi privasi warga.
![Pengaduan Warga](public/images/screenshots/pengaduan.png)

---

### Panel Administrasi

#### 1. Masuk Panel Admin (Login)
Gerbang otentikasi aman bagi administrator desa dengan proteksi pembatasan percobaan login (Rate Limiting).
![Login Admin](public/images/screenshots/admin-login.png)

#### 2. Dashboard Ringkasan & Analitik
Pusat kendali admin yang menyajikan kartu ringkasan jumlah konten (Berita, Potensi, Galeri, Dokumen, Aduan) dan grafik interaktif pengunjung harian/bulanan menggunakan Chart.js.
![Dashboard Admin](public/images/screenshots/admin-dashboard.png)

#### 3. Manajemen Berita
Tabel inventaris berita desa yang mendukung filter status (Draft, Terjadwal, Terbit), aksi massal (Bulk Delete), dan pencarian artikel.
![Tabel Berita](public/images/screenshots/admin-berita-list.png)

#### 4. Editor Berita Komprehensif
Formulir pembuatan dan penyuntingan berita terintegrasi TinyMCE WYSIWYG editor dengan dukungan upload gambar otomatis, pengaturan status publikasi, dan sanitasi HTML.
![Form Berita](public/images/screenshots/admin-berita-form.png)

#### 5. Manajemen Potensi Desa
Modul pengelolaan potensi desa dengan dukungan multi-upload foto, penentuan kategori usaha, alamat fisik, dan nomor narahubung WhatsApp.
![Tabel Potensi](public/images/screenshots/admin-potensi-list.png)

#### 6. Manajemen Galeri Dokumentasi
Sistem pengelolaan foto album kegiatan dengan kapabilitas upload hingga 10 berkas gambar sekaligus (Bulk Upload) dan kompresi otomatis.
![Tabel Galeri](public/images/screenshots/admin-galeri-list.png)

#### 7. Manajemen Publikasi Dokumen
Pengelolaan berkas transparansi desa (PDF) dengan opsi penetapan kategori, tahun anggaran, dan penjadwalan tanggal rilis berkas ke publik.
![Tabel Publikasi](public/images/screenshots/admin-publikasi-list.png)

#### 8. Manajemen SOTK Aparatur Desa
Pengaturan daftar pejabat desa, penetapan urutan hierarki, unggah pas foto formal, penetapan masa jabatan, dan pengaturan status aktif/non-aktif.
![Tabel SOTK](public/images/screenshots/admin-sotk-list.png)

#### 9. Pengelolaan Aspirasi & Pengaduan Warga
Tabel pemantauan aduan masuk dari warga masyarakat beserta label penanda tingkat status penyelesaian.
![Tabel Pengaduan](public/images/screenshots/admin-pengaduan-list.png)

#### 10. Form Tindak Lanjut & Balasan Aduan
Antarmuka verifikasi aduan warga, penulisan jawaban resmi pemerintah desa, serta lampiran berkas foto bukti penanganan laporan.
![Detail/Balas Pengaduan](public/images/screenshots/admin-pengaduan-detail.png)

#### 11. Profil Administrator & Pengaturan Keamanan
Halaman pembaruan nama pengguna, alamat email resmi, foto profil, dan pembaruan kata sandi akun admin.
![Profil Saya](public/images/screenshots/admin-profile.png)

---

## Fitur Utama Sistem

### Portal Informasi Publik

| Modul Publik | Rincian Fungsionalitas |
|---|---|
| **Beranda (Homepage)** | Dynamic Hero Banner dengan 5 slide rotasi otomatis (Selamat Datang, Berita, Potensi, Galeri, SOTK) dan background berganti dinamis; sambutan Kepala Desa; ringkasan data statistik; cuplikan berita; potensi unggulan; dan footer informatif. |
| **Profil Pemerintahan** | Halaman Visi & Misi, Sejarah Pembentukan Desa, Struktur Organisasi Aparatur Desa hierarkis dari Kepala Desa hingga staf teknis. |
| **Warta & Berita** | Katalog berita desa dengan pagination, pencarian cerdas real-time, view counter otomatis via background queue, status publikasi terverifikasi, dan sanitasi konten. |
| **Potensi Desa** | Direktori 7 sektor: Pertanian, Peternakan, Perikanan, UMKM, Pariwisata, Kerajinan, dan Sektor Lainnya; integrasi galeri multi-foto; tombol tautan langsung ke WhatsApp narahubung. |
| **Galeri Foto** | Pengelompokan album (Kegiatan, Infrastruktur, Seni Budaya, Umum); lightbox zoom viewer; lazy loading berkas media; dan optimasi format WebP. |
| **Peta Wilayah** | Peta interaktif berbasis Google Maps Embed API yang menandai batas dan koordinat penting di Desa Warurejo. |
| **Transparansi Berkas** | Akses unduh arsip berkas PDF publik (APBDes, RPJMDes, RKPDes) dengan filter kategori dan tahun anggaran serta download hit counter. |
| **Layanan Pengaduan** | Form aspirasi daring dengan validasi file lampiran ketat, penyensoran nama otomatis (`S*****o`) demi kerahasiaan identitas pelapor, serta pelacak histori balasan resmi perangkat desa. |
| **SEO & Sitemap** | Optimasi meta tag dinamis (Open Graph, Twitter Card), canonical URL, robots.txt, dan generator sitemap.xml otomatis. |

### Panel Administrasi (CMS)

| Modul Admin | Rincian Fungsionalitas |
|---|---|
| **Dashboard Analitik** | Metrik ringkasan konten, pemantauan trafik pengunjung harian dan tahunan, filter rentang bulan/tahun berbasis AJAX tanpa reload halaman. |
| **CMS Berita** | Siklus lengkap CRUD, editor teks kaya (TinyMCE), manajemen gambar unggulan dengan auto-resize (1200px) dan thumbnail (300px), sanitasi tag HTML berbahaya, serta fitur hapus massal (bulk delete). |
| **CMS Potensi** | CRUD potensi desa, multi-upload foto komoditas, integrasi validasi format nomor WhatsApp internasional, pengaturan urutan prioritas tampil. |
| **CMS Galeri** | Single dan bulk upload (hingga 10 foto sekaligus), auto kompresi rasio 85% dengan Intervention Image 3, serta pengaturan status tampil. |
| **CMS Publikasi** | Unggah berkas dokumen PDF transparansi desa, validasi ukuran maksimum (10 MB), pratinjau dokumen, dan pengaturan waktu rilis. |
| **CMS SOTK** | Pengaturan hierarki aparatur desa (Kepala Desa, Sekretaris Desa, Kepala Urusan, Kepala Seksi, Kepala Dusun, Staf Pendukung), masa bakti, nomor kontak dinas, dan foto profil dinas. |
| **Manajemen Pengaduan** | Verifikasi laporan masuk, sistem penjawaban aduan terintegrasi, unggah foto bukti resolusi penanganan kasus oleh pihak desa. |
| **Profil & Keamanan Admin** | Pengubahan biodata, foto avatar, penggantian kata sandi dengan validasi ketat, serta fitur pemulihan kata sandi. |

### Sistem Penjadwalan Konten Otomatis

Seluruh modul konten (Berita, Potensi, Galeri, Publikasi) menerapkan 3 siklus status publikasi:
1. **Draft:** Konten disimpan di database sebagai arsip internal, belum dapat diakses oleh publik.
2. **Scheduled:** Konten telah disiapkan untuk rilis pada waktu mendatang yang ditentukan oleh administrator.
3. **Published:** Konten telah aktif secara publik dan dapat dilihat oleh masyarakat luas.

Untuk menjamin keandalan penerbitan konten secara otomatis tepat pada tanggal dan jam yang dijadwalkan, sistem mengimplementasikan **Dual-Strategy Scheduler**:
- **Strategi Utama (Cron Job Server):** Perintah Artisan `content:publish-scheduled` dieksekusi setiap menit melalui penjadwal server (`cron`), memeriksa setiap entitas yang waktu rilisnya telah tiba dan mengalihkan statusnya ke `published` di latar belakang.
- **Strategi Cadangan (Middleware Fallback):** Middleware `PublishScheduledContent` secara otomatis memeriksa konten terjadwal saat administrator mengakses panel admin (dengan batasan interval/throttle 60 detik agar tidak membebani server). Hal ini menjamin konten tetap terbit meskipun server hosting mengalami kendala pada cron daemon.

### Tugas Terjadwal (Scheduled Tasks)

Dikonfigurasikan pada berkas `routes/console.php`:

| Command / Closure | Frekuensi | Deskripsi |
|---|---|---|
| `content:publish-scheduled` | Setiap menit (`everyMinute()`) | Memeriksa dan mempublikasikan data Berita, Potensi, Galeri, dan Publikasi yang waktu rilisnya telah tercapai. |
| `VisitorStatisticsService::cleanupOldData(90)` | Setiap hari pukul 06:00 (`dailyAt('06:00')`) | Menghapus log pengunjung mentah yang telah berusia lebih dari 90 hari guna mencegah pembengkakan ukuran database. |
| `VisitorStatisticsService::aggregateYesterdayStats()` | Setiap hari pukul 06:05 (`dailyAt('06:05')`) | Mengagregasi data kunjungan hari kemarin ke dalam tabel `daily_visitor_stats` sebagai arsip ringkasan permanen. |

### Sistem Analitik Pengunjung

- Pencatatan pengunjung unik berdasarkan hash sidik jari perangkat (kombinasi IP Address, User Agent, dan Date dienkripsi dengan algoritma SHA-256).
- Tidak menggunakan cookie pihak ketiga yang intrusif terhadap privasi pengunjung.
- Pengecualian rute otomatis: lalu lintas pada rute panel admin (`/admin/*`), livewire/internal assets, dan panggilan bot tidak dicatat ke metrik pengunjung.
- Visualisasi data kunjungan harian, bulanan, dan tahunan pada Dashboard Admin menggunakan pustaka Chart.js.

---

## Spesifikasi Teknologi

### Komponen Backend

| Komponen | Pustaka / Versi | Peran dalam Sistem |
|---|---|---|
| **Framework** | Laravel 12.x | Kerangka kerja MVC modern berbasis PHP |
| **Bahasa Pemrograman** | PHP 8.2+ | Bahasa pemrograman backend dengan strict typing |
| **Basis Data Utama** | MySQL 8.0+ / MariaDB | Penyimpanan data relasional pada lingkungan produksi |
| **Basis Data Testing** | SQLite (in-memory) | Eksekusi test suite cepat dan independen |
| **Autentikasi API** | Laravel Sanctum 4.2 | Penerbitan token Bearer API untuk integrasi pihak ketiga |
| **Manipulasi Gambar** | Intervention Image 3.11 | Resize otomatis, kompresi kualitas, dan thumbnailing |
| **Pembersih HTML** | Mews Purifier 3.4 (HTMLPurifier) | Sanitasi tag HTML untuk pencegahan serangan XSS |
| **Dokumentasi API** | DarkaOnLine L5-Swagger 9.0 | Generator OpenApi / Swagger UI interaktif |
| **Generator Sitemap** | Spatie Laravel Sitemap | Pembuatan sitemap XML untuk optimasi mesin pencari |

### Komponen Frontend

| Komponen | Pustaka / Versi | Peran dalam Sistem |
|---|---|---|
| **CSS Framework** | Tailwind CSS 4.1 | Utility-first CSS untuk desain antarmuka modern dan responsif |
| **JavaScript Framework** | Alpine.js 3.15 | Kerangka reaktif ringan untuk slider, dropdown, dan modal |
| **Build Tool & Bundler** | Vite 7.0 | Kompilasi aset JavaScript/CSS dengan Hot Module Replacement |
| **Visualisasi Grafik** | Chart.js | Rendering grafik batang dan garis analitik pengunjung |
| **Rich Text Editor** | TinyMCE | Pengolah kata WYSIWYG untuk penulisan artikel berita |
| **HTTP Client** | Axios 1.11 | Komunikasi asinkronus (AJAX) pada modul tertentu |

### Alat Bantu Pengembangan & Pengujian

| Alat Bantu | Versi | Fungsi |
|---|---|---|
| **Test Runner** | PHPUnit 11.5+ | Framework pengujian unit dan fitur bawaan PHP |
| **Parallel Testing** | Brianium ParaTest 7.8 | Eksekusi rangkaian tes secara paralel pada multi-core CPU |
| **Code Formatter** | Laravel Pint 1.24 | Penyelarasan standar penulisan kode sesuai kaidah PSR-12 |
| **Mocking Framework** | Mockery 1.6 | Pembuatan objek tiruan untuk unit testing |
| **Faker Generator** | FakerPHP 1.23 | Pembuatan data uji coba tiruan realistis pada seeder & factories |

---

## Arsitektur Perangkat Lunak

### Penerapan Repository + Service Pattern

Aplikasi memisahkan tanggung jawab kode ke dalam lapisan-lapisan yang terisolasi dengan prinsip **Single Responsibility Principle (SOLID)**:

```
+-------------------------------------------------------------+
|                        HTTP Request                         |
+------------------------------+------------------------------+
                               |
                       +-------v--------+
                       |  Form Request  |  <- Validasi aturan input
                       +-------+--------+
                               |
                       +-------v--------+
                       |   Controller   |  <- Menangani alur HTTP & Response
                       +-------+--------+
                               |
                       +-------v--------+
                       |    Service     |  <- Logika bisnis, sanitasi, caching
                       +-------+--------+
                               |
                       +-------v--------+
                       |   Repository   |  <- Query database, scope, & kontrak
                       +-------+--------+
                               |
                       +-------v--------+
                       | Eloquent Model |  <- Interaksi tabel database
                       +----------------+
```

1. **FormRequest Layer:** Menjamin seluruh data yang dikirimkan oleh pengguna telah memenuhi format, tipe data, batas ukuran, dan ketentuan bisnis sebelum diteruskan.
2. **Controller Layer:** Bertanggung jawab menerima request dari route, memanggil metode service terkait, dan mengembalikan respon berupa tampilan Blade atau format JSON.
3. **Service Layer:** Mengorganisir logika bisnis inti. Di lapisan ini dilakukan pengolahan berkas media, kompresi gambar, sanitasi tag HTML menggunakan `HtmlSanitizerService`, serta manajemen pembacaan dan pembersihan cache aplikasi.
4. **Repository Layer:** Mengisolasi logika query Eloquent dari layer controller atau service. Seluruh query database yang rumit atau berulang dikemas ke dalam metode yang terdefinisi pada kontrak interface (`BaseRepositoryInterface`, `BeritaRepositoryInterface`, dan lainnya).
5. **Eloquent Model:** Memetakan tabel basis data, mendefinisikan relasi antar entitas, tipe casting data, serta scope query global maupun lokal.

### Struktur Direktori Proyek

Berikut struktur direktori utama pada aplikasi:

```
web-profil-warurejo/
|-- app/
|   |-- Console/
|   |   `-- Commands/                    # Artisan console commands kustom
|   |-- Helpers/
|   |   `-- SEOHelper.php                # Utility manipulasi metadata SEO
|   |-- Http/
|   |   |-- Controllers/
|   |   |   |-- Admin/                   # 9 Controller panel admin
|   |   |   |-- Api/V1/                  # 7 Controller REST API versi 1
|   |   |   |-- Public/                  # 7 Controller halaman publik
|   |   |   |-- PublikasiController.php  # Controller publikasi bersama
|   |   |   `-- SitemapController.php    # Controller generator sitemap XML
|   |   |-- Middleware/                  # 7 Middleware kustom
|   |   `-- Requests/                    # Form Requests validasi input
|   |-- Models/                          # 14 Model Eloquent
|   |-- Repositories/                    # 5 Kelas Repository dan Kontrak
|   `-- Services/                        # 8 Kelas Layanan logika bisnis
|-- config/                              # Berkas konfigurasi sistem Laravel
|-- database/
|   |-- factories/                       # 10 Factory data pengujian
|   |-- migrations/                      # 29 Berkas migrasi skema tabel
|   `-- seeders/                         # 9 Seeder data realistis
|-- public/
|   |-- images/                          # Aset visual statis dan tangkapan layar
|   `-- storage/                         # Symlink berkas upload pengguna
|-- resources/
|   |-- css/                             # Konfigurasi Tailwind CSS
|   |-- js/                              # Script Alpine.js dan inisialisasi modul
|   `-- views/                           # Template Blade (Admin & Public)
|-- routes/
|   |-- api.php                          # Rute pendaftaran API
|   |-- api_v1.php                       # Definisi endpoint API v1
|   |-- console.php                      # Definisi Laravel scheduler & cron
|   `-- web.php                          # Rute antarmuka web publik dan admin
`-- tests/
    |-- Feature/                         # 19 Berkas pengujian fitur dan integrasi
    `-- Unit/                            # 21 Berkas pengujian unit terisolasi
```

---

## Struktur Basis Data dan Model

Aplikasi didukung oleh 14 model Eloquent yang merepresentasikan tabel relasional pada basis data:

| Nama Model | Nama Tabel | Deskripsi & Atribut Utama |
|---|---|---|
| `Admin` | `admins` | Kredensial akun pengelola (nama, email, password, avatar, remember_token). |
| `Berita` | `berita` | Publikasi artikel warta (judul, slug, konten, gambar_utama, status, views, published_at). |
| `PotensiDesa` | `potensi_desa` | Entitas komoditas potensi desa (judul, slug, deskripsi, kategori, kontak_wa, lokasi, status, views, urutan). |
| `PotensiDesaFoto` | `potensi_desa_foto` | Relasi One-to-Many foto pendukung potensi desa (potensi_desa_id, foto, caption, urutan). |
| `Galeri` | `galeri` | Dokumentasi kegiatan desa (judul, deskripsi, kategori, status, views, published_at). |
| `GaleriImage` | `galeri_images` | Relasi One-to-Many multi-foto dalam satu pos galeri (galeri_id, image_path, caption). |
| `Publikasi` | `publikasis` | Arsip berkas transparansi desa (judul, kategori, tahun, file_path, views, download_count, status, published_at). |
| `StrukturOrganisasi` | `struktur_organisasi` | Data aparatur desa (nama, jabatan, level, urutan, foto, status_aktif, periode, whatsapp, tugas_pokok). |
| `Pengaduan` | `pengaduan` | Aspirasi masyarakat (nama_pelapor, nomor_wa, judul, isi, lokasi_kejadian, status, lampiran). |
| `PengaduanBalasan` | `pengaduan_balasan` | Relasi One-to-Many balasan resmi admin atas aduan (pengaduan_id, admin_id, isi, lampiran). |
| `ProfilDesa` | `profil_desa` | Konfigurasi profil umum (nama_desa, visi, misi, sejarah, peta_embed, alamat, kontak). |
| `Visitor` | `visitors` | Log kunjungan mentah perangkat unik (ip_hash, user_agent, visited_date, path). |
| `DailyVisitorStat` | `daily_visitor_stats` | Rekapitulasi agregasi statistik pengunjung harian (date, unique_visitors, page_views). |
| `User` | `users` | Entitas pengguna standar bawaan Laravel. |

---

## Panduan Instalasi dan Menjalankan Sistem

### Kebutuhan Perangkat Lunak

Sebelum melakukan instalasi, pastikan lingkungan pengembangan telah memenuhi spesifikasi berikut:
- **PHP:** Versi 8.2 atau lebih baru (dengan ekstensi: `pdo`, `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd` atau `imagick`).
- **Composer:** Versi 2.x.
- **Node.js:** Versi 20.x atau lebih baru (disertai NPM).
- **Database Server:** MySQL 8.0+, MariaDB 10.4+, atau SQLite 3.35+.
- **Web Server:** Nginx atau Apache (opsional untuk lokal, dapat menggunakan `php artisan serve`).

### Langkah Instalasi Mandiri

Ikuti langkah demi langkah di bawah ini untuk memasang proyek di lingkungan lokal:

#### 1. Salin Repositori (Clone Repository)
```bash
git clone https://github.com/Just-Fajar/web-profil-warurejo.git
cd web-profil-warurejo
```

#### 2. Pasang Dependensi PHP dan Node.js
```bash
composer install
npm install
```

#### 3. Salin dan Sesuaikan Berkas Konfigurasi Lingkungan
```bash
cp .env.example .env
php artisan key:generate
```

Buka berkas `.env` dengan teks editor pilihan, lalu sesuaikan koneksi database lokal:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warurejo
DB_USERNAME=root
DB_PASSWORD=
```
*Pastikan database dengan nama `warurejo` telah dibuat di MySQL lokal Anda.*

#### 4. Jalankan Migrasi dan Seeding Basis Data
```bash
php artisan migrate
php artisan db:seed
```

#### 5. Buat Tautan Penyimpanan Media (Storage Symlink)
```bash
php artisan storage:link
```

#### 6. Kompilasi Aset Frontend
```bash
npm run build
```

#### 7. Jalankan Server Aplikasi
Jalankan server aplikasi Laravel:
```bash
php artisan serve
```
Buka browser pada alamat: `http://127.0.0.1:8000`

---

### Penjelasan Data Seeder

Aplikasi menyediakan seeder komprehensif yang siap pakai untuk menguji seluruh fitur dengan data fiktif yang realistis:

| Nama Seeder | Isi dan Fungsi Data |
|---|---|
| `AdminSeeder` | Mendaftarkan akun administrator utama untuk akses login ke panel admin. |
| `ProfilDesaSeeder` | Mengisi data identitas resmi Desa Warurejo (Visi, Misi, Sejarah, Koordinat Lokasi, Kontak). |
| `StrukturOrganisasiSeeder` | Mengisi struktur organisasi aparatur desa lengkap dari Kepala Desa hingga staf dengan hierarki terurut. |
| `BeritaSeeder` | Mengisi puluhan artikel berita desa dengan variasi status (Published, Draft, Scheduled). |
| `PotensiSeeder` | Mengisi produk dan potensi desa pada 7 kategori usaha lengkap dengan nomor kontak dan multi-foto. |
| `GaleriSeeder` | Mengisi album dokumentasi kegiatan desa pada 4 kategori utama. |
| `PublikasiSeeder` | Mengisi arsip publikasi berkas transparansi desa (APBDes, RPJMDes, RKPDes) berformat PDF. |
| `PengaduanSeeder` | Mengisi contoh laporan aspirasi masyarakat beserta status penanganan dan histori balasan admin. |
| `VisitorDataSeeder` | Mengisi rekaman analitik kunjungan harian selama 1 tahun penuh sehingga grafik trafik pada dashboard langsung terisi interaktif. |

### Kredensial Bawaan Administrator

Setelah menjalankan perintah `php artisan db:seed`, akun berikut siap digunakan untuk masuk ke panel admin:

```
URL Login : http://127.0.0.1:8000/admin/login
Email     : adminwarurejo@gmail.com
Password  : admin123
```

*Catatan: Segera perbarui kata sandi default ini melalui menu Profil Saya setelah berhasil melakukan login pertama.*

---

## Konfigurasi Lingkungan (.env)

Berikut adalah variabel lingkungan utama yang perlu diperhatikan:

```env
# Identitas Aplikasi
APP_NAME="Desa Warurejo"
APP_ENV=local
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
APP_DEBUG=true
APP_URL=http://localhost:8000

# Pengaturan Basis Data
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warurejo
DB_USERNAME=root
DB_PASSWORD=

# Pengaturan Cache (Gunakan redis pada server produksi jika tersedia)
CACHE_STORE=file
CACHE_PROFIL_TTL=86400      # Durasi cache data profil (1 hari)
CACHE_BERITA_TTL=3600       # Durasi cache berita (1 jam)
CACHE_POTENSI_TTL=21600     # Durasi cache potensi (6 jam)
CACHE_GALERI_TTL=10800      # Durasi cache galeri (3 jam)

# Session dan Antrean Tugas
SESSION_DRIVER=database
QUEUE_CONNECTION=database

# Pengaturan Surel (Untuk reset password admin)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="no-reply@warurejo.desa.id"
MAIL_FROM_NAME="${APP_NAME}"
```

---

## Perintah Pengembangan dan Operasional

### Server Pengembangan

Untuk menjalankan seluruh layanan pengembangan (Laravel Web Server, Queue Listener, dan Vite HMR) secara bersamaan dalam satu terminal:
```bash
composer run dev
```

Atau dapat dijalankan secara terpisah pada terminal berbeda:
```bash
# Terminal 1: Server Laravel
php artisan serve

# Terminal 2: Vite Hot Module Replacement
npm run dev

# Terminal 3: Antrean Tugas Latar Belakang (Queue Worker)
php artisan queue:listen
```

### Standardisasi Kode

Proyek menggunakan Laravel Pint untuk memastikan gaya penulisan kode sesuai kaidah standar PSR-12:
```bash
# Periksa kepatuhan kode tanpa melakukan modifikasi
./vendor/bin/pint --test

# Rapikan dan format seluruh kode secara otomatis
./vendor/bin/pint
```

### Manajemen Cache

```bash
# Membersihkan seluruh cache konfigurasi, rute, dan view
php artisan optimize:clear

# Mengompilasi dan mengunci cache untuk performa maksimal di lingkungan produksi
php artisan optimize
```

---

## Pengujian Kualitas dan Otomasi Pengujian

### Ringkasan Statistik Pengujian

Aplikasi telah melalui proses pengujian menyeluruh pada level Unit, Feature, Security, dan API:

```
Hasil Pengujian Terakhir:
  Total Uji Coba  : 495 Methods Passed (0 Failed)
  Total Assertions: 1,257 Assertions
  Berkas Pengujian: 40 Test Files
  Tingkat Kelulusan: 100%
```

### Infrastruktur dan Struktur Pengujian

Struktur berkas pengujian tersusun secara rapi di dalam direktori `tests/`:

```
tests/
|-- TestCase.php                        # Base test class dengan registrasi SQLite driver
|-- Feature/                            # 19 Berkas Pengujian Fitur
|   |-- Admin/                          # 9 Berkas Pengujian Modul Admin
|   |   |-- AuthAdminTest.php           # Autentikasi admin, pembatasan akses guard
|   |   |-- DashboardTest.php           # Akses metrik dashboard, endpoint AJAX grafik
|   |   |-- BeritaCrudTest.php          # CRUD berita, filter status, bulk delete
|   |   |-- PotensiCrudTest.php         # CRUD potensi, multi-upload foto, kategori
|   |   |-- GaleriCrudTest.php          # CRUD galeri, bulk upload 10 gambar
|   |   |-- PublikasiCrudTest.php       # CRUD berkas PDF, kategori dokumen
|   |   |-- PengaduanAdminTest.php      # Verifikasi, respons balasan, upload foto bukti
|   |   |-- StrukturOrganisasiCrudTest.php # Hierarki pengurus SOTK
|   |   `-- AdminProfileTest.php        # Pembaruan profil, kata sandi, avatar
|   |-- Api/V1/                         # 2 Berkas Pengujian REST API
|   |   |-- ApiEndpointsV1Test.php      # Respon seluruh endpoint publik & terproteksi
|   |   `-- ApiPerformanceV1Test.php    # Waktu respon dan validasi rate limiting
|   |-- Security/                       # 1 Berkas Pengujian Keamanan
|   |   `-- SecurityHardeningTest.php   # Security headers, CSP nonces, sensor privasi
|   |-- HomePageTest.php                # Pemuatan halaman utama, slider, komponen
|   |-- BeritaPageTest.php              # Halaman indeks berita, detail, penambahan views
|   |-- GaleriPageTest.php              # Halaman galeri publik, filter kategori
|   |-- PotensiPageTest.php             # Halaman katalog potensi, nomor WhatsApp
|   |-- PengaduanPublikTest.php         # Pengiriman aduan warga, sensor nama pelapor
|   `-- PublicPagesTest.php             # Aksesibilitas seluruh halaman publik, 404 handler
`-- Unit/                               # 21 Berkas Pengujian Unit
    |-- Models/                         # 10 Berkas Pengujian Model Eloquent
    |   |-- AdminModelTest.php
    |   |-- BeritaModelTest.php
    |   |-- GaleriModelTest.php
    |   |-- PublikasiModelTest.php
    |   |-- PengaduanModelTest.php
    |   |-- PengaduanBalasanModelTest.php
    |   |-- ProfilDesaModelTest.php
    |   |-- StrukturOrganisasiModelTest.php
    |   |-- VisitorModelTest.php
    |   `-- DailyVisitorStatModelTest.php
    |-- Services/                       # 8 Berkas Pengujian Service Layer
    |   |-- BeritaServiceTest.php
    |   |-- GaleriServiceTest.php
    |   |-- PotensiDesaServiceTest.php
    |   |-- StrukturOrganisasiServiceTest.php
    |   |-- HtmlSanitizerServiceTest.php
    |   |-- ImageUploadServiceTest.php
    |   |-- ImageCompressionServiceTest.php
    |   `-- VisitorStatisticsServiceTest.php
    `-- Middleware/                     # 2 Berkas Pengujian Middleware
        |-- PublishScheduledContentTest.php # Logika auto-publish terjadwal dan throttle
        `-- TrackVisitorTest.php        # Pencatatan pengunjung dan pengecualian rute
```

### Menjalankan Test Suite

```bash
# Menjalankan seluruh rangkaian tes
php artisan test

# Menjalankan tes secara paralel (lebih cepat di multi-core)
php artisan test --parallel

# Menjalankan kelompok suite tertentu saja
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Menjalankan berkas pengujian spesifik
php artisan test tests/Unit/Services/HtmlSanitizerServiceTest.php

# Menjalankan satu metode pengujian spesifik
php artisan test --filter test_sanitizer_removes_dangerous_script_tags
```

---

## Dokumentasi REST API v1

Aplikasi menyediakan antarmuka Application Programming Interface (REST API) versi 1 yang siap diintegrasikan dengan aplikasi mobile atau sistem eksternal.

### Arsitektur dan Autentikasi API

- **Base URL:** `/api/v1`
- **Format Pertukaran Data:** JSON (`Content-Type: application/json`, `Accept: application/json`)
- **Autentikasi Token:** Laravel Sanctum via Header `Authorization: Bearer <token>`
- **Rate Limiting:** Dibatasi 60 request per menit per alamat IP untuk mencegah serangan Denial-of-Service.

### Daftar Endpoint API

#### Endpoint Publik (Tanpa Autentikasi)

| HTTP Method | Endpoint | Deskripsi Fungsi |
|---|---|---|
| `POST` | `/api/v1/login` | Melakukan otentikasi admin untuk mendapatkan token Bearer |
| `GET` | `/api/v1/berita` | Mendapatkan daftar berita terbit (mendukung pagination & search) |
| `GET` | `/api/v1/berita/latest` | Mendapatkan 5 berita terbaru yang telah dipublikasikan |
| `GET` | `/api/v1/berita/popular` | Mendapatkan artikel berita dengan jumlah pembaca terbanyak |
| `GET` | `/api/v1/berita/{slug}` | Menampilkan isi lengkap berita berdasarkan parameter slug |
| `GET` | `/api/v1/potensi` | Mendapatkan katalog potensi desa (mendukung filter kategori) |
| `GET` | `/api/v1/potensi/featured` | Mendapatkan daftar potensi unggulan desa |
| `GET` | `/api/v1/potensi/{slug}` | Menampilkan detail spesifikasi potensi desa dan galeri fotonya |
| `GET` | `/api/v1/galeri` | Mendapatkan koleksi dokumentasi foto kegiatan |
| `GET` | `/api/v1/galeri/latest` | Mendapatkan album dokumentasi kegiatan terkini |
| `GET` | `/api/v1/galeri/categories`| Mendapatkan daftar kategori galeri yang tersedia |
| `GET` | `/api/v1/galeri/{id}` | Menampilkan detail satu pos galeri dan seluruh foto di dalamnya |
| `GET` | `/api/v1/profil` | Mengambil data umum profil Desa Warurejo (Visi, Misi, Sejarah) |
| `GET` | `/api/v1/statistik/summary`| Mengambil ringkasan data statistik jumlah konten dan pengunjung |
| `GET` | `/api/v1/publikasi` | Mengambil daftar berkas transparansi desa yang telah terbit |
| `GET` | `/api/v1/publikasi/categories`| Mengambil daftar kategori dokumen publikasi |
| `GET` | `/api/v1/publikasi/years` | Mengambil daftar tahun anggaran yang tersedia |
| `GET` | `/api/v1/publikasi/{id}` | Menampilkan metadata dokumen publikasi |
| `GET` | `/api/v1/publikasi/{id}/download` | Mengunduh file PDF fisik dokumen publikasi |

#### Endpoint Terproteksi (Wajib Bearer Token)

| HTTP Method | Endpoint | Deskripsi Fungsi |
|---|---|---|
| `POST` | `/api/v1/logout` | Mencabut (revoke) token akses yang sedang aktif |
| `POST` | `/api/v1/logout-all` | Mencabut seluruh token akses pengguna pada semua perangkat |
| `GET` | `/api/v1/me` | Menampilkan biodata profil administrator yang sedang login |
| `GET` | `/api/v1/tokens` | Menampilkan daftar token aktif yang dimiliki pengguna |

### Dokumentasi Interaktif Swagger

Spesifikasi OpenAPI / Swagger tersedia secara interaktif pada:
```
http://localhost:8000/api/documentation
```
Untuk memperbarui berkas spesifikasi Swagger setelah melakukan perubahan anotasi controller:
```bash
php artisan l5-swagger:generate
```

---

## Aspek Keamanan Sistem

Sistem menerapkan prinsip *Defense in Depth* untuk menangkal berbagai vektor serangan siber umum:

1. **Custom HTML Sanitizer:**
   Menggunakan `HtmlSanitizerService` berbasis library HTMLPurifier untuk membersihkan seluruh konten teks kaya dari TinyMCE sebelum disimpan ke database. Tag berbahaya seperti `<script>`, `<iframe>`, `<object>`, `<embed>`, atribut *inline event handler* (`onload`, `onclick`, `onerror`), dan protokol berbahaya (`javascript:`, `data:`) dibersihkan secara mutlak.
2. **Perlindungan Cross-Site Scripting (XSS):**
   Penyajian data pada Blade template menggunakan escaping bawaan `{{ }}`. Konten HTML yang telah lolos sanitasi ditampilkan secara aman menggunakan direct directive setelah verifikasi sanitasi.
3. **Perlindungan Cross-Site Request Forgery (CSRF):**
   Seluruh formulir HTTP POST, PUT, dan DELETE dilindungi token CSRF acak yang diverifikasi oleh middleware Laravel.
4. **Pencegahan SQL Injection:**
   Interaksi database sepenuhnya memanfaatkan Eloquent ORM dan Query Builder yang menggunakan teknik parameterized queries (prepared statements).
5. **Sensor Privasi Identitas Pelapor (Data Privacy):**
   Nama warga yang mengajukan pengaduan pada modul publik disensor secara otomatis (misalnya `Budi Santoso` menjadi `B*** S******`) guna menjaga kerahasiaan identitas pelapor dari publik.
6. **Validasi Berkas Unggahan Ketat:**
   Pemeriksaan ekstensi berkas, verifikasi MIME type, dan pembatasan kapasitas maksimal (2 MB untuk foto, 10 MB untuk dokumen PDF). Penamaan berkas diacak secara kriptografis (*hash unique name*) untuk mencegah overwrite dan path traversal.
7. **Rate Limiting Berlapis:**
   - Pembatasan login admin: Maksimal 5 percobaan gagal per menit per IP untuk menangkal serangan brute-force.
   - Pembatasan formulir publik: Maksimal pengiriman pengaduan untuk mencegah spamming.
   - Pembatasan API v1: Maksimal 60 request per menit.
8. **Security Response Headers:**
   Middleware kustom menyisipkan header keamanan standar industri pada setiap respon HTTP:
   - `X-Content-Type-Options: nosniff`
   - `X-Frame-Options: SAMEORIGIN`
   - `X-XSS-Protection: 1; mode=block`
   - `Referrer-Policy: strict-origin-when-cross-origin`
   - `Content-Security-Policy` dengan dukungan nonce untuk skrip tepercaya.

---

## Optimasi Performa

Untuk memastikan waktu respon halaman yang cepat bagi masyarakat di wilayah pedesaan dengan keterbatasan kecepatan internet:

1. **Multi-Layer Data Caching:**
   Query data statis atau data yang jarang berubah disimpan pada sistem cache dengan durasi TTL terukur:
   - Profil Umum Desa: 24 jam (86.400 detik)
   - Berita Terkini & Populer: 1 jam (3.600 detik)
   - Potensi Unggulan Desa: 6 jam (21.600 detik)
   - Album Galeri Foto: 3 jam (10.800 detik)
2. **Auto Cache Invalidation:**
   Setiap kali administrator melakukan penambahan, pengubahan, atau penghapusan data pada modul terkait, *event hook* pada Service Layer secara otomatis memicu pembersihan (*cache flush*) kunci yang bersangkutan agar data publik langsung sinkron.
3. **Optimasi Berkas Gambar:**
   Menggunakan pustaka Intervention Image 3:
   - Gambar berukuran besar di-resize secara proporsional ke dimensi maksimal 1200px.
   - Dihasilkan versi thumbnail 300px untuk kartu daftar berita/potensi guna menghemat bandwidth.
   - Kompresi kualitas gambar pada rasio efisien 85%.
   - Penambahan atribut `loading="lazy"` pada elemen `<img>` HTML5.
4. **Indeksasi Basis Data:**
   Menambahkan composite indexes pada kolom-kolom yang menjadi target filter rutin (`status`, `slug`, `published_at`, `kategori`, `created_at`).
5. **Pencegahan Masalah N+1 Query:**
   Pengambilan data relasional dilakukan menggunakan teknik Eager Loading (`with(['images', 'balasan'])`).
6. **Vite Minification & Asset Splitting:**
   Kompilasi CSS dan JS dipadatkan (*minified*) dan dipecah ke dalam chunk modular sehingga peramban hanya mengunduh skrip yang diperlukan pada halaman aktif.

---

## Panduan Penerapan ke Server Produksi

Berikut adalah panduan standar penyusunan lingkungan produksi pada server VPS berbasis Linux Ubuntu (22.04 LTS / 24.04 LTS):

### Penyusunan Server (VPS / Linux Ubuntu)

#### 1. Salin Proyek dan Pasang Dependensi
```bash
cd /var/www
git clone https://github.com/Just-Fajar/web-profil-warurejo.git
cd web-profil-warurejo

# Pasang dependensi PHP tanpa paket pengembangan
composer install --no-dev --optimize-autoloader

# Pasang dependensi dan bangun aset frontend
npm install
npm run build
```

#### 2. Konfigurasi Berkas Environment Produksi
```bash
cp .env.example .env
php artisan key:generate
```
Sesuaikan berkas `.env` untuk mode produksi:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://warurejo.desa.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=warurejo_prod
DB_USERNAME=warurejo_user
DB_PASSWORD=PasswordKuatDanAman123!
```

#### 3. Migrasi Database dan Symlink Storage
```bash
php artisan migrate --force
php artisan storage:link
```

#### 4. Pengaturan Izin Direktori (Permissions)
```bash
sudo chown -R www-data:www-data /var/www/web-profil-warurejo/storage
sudo chown -R www-data:www-data /var/www/web-profil-warurejo/bootstrap/cache
sudo chmod -R 775 /var/www/web-profil-warurejo/storage
sudo chmod -R 775 /var/www/web-profil-warurejo/bootstrap/cache
```

#### 5. Kunci Cache Konfigurasi dan Rute
```bash
php artisan optimize
```

---

### Konfigurasi Web Server Nginx

Buat berkas konfigurasi virtual host di `/etc/nginx/sites-available/warurejo.desa.id`:

```nginx
server {
    listen 80;
    server_name warurejo.desa.id www.warurejo.desa.id;
    root /var/www/web-profil-warurejo/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php index.html;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan konfigurasi dan reload web server:
```bash
sudo ln -s /etc/nginx/sites-available/warurejo.desa.id /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

Pasang sertifikat SSL gratis menggunakan Certbot Let's Encrypt:
```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d warurejo.desa.id -d www.warurejo.desa.id
```

---

### Konfigurasi Supervisor untuk Queue Worker

Aplikasi menggunakan antrean tugas (*queue*) untuk operasi asinkronus (seperti kalkulasi views dan pengiriman surel). Gunakan Supervisor agar antrean berjalan terus-menerus:

Buat berkas `/etc/supervisor/conf.d/warurejo-worker.conf`:

```ini
[program:warurejo-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/web-profil-warurejo/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/web-profil-warurejo/storage/logs/worker.log
stopwaitsecs=3600
```

Jalankan Supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start warurejo-worker:*
```

---

### Konfigurasi Cron Job untuk Scheduler

Buka konfigurasi crontab sistem:
```bash
sudo crontab -u www-data -e
```

Tambahkan baris berikut di bagian akhir berkas:
```cron
* * * * * cd /var/www/web-profil-warurejo && php artisan schedule:run >> /dev/null 2>&1
```

---

### Checklist Rilis Produksi

Sebelum meresmikan website ke publik, pastikan checklist berikut terpenuhi:
- [ ] Parameter `APP_ENV` bernilai `production` dan `APP_DEBUG` bernilai `false`.
- [ ] Kunci enkripsi aplikasi `APP_KEY` telah digenerate baru.
- [ ] Kata sandi default akun administrator telah diubah dengan kombinasi kuat.
- [ ] Symlink storage telah terbentuk dan berkas media dapat diakses.
- [ ] Direktori `storage` dan `bootstrap/cache` memiliki permission `775` dan dimiliki oleh `www-data`.
- [ ] Perintah `php artisan optimize` telah dijalankan.
- [ ] Cron job untuk Laravel Scheduler telah terdaftar di crontab.
- [ ] Supervisor untuk Queue Worker telah aktif.
- [ ] Sertifikat SSL (HTTPS) telah terpasang dan valid.

---

## Pemecahan Masalah (Troubleshooting)

| Gejala Masalah | Kemungkinan Penyebab | Langkah Penyelesaian |
|---|---|---|
| **Gambar tidak muncul (404 Not Found)** | Symlink direktori storage belum dibuat atau link terputus. | Jalankan perintah `php artisan storage:link`. Pastikan direktori target `storage/app/public` memiliki permission yang tepat. |
| **Error 500 saat memuat halaman** | Kunci aplikasi belum diset, cache konfigurasi usang, atau izin berkas salah. | Jalankan `php artisan key:generate`, lalu `php artisan optimize:clear`. Cek catatan log error pada berkas `storage/logs/laravel.log`. |
| **Izin Akses Ditolak (Permission Denied)** | Hak kepemilikan folder `storage` atau `bootstrap/cache` belum diatur. | Jalankan: `sudo chown -R www-data:www-data storage bootstrap/cache` dan `sudo chmod -R 775 storage bootstrap/cache`. |
| **Konten terjadwal tidak terbit otomatis** | Cron job server belum diaktifkan atau daemon cron mati. | Pastikan perintah `php artisan schedule:run` terdaftar di crontab pengguna. Alternatifnya, akses dashboard admin untuk memicu auto-publish via fallback middleware. |
| **Perubahan gaya tampilan CSS tidak terlihat** | Browser menyimpan cache aset lama atau berkas Vite belum dikompilasi. | Lakukan hard refresh browser (`Ctrl + F5`), dan pastikan telah menjalankan perintah `npm run build` setelah mengubah file CSS/Blade. |
| **Koneksi Database Gagal (SQLSTATE[HY000])** | Layanan MySQL belum berjalan atau kredensial pada `.env` salah. | Pastikan server database aktif (`sudo systemctl status mysql`) dan uji kecocokan username, password, serta nama database pada file `.env`. |

---

## Informasi Pengembang dan Skripsi

Proyek ini dikembangkan oleh:

- **Nama Pengembang:** Muhammad Fajar (Just Fajar)
- **Fokus Keahlian:** Full-Stack Web Development & Software Architecture
- **GitHub:** [https://github.com/Just-Fajar](https://github.com/Just-Fajar)
- **Kontak Surel:** [muhammadfajar.a123@gmail.com](mailto:muhammadfajar.a123@gmail.com)
- **Institusi:** Program Sarjana Teknik Informatika / Ilmu Komputer (Tugas Akhir / Skripsi)
- **Lokasi Penelitian:** Desa Warurejo, Kecamatan Balerejo, Kabupaten Madiun, Jawa Timur

---

## Lisensi

Proyek Website Profil Desa Warurejo didistribusikan di bawah ketentuan lisensi terbuka **MIT License**.

```
MIT License

Copyright (c) 2025-2026 Just Fajar

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```
