# Laravel Starter Kit

Starter kit Laravel 13 yang sudah dikonfigurasi dengan **Tailwind CSS v4**, **Vite 8**, **jQuery 4**, **Bunny Fonts (`Instrument Sans`)**, serta struktur layout Blade modular untuk halaman publik.

---

## Fitur Utama

- **Laravel 13 & PHP 8.3+** — Basis kerangka kerja Laravel terbaru (`laravel/framework: ^13.17`) dengan SQLite sebagai konfigurasi database default di `.env.example`.
- **Tailwind CSS v4** — Terintegrasi langsung melalui `@tailwindcss/vite` pada [resources/css/app.css](resources/css/app.css) dengan tema font default `Instrument Sans`.
- **Vite 8 + Laravel Vite Plugin** — Bundling aset CSS/JS dan integrasi Bunny Fonts (`Instrument Sans` bobot `400`, `500`, `600`) di [vite.config.js](vite.config.js).
- **jQuery 4 + Setup CSRF Otomatis** — `jquery` (`^4.1.0`) diekspos secara global (`window.$` dan `window.jQuery`) dan otomatis menyertakan header `X-CSRF-TOKEN` dari meta tag pada setiap request AJAX di [resources/js/app.js](resources/js/app.js).
- **Struktur Layout Blade Publik** — Template dasar sudah terpecah menjadi layout utama, header (SEO & Open Graph meta tags, CSRF token, `@vite`, `@stack('css')`), footer (`@stack('scripts')`), navbar placeholder, dan contoh halaman beranda.
- **Multi-Bahasa Berbasis URL Prefix (`id` & `en`) & Ramah SEO** — Lokalisasi Bahasa Indonesia (`/id`, default) dan Bahasa Inggris (`/en`) dengan redirect permanen `301` dari `/` ke `/id`, tag `<link rel="canonical">`, `<link rel="alternate" hreflang="...">`, `hreflang="x-default"`, serta Open Graph `og:locale` dan `og:locale:alternate`.
- **Alat Pengembangan Laravel** — Dilengkapi `laravel/pint`, `laravel/pail`, `laravel/pao`, `laravel/tinker`, `laravel/boost`, dan `phpunit/phpunit` (`^12.5.12`).

---

## Prasyarat

- **PHP** `^8.3`
- **Composer**
- **Node.js & npm**

---

## Instalasi

### Menggunakan Script Composer (Direkomendasikan)

Repository ini menyediakan script `setup` di [composer.json](composer.json) untuk menyiapkan seluruh aplikasi sekaligus:

```bash
git clone https://github.com/rhandyta/starterkit-laravel.git
cd starterkit-laravel
composer run setup
```

Perintah `composer run setup` akan menjalankan:
1. `composer install`
2. Menyalin `.env.example` menjadi `.env` (jika belum ada)
3. `php artisan key:generate`
4. `php artisan migrate --force`
5. `npm install --ignore-scripts`
6. `npm run build`

### Instalasi Manual

Jika ingin menjalankan langkah instalasi satu per satu:

```bash
git clone https://github.com/rhandyta/starterkit-laravel.git
cd starterkit-laravel

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate

npm install
npm run build
```

> **Catatan Windows PowerShell:** Gunakan `Copy-Item .env.example .env` sebagai pengganti `cp .env.example .env`. Pastikan file `database/database.sqlite` tersedia jika menggunakan koneksi `sqlite` default.

---

## Menjalankan Aplikasi (Development)

Jalankan mode pengembangan dengan script Composer:

```bash
composer run dev
```

Atau jalankan server Laravel dan Vite secara terpisah di dua terminal:

```bash
php artisan serve
npm run dev
```

Build aset untuk produksi:

```bash
npm run build
```

---

## Struktur Template & Aset

