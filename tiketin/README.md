# TIKETIN — Online Ticket Booking & Management System (CodeIgniter 4)

**TIKETIN** adalah platform pemesanan dan pengelolaan tiket acara berbasis web menggunakan **CodeIgniter 4.7.6** dan **Bootstrap 5.3.3** yang dikembangkan sesuai dokumen [PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf](../PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf). Implementasi pada tahap ini memfokuskan pembangunan **Landing Page**, halaman pendukung katalog acara, detail acara, serta autentikasi melalui arsitektur **Routing, Controller, Service Layer, dan View**.

## Gambaran Proyek

Pemesanan tiket konvensional memiliki kendala transaksi manual, keterbatasan informasi ketersediaan tiket, kesulitan pengelolaan data pemesanan, serta validasi tiket yang memakan waktu. **TIKETIN** hadir dengan:
- **Customer Portal**: Pencarian acara, pemilihan kategori tiket (*Early Bird*, *Regular*, *VIP*), pemantauan stok real-time, simulasi pemesanan & kalkulasi total otomatis, serta konsep penerbitan E-Ticket PDF dengan QR Code token acak unik.
- **Management Portal & RBAC**: Pemetaan 4 peran (*Super Admin*, *Event Organizer*, *Ticket Officer*, *Customer*) untuk pengelolaan acara, kuota, transaksi pembayaran, pemindaian QR Code saat check-in, dan laporan penjualan/kehadiran.

## Daftar Isi

