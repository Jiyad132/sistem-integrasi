# Inventory Management System

Aplikasi inventory berbasis Laravel 12, PostgreSQL Neon, Blade Bootstrap 5, Sanctum, queue Redis, Laravel Notification, Reverb chat realtime, Dompdf report, Docker Compose, Nginx, dan Traefik.

## Fitur

- Dashboard admin dengan statistik stok.
- CRUD barang, kategori, supplier, dan user.
- Barang masuk menambah stok dan menyimpan histori.
- Barang keluar mengurangi stok dengan validasi stok tidak boleh minus.
- Laporan barang masuk dan keluar dengan filter tanggal dan export PDF.
- Notifikasi stok menipis saat `stock <= minimum_stock`.
- Chat internal antar user dengan Laravel Reverb.
- Role `admin` dan `staff`.

## Akun Default

- Admin: `admin@inventory.com` / `password`
- Staff: `staff@inventory.com` / `password`

## Instalasi

1. Pastikan Docker Desktop berjalan.
2. Tambahkan host lokal:

   Windows, buka Notepad sebagai Administrator lalu edit `C:\Windows\System32\drivers\etc\hosts`:

   ```text
   127.0.0.1 inventory.local
   ```

3. Salin environment:

   ```bash
   cp .env.example .env
   ```

4. Isi kredensial Neon PostgreSQL di `.env`:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=xxxxx.neon.tech
   DB_PORT=5432
   DB_DATABASE=inventory
   DB_USERNAME=postgres
   DB_PASSWORD=password
   DB_SSLMODE=require
   ```

5. Jalankan:

   ```bash
   docker compose up -d --build
   ```

Container `app` akan menjalankan `key:generate`, `migrate --force`, dan `db:seed --force` saat startup. Queue worker dan Reverb berjalan sebagai service terpisah.

## URL

- Aplikasi: `http://inventory.local`
- Traefik Dashboard: `http://localhost:8080`

## Struktur Penting

- `app/Models`: model dan relationship Eloquent.
- `app/Http/Controllers`: controller web, auth, chat, report.
- `app/Http/Requests`: Form Request Validation.
- `app/Policies`: policy authorization.
- `app/Repositories`: Repository Pattern.
- `app/Services`: Service Layer transaksi stok.
- `app/Jobs`: queue job pengecekan stok.
- `app/Notifications`: notifikasi stok menipis.
- `database/migrations`: struktur database.
- `database/seeders`: admin, kategori, supplier, dan 10 barang dummy.
- `resources/views`: Blade Bootstrap UI.
- `docker`: konfigurasi Nginx, Traefik, dan entrypoint.

## Catatan Neon

Gunakan `DB_SSLMODE=require`. Jika Neon menyediakan connection string, variabel `DATABASE_URL` juga bisa ditambahkan ke `.env`, tetapi konfigurasi host/port/database/user/password tetap sudah didukung.