```text
lang/
├── id/                                # Bahasa Indonesia (default)
│   ├── app.php
│   ├── auth.php
│   ├── pagination.php
│   ├── passwords.php
│   └── validation.php
└── en/                                # Bahasa Inggris
    ├── app.php
    ├── auth.php
    ├── pagination.php
    ├── passwords.php
    └── validation.php

resources/
├── css/
│   └── app.css                        # Entry Tailwind CSS v4 & konfigurasi @theme
├── js/
│   └── app.js                         # Inisialisasi jQuery global & AJAX CSRF header
└── views/
    ├── layouts/
    │   └── public/
    │       └── app.blade.php          # Master layout (header + navbar + main + footer)
    ├── partials/
    │   └── public/
    │       ├── header.blade.php       # Head, meta SEO/OG, canonical, hreflang, CSRF, @vite
    │       ├── navbar.blade.php       # Navigasi & pemilih bahasa (/id dan /en)
    │       └── footer.blade.php       # @stack('scripts') dan penutup HTML
    └── public/
        └── home.blade.php             # Contoh halaman beranda (Tailwind + jQuery)

routes/
└── web.php                            # Redirect '/' (301 -> /id) & grup prefix '/{locale}'
```

### Cara Membuat Halaman Baru

Gunakan layout `layouts.public.app` pada file Blade baru Anda:

```blade
@extends('layouts.public.app')

@section('title', 'Judul Halaman')
@section('description', 'Deskripsi halaman')
@section('keywords', 'kata, kunci')

@push('css')
    {{-- CSS khusus halaman --}}
@endpush

@section('content')
    <div class="p-6">
        <h1 class="text-2xl font-semibold">Halo Dunia</h1>
    </div>
@endsection

@push('scripts')
    <script type="module">
        $(function () {
            // Script jQuery khusus halaman
        });
    </script>
@endpush
```

> **Catatan:** Pada [resources/views/partials/public/header.blade.php](resources/views/partials/public/header.blade.php), tag `canonical`, `hreflang`, `og:url`, dan `og:locale` otomatis dihasilkan dari route aktif.

---

## Lokalisasi (`id` & `en`) & SEO

- **URL Prefix & Default Locale:** Semua halaman publik menggunakan prefix `/{locale}` (`/id` untuk Bahasa Indonesia sebagai default, `/en` untuk Bahasa Inggris). Akses ke `/` melakukan redirect permanen `301` melalui [LocaleController](app/Http/Controllers/LocaleController.php) ke `/id` untuk mencegah duplikasi konten.
- **Konfigurasi Bahasa:** Diatur melalui `APP_LOCALE=id` dan `APP_FALLBACK_LOCALE=id` pada [.env.example](.env.example), serta `supported_locales` dan `og_locales` di [config/app.php](config/app.php).
- **Resolusi Locale & Route Parameter:** Middleware [SetLocale](app/Http/Middleware/SetLocale.php) (dijalankan sebelum `SubstituteBindings` di [bootstrap/app.php](bootstrap/app.php)) membaca prefix `{locale}`, menyetel `app()->setLocale()`, `URL::defaults(['locale' => $locale])`, dan menghapus parameter `locale` dari route agar controller tidak perlu menerima parameter `$locale`.
- **Optimasi SEO Multi-Bahasa:** [Localization](app/Support/Localization.php) dan view composer di [AppServiceProvider](app/Providers/AppServiceProvider.php) menghasilkan `<link rel="canonical">` self-referencing (tanpa query string), tag `<link rel="alternate" hreflang="id|en|x-default">` dua arah, `<meta property="og:url">`, `<meta property="og:locale">`, serta `<meta property="og:locale:alternate">`.
- **Pemilih Bahasa di Navbar:** Tautan pada [navbar.blade.php](resources/views/partials/public/navbar.blade.php) langsung mengarah ke URL versi bahasa lain dari halaman yang sama dengan atribut `hreflang` dan `lang`.
- **Pemakaian di Blade:** Gunakan helper `__('app.key')` untuk teks UI, atau `{{ Js::from(__('app.key')) }}` saat meneruskan string terjemahan ke JavaScript.

---

## Pengujian & Code Formatting

Jalankan test suite dengan:

```bash
composer run test
```

Format kode PHP menggunakan Laravel Pint:

```bash
./vendor/bin/pint
```

---

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
