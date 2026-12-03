# Proyek PBKK Pertemuan 14 · TIKETIN (CodeIgniter 4)

VERY ARDIANSYAH (5025241026)

## Ringkasan Tugas

Repositori ini berisi implementasi **Landing Page dan Katalog Pemesanan Tiket Online TIKETIN** berbasis **CodeIgniter 4.7.6** dan **Bootstrap 5.3.3** sesuai spesifikasi pada [PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf](PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf), dengan penerapan arsitektur **MVC + Service Layer** (Routing, Controller, Service, dan View).

- **[Dokumentasi Lengkap TIKETIN](tiketin/README.md)** · Rincian arsitektur MVC & Service Layer, pemetaan PRD, tangkapan layar antarmuka desktop & mobile, aturan perhitungan stok & harga, desain 13 tabel database, 4 role RBAC, serta panduan instalasi dan pengujian.
- **[Dokumen Kebutuhan Produk (PRD)](PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf)** · Spesifikasi lengkap aplikasi TIKETIN (latar belakang, visi produk, 5 jenis tiket awal, 68 kebutuhan fungsional, alur booking & payment, desain ERD 13 tabel, design system, routing, hingga acceptance criteria).

## Perubahan MVC & Service Utama

| Lapisan | Berkas | Ringkasan Implementasi |
| --- | --- | --- |
| **Routing** | [tiketin/app/Config/Routes.php](tiketin/app/Config/Routes.php) | Memetakan rute publik dan autentikasi sesuai PRD Bagian 10: `/`, `/events`, `/events/(:segment)`, `/login`, dan `/register` |
| **Controlling** | [HomeController.php](tiketin/app/Controllers/HomeController.php), [EventController.php](tiketin/app/Controllers/EventController.php), [AuthController.php](tiketin/app/Controllers/AuthController.php) | Mengolah halaman landing page (`Event Populer`, `Event Terbaru`, 5 kategori awal), pencarian & filter katalog, detail acara, serta halaman login/register |
| **Service Layer** | [tiketin/app/Services/EventCatalogService.php](tiketin/app/Services/EventCatalogService.php) | Menyediakan dataset 5 kategori tiket awal (*Seminar & Workshop*, *Konser & Pertunjukan*, *Kegiatan Pendidikan*, *Festival & Pameran*, *Kegiatan Komunitas*), filter pencarian/kategori, dan perhitungan stok `Available = Quota - Reserved Qty - Sold Qty` |
| **View & Aset** | [tiketin/app/Views/](tiketin/app/Views) & [tiketin/public/assets/](tiketin/public/assets) | Layout modular (`layouts/main.php`, `partials/event_card.php`), halaman `home/landing.php`, `events/index.php`, `events/show.php`, `auth/login.php`, `auth/register.php`, serta `tiketin.css` & `tiketin.js` sesuai Design System PRD (`#123B72`, `#2563EB`, `#F59E0B`, `#F1F5F9`, `Inter`/`Poppins`) |

## Teknologi & Dokumentasi Visual

- **Framework & Bahasa**: CodeIgniter **4.7.6**, PHP **8.4.12** (minimal PHP **8.2+**), Bootstrap **5.3.3**, Bootstrap Icons **1.11.3**, serta PHPUnit **10.5.67**.
- **Dokumentasi Visual**: [tiketin/README.md](tiketin/README.md) menyematkan **8 tangkapan layar Chrome headless** (`tiketin/docs/screenshots/`), meliputi tampilan landing page desktop (`1440px`), tangkapan penuh, mobile (`390px`), modal simulasi pemesanan tiket, katalog acara, detail acara, login, dan registrasi.

## Cara Menjalankan Cepat

```powershell
Set-Location -LiteralPath .\tiketin
composer install
if (-not (Test-Path -LiteralPath .env)) { Copy-Item -LiteralPath .env.example -Destination .env }
php spark serve
```

Buka `http://localhost:8080/` pada browser. Untuk detail pengujian otomatis (PHPUnit & Chrome Headless Smoke Test), lihat [panduan pengujian TIKETIN](tiketin/README.md#pengujian).
