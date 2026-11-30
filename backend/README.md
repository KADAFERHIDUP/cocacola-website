# Backend Rasa Coca-Cola (CodeIgniter 4 + MySQL)

## Yang dibutuhkan

- PHP 8.1 atau lebih baru (ekstensi `intl`, `mbstring`, `mysqli`)
- MySQL atau MariaDB (XAMPP / Laragon sudah termasuk)
- [Composer](https://getcomposer.org/download/)

## Memasang

1. Jalankan installer dari folder `backend/`:
   - Windows: klik dua kali `install.bat`
   - Linux / macOS / Git Bash: `./install.sh`

   Installer mengunduh CodeIgniter 4, menyalin `../frontend` ke `public/`, dan membuat file `.env` dengan
   garam IP acak.
2. Buka `.env`, isi **`ADMIN_PASSWORD`** (minimal 12 karakter, huruf + angka). Simpan password itu di password manager.
3. Nyalakan MySQL, lalu:
   ```
   php spark db:create cocacola_db
   php spark migrate
   php spark db:seed DatabaseSeeder
   php spark serve
   ```
4. **Hapus baris `ADMIN_PASSWORD` dari `.env`** setelah seeding berhasil (akun sudah tersimpan ter-hash di database).
5. Buka http://localhost:8080 untuk website dan http://localhost:8080/admin untuk panel admin.

Kalau frontend diubah, jalankan installer lagi supaya `public/` ikut terbarui.

## Isi database

- `users`: akun admin (password bcrypt)
- `rasa`: isi pertunjukan (nama, kalimat, spesifikasi JSON, gambar, hiasan, tata letak, warna, kemiringan, urutan, tampil)
- `kesan`: pilihan pengunjung (rasa, nama opsional, kesan opsional, tampil/menunggu, hash IP, waktu)

## Hosting

Upload folder `backend/` ke hosting PHP, arahkan domain ke folder `public/`, buat database MySQL, lalu isi `.env`:

```
CI_ENVIRONMENT = production
app.baseURL = 'https://domain-kamu/'
app.forceGlobalSecureRequests = true
cookie.secure = true
```

Jalankan `php spark migrate` dan `php spark db:seed DatabaseSeeder` lewat terminal hosting, lalu hapus
`ADMIN_PASSWORD` dari `.env`. Pastikan `CI_ENVIRONMENT = production` supaya Debug Toolbar mati
(toolbar itu menyisipkan skrip inline yang memang diblokir CSP).

`public/.htaccess` menambahkan header keamanan untuk file statis di Apache dan menolak akses ke `.env`, file SQL,
cadangan, dan log.
