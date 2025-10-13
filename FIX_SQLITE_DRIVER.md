# Solusi Error: could not find driver (SQLite)

## Masalah
```
Illuminate\Database\QueryException
could not find driver (Connection: sqlite, SQL: select * from "users" where "email" = anggota1@bookhive.com limit 1)
```

## Penyebab
Ekstensi PDO SQLite belum diaktifkan di PHP.

## Solusi (Laragon)

### Cara 1: Melalui Menu Laragon (Paling Mudah)
1. Buka Laragon
2. Klik kanan icon Laragon di system tray
3. Pilih **PHP** → **php.ini**
4. Cari baris berikut (gunakan Ctrl+F):
   ```
   ;extension=pdo_sqlite
   ;extension=sqlite3
   ```
5. Hapus tanda `;` (semicolon) di depan kedua baris tersebut menjadi:
   ```
   extension=pdo_sqlite
   extension=sqlite3
   ```
6. Simpan file (Ctrl+S)
7. **Restart Laragon** (Stop All → Start All)

### Cara 2: Manual
1. Buka file: `C:\laragon\bin\php\php-x.x.xx\php.ini`
   (Sesuaikan dengan versi PHP Anda, misal: php-8.1.10, php-8.2.0, dll)
2. Cari dan aktifkan ekstensi berikut dengan menghapus `;`:
   ```ini
   extension=pdo_sqlite
   extension=sqlite3
   ```
3. Simpan file
4. Restart Laragon

### Cara 3: Via Command Line (Cek Path php.ini)
```bash
php --ini
```
Ini akan menampilkan lokasi file php.ini yang sedang digunakan.

## Verifikasi Setelah Fix

1. **Cek apakah ekstensi sudah aktif:**
   ```bash
   php -m | findstr -i sqlite
   ```
   
   Output yang benar:
   ```
   pdo_sqlite
   sqlite3
   ```

2. **Test koneksi database:**
   ```bash
   php artisan tinker
   ```
   Lalu jalankan:
   ```php
   DB::connection()->getPdo();
   ```

3. **Jalankan migration dan seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```

## Catatan Penting
- Pastikan file `database/database.sqlite` sudah ada
- Jika belum ada, buat dengan perintah:
  ```bash
  touch database/database.sqlite
  ```
  Atau di Windows PowerShell:
  ```powershell
  New-Item database/database.sqlite -ItemType File -Force
  ```

## Troubleshooting

### Jika masih error setelah restart:
1. Pastikan Anda mengedit php.ini yang benar (cek dengan `php --ini`)
2. Pastikan tidak ada typo saat menghapus semicolon
3. Pastikan Laragon benar-benar sudah direstart (Stop All, tunggu beberapa detik, lalu Start All)
4. Coba restart Windows jika masih bermasalah

### Alternatif: Gunakan MySQL
Jika SQLite tetap bermasalah, Anda bisa switch ke MySQL:

1. Edit file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=perpuskigo
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. Buat database di phpMyAdmin atau via command:
   ```bash
   php artisan db:create perpuskigo
   ```

3. Jalankan migration:
   ```bash
   php artisan migrate:fresh --seed
   ```
