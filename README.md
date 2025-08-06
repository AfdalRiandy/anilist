# Laravel Vue Starter Kit - Anime Streaming Search

Proyek ini adalah aplikasi web pencarian anime berbasis Laravel dan Vue.js, menggunakan API Jikan untuk mengambil data anime dari MyAnimeList. Aplikasi ini menyediakan fitur pencarian, filter, dan tampilan hasil anime dengan antarmuka modern dan responsif.

## Fitur

- **Pencarian Anime**: Cari anime berdasarkan judul, genre, tipe, dan status.
- **Filter**: Filter hasil pencarian berdasarkan genre, tipe (TV, Movie, OVA, Special), dan status (Airing, Completed, Upcoming).
- **Pagination**: Navigasi antar halaman hasil pencarian.
- **Loading & Empty State**: Indikator loading dan pesan jika hasil tidak ditemukan.
- **Detail Anime**: Klik pada kartu anime untuk melihat detail lebih lanjut (fitur ini mengarahkan ke halaman detail).
- **UI Modern**: Menggunakan desain glassmorphism dan responsif untuk desktop & mobile.

## Teknologi

- **Backend**: [Laravel](https://laravel.com/) 12.x
- **Frontend**: [Vue.js 3](https://vuejs.org/) + [Vite](https://vitejs.dev/)
- **API**: [Jikan API](https://jikan.moe/) (unofficial MyAnimeList API)
- **Inertia.js**: Untuk bridging antara Laravel dan Vue
- **TypeScript**: Untuk penulisan kode frontend yang lebih aman

## Instalasi

1. **Clone repository**
    ```bash
    git clone <repo-url>
    cd streaming
    ```

2. **Install dependency backend**
    ```bash
    composer install
    ```

3. **Install dependency frontend**
    ```bash
    npm install
    ```

4. **Copy file environment**
    ```bash
    cp .env.example .env
    ```

5. **Generate key & migrate database**
    ```bash
    php artisan key:generate
    php artisan migrate
    ```

6. **Jalankan server**
    ```bash
    npm run dev
    php artisan serve
    ```

7. **Akses aplikasi**
    Buka [http://localhost:8000](http://localhost:8000) di browser.

## Struktur Folder Penting

- `resources/js/pages/Anime/Search.vue` — Halaman utama pencarian anime.
- `resources/js/composables/useJikanApi.ts` — Komposisi Vue untuk request ke Jikan API.
- `composer.json` — Daftar dependency backend.
- `package.json` — Daftar dependency frontend.

## Konfigurasi

- Pastikan koneksi internet aktif untuk mengakses Jikan API.
- Tidak diperlukan API key untuk Jikan (public API).

## Pengembangan

- **Menambah Fitur**: Tambahkan komponen Vue baru di `resources/js/pages` atau `components`.
- **Styling**: Semua styling menggunakan CSS scoped di masing-masing file `.vue`.
- **API**: Untuk request tambahan, modifikasi atau tambahkan fungsi di `useJikanApi.ts`.

## Lisensi

MIT License

---

> Dibuat dengan ❤️ menggunakan Laravel & Vue.js
