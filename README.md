# Runnity

Runnity adalah aplikasi web berbasis Laravel untuk mendukung pengelolaan
komunitas lari dan kegiatan olahraga. Aplikasi ini menyediakan area
publik, dashboard admin, serta dashboard pengguna.

## Fitur

### Pengunjung

-   Melihat informasi dan statistik komunitas.
-   Melihat daftar event dan informasi event.
-   Melihat komunitas yang tersedia.

### Pengguna

-   Melihat dan mendaftar event.
-   Mengunggah bukti pembayaran untuk event berbayar.
-   Melihat status pendaftaran dan pembayaran.
-   Mengikuti training.
-   Mengelola informasi akun.
-   Memberikan rating dan feedback website.

### Admin

-   Mengelola data event dan poster event.
-   Mengelola komunitas.
-   Mengelola dan memantau pendaftaran event.
-   Memeriksa bukti pembayaran serta menyetujui atau menolak pembayaran.
-   Mengelola jadwal training.
-   Melihat ringkasan aktivitas melalui dashboard admin.

> Fitur yang tersedia dapat mengikuti versi aplikasi yang sedang
> di-deploy.

## Teknologi

-   **Framework:** Laravel 12
-   **Bahasa:** PHP 8.2+
-   **Database:** MySQL
-   **Frontend:** Blade, Tailwind CSS, dan JavaScript
-   **Mail:** SMTP (opsional, untuk email seperti reset password)

## Persyaratan

Pastikan perangkat sudah memiliki: - PHP 8.2 atau versi yang kompatibel
dengan project. - Composer. - MySQL atau MariaDB. - Node.js dan npm. -
Git (opsional).

## Instalasi Lokal

1.  Clone repository:

    ``` bash
    git clone <URL_REPOSITORY>
    cd Runnity
    ```

2.  Install dependency PHP:

    ``` bash
    composer install
    ```

3.  Install dependency frontend:

    ``` bash
    npm install
    ```

4.  Buat file environment:

    ``` bash
    cp .env.example .env
    ```

    Pada Windows, file `.env.example` juga bisa disalin secara manual
    menjadi `.env`.

5.  Buat application key:

    ``` bash
    php artisan key:generate
    ```

6.  Buat database MySQL, kemudian sesuaikan konfigurasi database di
    `.env`:

    ``` env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=runnity
    DB_USERNAME=root
    DB_PASSWORD=
    ```

7.  Jalankan migration:

    ``` bash
    php artisan migrate
    ```

    Jika project menyediakan seeder dan membutuhkan data awal, jalankan:

    ``` bash
    php artisan db:seed
    ```

8.  Buat symbolic link untuk file upload:

    ``` bash
    php artisan storage:link
    ```

9.  Build asset frontend:

    ``` bash
    npm run build
    ```

10. Jalankan aplikasi:

    ``` bash
    php artisan serve
    ```

    Buka alamat lokal yang ditampilkan oleh Laravel di terminal.

## Konfigurasi Email SMTP

Jika fitur email seperti Forgot Password digunakan, isi konfigurasi SMTP
pada file `.env`. Contoh berikut menggunakan Gmail SMTP:

``` env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat-email@gmail.com
MAIL_PASSWORD=google-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=alamat-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

Gunakan Google App Password jika memakai Gmail. Jangan menggunakan
password login Gmail biasa.

Setelah mengubah konfigurasi, jalankan:

``` bash
php artisan config:clear
```

**Keamanan:** Jangan pernah mengunggah file `.env`, password SMTP, API
key, atau kredensial database ke repository publik. Pastikan `.env`
masuk ke `.gitignore`. Sediakan `.env.example` tanpa nilai rahasia
sebagai panduan konfigurasi.

## Menjalankan untuk Deployment

Untuk deployment ke server hosting:

1.  Pastikan versi PHP dan ekstensi PHP sesuai dengan kebutuhan Laravel.

2.  Atur environment production pada `.env`, termasuk database dan SMTP
    jika digunakan.

3.  Atur document root domain ke folder `public`, bukan ke folder utama
    project.

4.  Install dependency production:

    ``` bash
    composer install --no-dev --optimize-autoloader
    ```

5.  Build asset frontend:

    ``` bash
    npm ci
    npm run build
    ```

6.  Jalankan migration pada database production setelah memastikan
    konfigurasi database benar:

    ``` bash
    php artisan migrate --force
    ```

7.  Pastikan folder `storage` dan `bootstrap/cache` dapat ditulis oleh
    aplikasi.

8.  Pastikan symbolic link storage tersedia agar file upload dapat
    diakses.

9.  Aktifkan konfigurasi production:

    ``` env
    APP_ENV=production
    APP_DEBUG=false
    ```

10. Bersihkan dan cache konfigurasi:

    ``` bash
    php artisan optimize
    ```

Jangan menjalankan `migrate:fresh` pada server production karena
perintah tersebut menghapus seluruh tabel beserta datanya.

## Struktur Direktori Penting

``` text
app/
  Http/Controllers/   # Controller aplikasi
  Models/             # Model dan relasi database

database/
  migrations/         # Struktur tabel database
  seeders/            # Data awal (jika tersedia)

public/
  # Entry point aplikasi dan asset publik

resources/
  views/              # Blade templates
  css/                # Source CSS
  js/                 # Source JavaScript

routes/
  web.php             # Definisi route web

storage/
  app/public/         # File upload yang disimpan secara publik

.env.example          # Contoh konfigurasi environment
```

## Catatan

-   Sesuaikan nama database, kredensial, dan konfigurasi server dengan
    lingkungan masing-masing.
-   Pastikan backup database dilakukan secara berkala.
-   Jangan membagikan kredensial atau data pribadi pengguna.
-   Untuk dokumentasi resmi framework, kunjungi [Laravel
    Documentation](https://laravel.com/docs).

------------------------------------------------------------------------

Dibuat untuk project **Runnity**.
