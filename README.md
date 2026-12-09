# HydroNusa: Landing Page & Katalog Botol Minum

Website produk **HydroNusa** (brand fiktif botol minum *food-grade*, bebas BPA, dan ramah lingkungan) yang dibangun menggunakan **Laravel 12**, **Vue 3** (Single File Components), **Tailwind CSS v4**, dan **Vite 7**.

Proyek ini dikembangkan dari studi kasus *Frontend Developer Test* menjadi aplikasi web multi-halaman dengan komponen interaktif Vue 3 yang terintegrasi penuh ke backend Laravel.

---

## Preview Tampilan (Desktop & Mobile)

### Landing Page (`/`)
![Mockup Landing Page HydroNusa di Desktop dan Mobile](docs/mockup-landing.png)

### Katalog Produk (`/produk`)
![Mockup Katalog Produk HydroNusa di Desktop dan Mobile](docs/mockup-catalog.png)

### Halaman Login & Register (`/masuk`)
![Mockup Halaman Login dan Register HydroNusa di Desktop dan Mobile](docs/mockup-auth.png)

---

## Fitur Utama

- **Halaman Landing Page (`/`):**
  - **Desain Responsif Penuh (Mobile-first):** Mobile drawer, keunggulan *zig-zag* (mobile) / 2×2 (tablet) / 4 kolom (desktop), penghargaan 3 kolom, serta section marketplace dengan ikon brand masing-masing (*Tokopedia*, *Bukalapak*, *Shopee*, *Lazada*, *Blibli*).
  - **Navigasi Interaktif & Menu User (`SiteHeader.vue`, `useDemoAuth.js`):** Mendukung link antar halaman (`Beranda`, `Produk`), drawer mobile, serta perubahan otomatis tombol **Masuk** menjadi bar ikon (notifikasi, favorit, keranjang) dan avatar dropdown (`Dashboard`, `My Orders`, `Update Profile`, `Logout`) saat login demo aktif.
- **Halaman Katalog Produk Terpisah (`/produk`):**
  - Dapat diakses melalui tombol **Lihat Koleksi** di Hero Banner maupun menu **Produk** pada navbar & footer.
  - Dibangun dengan **Vue 3 (`ProductCatalog.vue`)**: filter kategori (*Botol Harian*, *Tumbler*, *Sport*, *Botol Anak*), pencarian real-time, pengurutan harga, dan pemilih warna (*color swatch*) interaktif.
- **Halaman Penuh Login & Register Animasi (`/masuk`, `AuthPage.vue`):**
  - Menampilkan form Login & Daftar dengan animasi *sliding curtain* responsif (horizontal di desktop, vertikal di mobile), toggle lihat password, dan tombol pengisi akun demo otomatis (disimpan di `localStorage`).
- **Widget Chat Bantuan & Toast Notifikasi (`ChatWidget.vue`, `FlashToast.vue`):**
  - Popover CS mini (`POST /hubungi-kami`) dengan validasi `@csrf` Laravel dan toast notifikasi otomatis.

---

## Akun Demo Login (Frontend)

Untuk mencoba tampilan user yang sudah login pada navbar, buka halaman `/masuk` (klik **Masuk**) lalu gunakan kredensial demo berikut atau klik tombol **Isi Demo**:

- **Email:** `tes123@gmail.com`
- **Password:** `tes123`

---

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Vue 3 (`<script setup>` SFC), Blade Templates, Tailwind CSS v4 (`@tailwindcss/vite`), Vite 7
- **Font:** [Plus Jakarta Sans](https://fonts.google.com/specimen/Plus+Jakarta+Sans)
- **Testing:** PHPUnit (`Tests\Feature\HydroNusaTest`)

---

## Cara Menjalankan di Lokal (Laragon / PHP)

1. **Clone repository:**
   ```bash
   git clone https://github.com/rifky-22/hydro-nusa.git
   cd hydro-nusa
   ```

2. **Install dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan environment & app key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Opsional: atur `SESSION_DRIVER=file` dan `CACHE_STORE=file` di `.env` jika ingin menjalankan langsung tanpa setup database).*

4. **Build aset frontend:**
   ```bash
   npm run build
   ```
   *(Atau jalankan `npm run dev` selama pengembangan).*

5. **Jalankan aplikasi:**
   - **Melalui Laragon:** Tempatkan folder di `laragon/www/hydro-nusa`, reload Laragon, lalu buka `http://hydro-nusa.test` (atau `http://hydro-nusa.test:8080` sesuai port Nginx/Apache Laragon).
   - **Melalui Artisan Serve:**
     ```bash
     php artisan serve
     ```
     Lalu buka `http://127.0.0.1:8000`.

---


## Catatan

Seluruh nama brand (**HydroNusa**), katalog produk, penghargaan, dan alamat kontak pada proyek ini bersifat fiktif dan dibuat untuk keperluan portofolio.