- [Fitur Utama & Pemetaan PRD](#fitur-utama--pemetaan-prd)
- [Teknologi & Design System](#teknologi--design-system)
- [Arsitektur, Routing, Controller, Service & View](#arsitektur-routing-controller-service--view)
- [Fitur dan Tampilan](#fitur-dan-tampilan)
- [Aturan Bisnis & Keamanan](#aturan-bisnis--keamanan)
- [Pengujian](#pengujian)
- [Instalasi dan Menjalankan](#instalasi-dan-menjalankan)
- [Struktur Proyek](#struktur-proyek)
- [Batasan](#batasan)

## Fitur Utama & Pemetaan PRD

| Area | Fitur yang Diimplementasikan | Kesesuaian PRD |
| --- | --- | --- |
| **Header & Navigasi** | Brand mark TIKETIN, tautan Beranda, Kategori, Jelajah Acara, Cara Kerja, Fitur & Role, serta CTA **Masuk** (`/login`) dan **Daftar Akun** (`/register`) | Bagian 9.2, 10.1 |
| **Hero & Pencarian Acara** | Headline nilai utama TIKETIN, form pencarian kata kunci & kategori (`FR-017`), indikator KPI (`100%` akurasi stok, `≤ 1 menit` terbit e-ticket, `≤ 3 detik` validasi QR, `≥ 99%` uptime), serta mockup *Digital Pass E-Ticket* dengan QR Code | Bagian 1.4, 2.1, 4.6, 9.2 |
| **5 Kategori Tiket Awal** | Kartu interaktif untuk 5 kategori awal: *Seminar dan Workshop*, *Konser dan Pertunjukan*, *Kegiatan Pendidikan*, *Festival dan Pameran*, dan *Kegiatan Komunitas* | Bagian 1.3, 9.2 |
| **Event Populer & Terbaru** | Grid kartu acara dengan poster tematik, jadwal (`event_date`, `start_time - end_time`), lokasi (`venue`, `city`), label tier tiket (*Early Bird*, *Regular*, *VIP*), sisa stok real-time, tombol **Detail**, dan modal **Pesan** | Bagian 4.2, 4.3, 8.4, 9.2 |
| **Simulasi Pemesanan & Detail** | Modal `#quickBookingModal` dan halaman `/events/{slug}` menghitung `Total = (Harga × Quantity) + Admin Fee − Discount`, menampilkan kuota/reservasi/terjual, serta batas waktu pembayaran awal **15 menit** | Bagian 4.4, 8.4, 11.1, 17 |
| **Alur End-to-End & Dual Portal** | Visualisasi 5 langkah alur pemesanan hingga check-in anti tiket ganda, ringkasan *Customer Portal* vs *Management Portal*, 4 role RBAC, dan metode pembayaran (*Virtual Account*, *QRIS*, *E-Wallet*, *Transfer Bank*) | Bagian 3, 4.5, 5.1, 5.2, 18 |

## Teknologi & Design System

| Komponen | Spesifikasi Implementasi |
| --- | --- |
| **Backend Framework** | CodeIgniter **4.7.6**, PHP **8.4.12** (target PRD PHP **8.2+**) |
| **Database Target (PRD)** | MySQL 8 / MariaDB (rancangan 13 tabel pada PRD Bagian 8) |
| **Frontend & UI** | HTML5, CSS3, JavaScript, **Bootstrap 5.3.3**, **Bootstrap Icons 1.11.3** |
| **Palet Warna (PRD 9.1)** | Primary `#123B72`, Secondary `#2563EB`, Accent `#F59E0B`, Background `#F1F5F9` |
| **Tipografi (PRD 9.1)** | Google Fonts **Inter** & **Poppins** |
| **Pengujian** | **PHPUnit 10.5.67** (Unit & Feature Test) + **Node.js v25.1.0 & Google Chrome Headless CDP** |

## Arsitektur, Routing, Controller, Service & View

Sesuai arahan PRD Bagian 7.1 & 18, logika bisnis dan perhitungan data tidak ditumpuk di dalam Controller, melainkan dipisahkan ke **Service Layer** (`App\Services\EventCatalogService`).

```mermaid
flowchart LR
    B["Browser / Client"] --> R["app/Config/Routes.php"]
    R --> C["Controllers (Home, Event, Auth)"]
    C --> S["Services/EventCatalogService.php"]
    S --> C
    C --> V["Views (layouts, home, events, auth, partials)"]
    V --> B
```

### Pemetaan Routing (`app/Config/Routes.php`)

| Method | Rute | Handler | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/` | `HomeController::index` | Halaman Landing Page utama TIKETIN (Hero, Search, 5 Kategori, Event Populer, Event Terbaru, Alur & Portal) |
| `GET` | `/events` | `EventController::index` | Katalog daftar acara lengkap dengan parameter filter `?q=` dan `?category=` |
| `GET` | `/events/(:segment)` | `EventController::show/$1` | Halaman detail acara, tabel rincian stok per kategori tiket, dan kalkulator pemesanan (`404` jika slug tidak ada) |
| `GET` | `/login` | `AuthController::login` | Antarmuka halaman login untuk seluruh peran pengguna |
| `GET` | `/register` | `AuthController::register` | Antarmuka halaman registrasi akun Customer |

### Pemisahan View (`app/Views/`)

- **`layouts/main.php`**: Kerangka HTML5, pemuatan Google Fonts (`Inter` & `Poppins`), Bootstrap 5, Bootstrap Icons, navbar lengket, dan footer.
- **`partials/event_card.php`**: Komponen kartu acara terpusat agar tidak terjadi duplikasi markup antara *Event Populer*, *Event Terbaru*, dan halaman katalog `/events`.
- **`home/landing.php`**: Halaman landing page lengkap beserta modal simulasi pemesanan tiket (`#quickBookingModal`).
- **`events/index.php` & `events/show.php`**: Halaman daftar acara dan detail acara beserta kalkulator biaya tiket.
- **`auth/login.php` & `auth/register.php`**: Halaman autentikasi masuk dan daftar akun.

## Fitur dan Tampilan

Seluruh tangkapan layar berikut diambil langsung menggunakan **Google Chrome Headless** melalui runner otomatis `php tests/browser/run.php --capture`.

### Landing Page Utama

#### Tampilan Atas (*Above the Fold* Desktop 1440px)

Menampilkan navbar TIKETIN, headline utama, bilah pencarian acara & filter kategori, 4 indikator KPI PRD, serta kartu **TIKETIN Digital Pass** dengan contoh QR Code dan status `Valid`.

![Landing page TIKETIN tampilan desktop 1440px](docs/screenshots/landing-desktop.png)

*Gambar 1. Bagian atas landing page TIKETIN pada resolusi desktop 1440×900 piksel.*

#### Halaman Landing Page Lengkap

Menampilkan alur penuh mulai dari Hero Section, 5 Kategori Tiket Awal, Event Populer, Event Terbaru, Alur Pemesanan 5 Langkah, Dual Portal (*Customer Portal* & *Management Portal*), 4 Kartu Role RBAC, Metode Pembayaran & Keamanan, hingga Footer.

![Tangkapan layar penuh landing page TIKETIN](docs/screenshots/landing-full.png)

*Gambar 2. Tangkapan layar penuh seluruh bagian landing page TIKETIN.*

#### Tampilan Responsif Mobile (390px)

Pada viewport ponsel (`390×844`), navbar diringkas menjadi menu toggle Bootstrap tanpa *horizontal overflow*, dan seluruh komponen tersusun vertikal secara rapi (NFR-011).

![Landing page TIKETIN tampilan mobile 390px](docs/screenshots/landing-mobile.png)

*Gambar 3. Tata letak responsif landing page TIKETIN pada lebar layar 390 piksel.*

#### Simulasi Pemesanan & Kalkulator Harga

Mengklik tombol **Pesan** membuka modal simulasi pemesanan yang menghitung subtotal, biaya admin (`Rp5.000`), dan total pembayaran secara otomatis sesuai rumus PRD Bagian 11.1.

![Modal simulasi pemesanan tiket TIKETIN](docs/screenshots/booking-modal.png)

*Gambar 4. Modal simulasi pemesanan dan kalkulasi harga tiket.*

### Katalog dan Detail Acara

#### Katalog Acara (`/events`)

Menyediakan filter kata kunci (`q`) dan kategori tiket untuk menyaring daftar acara berstatus `Published`.

![Halaman daftar acara TIKETIN](docs/screenshots/events.png)

*Gambar 5. Halaman katalog acara `/events` dengan filter pencarian dan kategori.*

#### Detail Acara (`/events/{slug}`)

Menampilkan informasi jadwal, waktu, lokasi, deskripsi acara, tabel rincian stok (`Quota`, `Reserved`, `Sold`, `Available`) untuk tier *Early Bird*, *Regular*, dan *VIP*, serta kalkulator pemesanan interaktif.

![Halaman detail acara TIKETIN](docs/screenshots/event-detail.png)

*Gambar 6. Halaman detail acara dengan rincian ketersediaan tiket dan kalkulator total.*

### Autentikasi (`/login` & `/register`)

![Halaman login TIKETIN](docs/screenshots/login.png)

*Gambar 7. Antarmuka halaman login `/login`.*

![Halaman registrasi TIKETIN](docs/screenshots/register.png)

*Gambar 8. Antarmuka halaman registrasi akun `/register`.*

## Aturan Bisnis & Keamanan

- **Perhitungan Stok Real-Time (PRD Bagian 8.4)**: `EventCatalogService::enrichEvent()` menghitung `Available = Quota − Reserved Qty − Sold Qty` untuk setiap kategori tiket dan total sisa tiket acara guna mencegah *overselling*.
- **Perhitungan Harga (PRD Bagian 11.1)**: Kalkulasi harga mengikuti formula `Total = (Harga × Quantity) + Admin Fee − Discount`, serta membatasi jumlah maksimal per transaksi sesuai `max_per_order` dan sisa stok.
- **Output Escaping & Konfigurasi Lokal**: Seluruh data dinamis pada view dilindungi menggunakan fungsi `esc()` CodeIgniter 4 untuk mencegah XSS, dan `App::__construct()` hanya menyesuaikan `baseURL` secara dinamis ketika `PHP_SAPI === 'cli-server'` pada `localhost` / `127.0.0.1` agar server lokal di port mana pun berjalan konsisten.
- **Perlindungan Environment & Secrets**: Berkas `.env`, `vendor/`, dan file runtime `writable/` dikecualikan melalui `.gitignore` (disediakan `.env.example` sebagai template).

## Pengujian

Jalankan perintah berikut dari direktori `tiketin/`:

```powershell
# 1. Verifikasi daftar rute CodeIgniter 4 dan syntax check
php spark routes

# 2. Jalankan Unit & Feature Test PHPUnit
.\vendor\bin\phpunit --no-coverage tests\unit\HealthTest.php
.\vendor\bin\phpunit --no-coverage tests\feature\LandingPageTest.php

# 3. Jalankan Browser Smoke Test dengan Google Chrome Headless
php tests/browser/run.php

# (Opsional) Perbarui seluruh tangkapan layar di docs/screenshots/
php tests/browser/run.php --capture
```

**Hasil verifikasi terakhir:**
- `tests\unit\HealthTest.php`: **2 tests, 3 assertions — OK**
- `tests\feature\LandingPageTest.php`: **5 tests, 56 assertions — OK** (menguji seluruh bagian PRD pada landing page, perhitungan stok `Available = Quota - Reserved - Sold`, filter `/events`, detail `/events/{slug}` + `404` slug tidak ditemukan, serta `/login` & `/register`)
- `tests/browser/run.php --capture`: **PASSED** (`0` JavaScript runtime errors, `0` horizontal overflow pada `1440px` dan `390px`, 5 kategori interaktif dan modal simulasi pemesanan terverifikasi).

## Instalasi dan Menjalankan

```powershell
Set-Location -LiteralPath .\tiketin
composer install
if (-not (Test-Path -LiteralPath .env)) {
    Copy-Item -LiteralPath .env.example -Destination .env
}
php spark serve
```

Buka `http://localhost:8080/` di browser (atau gunakan `php spark serve --port 8081` bila port `8080` sedang dipakai).

## Struktur Proyek

```text
tiketin/
├── app/
│   ├── Config/
│   │   ├── App.php                      # Konfigurasi indexPage & dynamic localhost baseURL (cli-server)
│   │   └── Routes.php                   # Pemetaan rute publik dan autentikasi sesuai PRD
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── HomeController.php           # Controller utama Landing Page
│   │   ├── EventController.php          # Controller katalog (/events) & detail (/events/{slug})
│   │   └── AuthController.php           # Controller halaman login & register
│   ├── Services/
│   │   └── EventCatalogService.php      # Service data 5 kategori, event, dan perhitungan stok PRD 8.4
│   └── Views/
│       ├── auth/                        # login.php, register.php
│       ├── events/                      # index.php, show.php
│       ├── home/                        # landing.php
│       ├── layouts/                     # main.php
│       └── partials/                    # event_card.php
├── docs/
│   └── screenshots/                     # 8 tangkapan layar Chrome desktop & mobile
├── public/
│   └── assets/
│       ├── css/tiketin.css              # Design System PRD (#123B72, #2563EB, #F59E0B, #F1F5F9)
│       └── js/tiketin.js                # Filter kategori/pencarian, modal simulasi & kalkulator harga
├── tests/
│   ├── browser/                         # run.php & smoke.cjs (Chrome Headless CDP smoke test)
│   ├── feature/
│   │   └── LandingPageTest.php          # Pengujian fitur rute, controller, service, dan PRD
│   └── unit/
│       └── HealthTest.php
├── .env.example
├── .gitignore
├── composer.json
└── README.md
```

## Batasan

Implementasi pada tahap ini berfokus pada **Landing Page, katalog acara, detail acara, serta arsitektur Routing–Controller–Service–View** sesuai kebutuhan tugas Pertemuan 14. Integrasi penuh database MySQL (13 tabel pada PRD Bab 8), autentikasi RBAC dengan session & hashing password, transaksi booking dengan database locking, webhook payment gateway, penerbitan PDF & QR Code server-side, serta scanner check-in akan dilanjutkan pada tahap implementasi modul berikutnya sesuai roadmap PRD Bab 13.

## Lisensi

- [Lisensi CodeIgniter 4 (MIT)](LICENSE)
