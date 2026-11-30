# Rasa Coca-Cola

Website pertunjukan rasa Coca-Cola dalam 3D, dibuat oleh **Ahmad Umraithi** sebagai proyek latihan desain web.
Gayanya mengikuti video referensi: satu warna latar per rasa, nama rasa sangat besar, produk 3D di tengah
yang berputar dan berganti saat halaman digulir.

> **Bukan situs resmi.** Tidak berafiliasi dengan, disponsori, atau disetujui oleh The Coca-Cola Company.
> Coca-Cola, Diet Coke, logo, dan gambar produk adalah merek dagang milik pemiliknya dan dipakai di sini
> hanya sebagai bahan latihan. Pernyataan ini juga tampil di bagian bawah website.

| Folder | Isi |
|---|---|
| `frontend/` | Website: HTML, CSS, JavaScript, three.js. Bisa dibuka tanpa backend (misalnya GitHub Pages). |
| `backend/` | CodeIgniter 4 + MySQL: API rasa, favorit, dan kesan pengunjung, plus panel admin. |

## Alur halaman

1. **Pertunjukan rasa** (bagian lengket selama scroll): Original, Orange Vanilla, Diet Coke, Coffee, Vanilla, Energy.
   - Tiap rasa punya warna latar, bentuk blob, dan hiasan garis tangan sendiri (gelembung, irisan jeruk, kilau, biji kopi, bunga vanila, kilat).
   - Saat pindah rasa: produk lama berputar dan naik sambil memudar, warna latar menyatu ke rasa berikutnya, produk baru naik dari bawah sambil berputar, teks bergeser masuk, dan gelembung soda menyembur.
   - Scroll berhenti tepat di tiap rasa (snap mengikuti arah gulir, tidak pernah menarik balik).
   - Titik di kanan untuk melompat ke rasa tertentu; tata letak teks bergantian kiri/kanan/bawah seperti video.
2. **Semua rasa**: kartu yang miring 3D mengikuti kursor; diklik untuk kembali ke rasa itu di pertunjukan.
3. **Rasa favoritmu?**: pilih rasa, tulis kesan singkat, lihat persentase pilihan pengunjung dan kesan yang sudah disetujui admin.
4. **Tentang**: pembuat, kontak, dan pernyataan bukan situs resmi.

## 3D dan gambar HD

- **Objek 3D dari foto sendiri.** Bentuk tiap botol dan kaleng dihitung dari siluet fotonya, diputar 360° menjadi
  objek 3D (lathe) di three.js, lalu foto HD ditempel di permukaannya. Ada pantulan cahaya (clearcoat) yang
  bergerak saat produk berputar dan saat kursor digerakkan. Profil siluet tersimpan di `frontend/data/profil.json`.
- **Gelembung soda 3D** di belakang dan depan produk, menyembur saat pindah rasa.
- **Foto HD**: foto produk asli (lebar 209–317 px) diperbesar 3× dengan Lanczos, dibersihkan noise-nya, ditajamkan,
  dan tepi transparannya dihaluskan. Hasilnya jauh lebih tajam dari aslinya, tapi tetap bukan setara foto asli resolusi tinggi:
  untuk kualitas maksimal, ganti dengan foto produk beresolusi besar (nama file sama).
- Kalau browser tidak mendukung WebGL2, produk diganti foto HD dengan gerak 2D. Pengaturan *reduced motion* dihormati.

## Teknologi

- HTML, CSS, JavaScript tanpa framework; **three.js r187** di `frontend/vendor/` (tidak perlu internet).
- Huruf **Boldonse** dan **Instrument Sans** disimpan lokal di `frontend/fonts/` (SIL Open Font License).
- Semua spesifikasi rasa diambil dari tulisan yang tercetak di kemasan pada foto (misalnya "12 fl oz (355 ml)",
  "150 calories per can", "Guarana · B-Vitamins · Caffeine").

## Dua mode

- **Tanpa backend** (GitHub Pages, Live Server): rasa memakai data bawaan di `frontend/js/data.js`; pilihan favorit
  disimpan di perangkat pengunjung saja.
- **Dengan backend**: isi rasa (teks, spesifikasi, warna, urutan, tampil/sembunyi) diatur dari panel admin,
  pilihan favorit dihitung bersama, dan kesan pengunjung tampil setelah disetujui admin.

Website mendeteksi sendiri apakah backend aktif (`api/health`). Untuk memakai backend di alamat lain, tambahkan
`<script src="config.js"></script>` berisi `window.COCA_API = 'https://domain-kamu/api'` sebelum `js/app.js`,
tambahkan alamat itu ke `connect-src` di meta CSP `index.html`, dan isi `CORS_ORIGINS` di `.env` backend.

## Backend (`backend/`)

CodeIgniter 4.7 + MySQL. Cara memasang ada di [`backend/README.md`](backend/README.md).

**API**
- `GET /api/health`: cek backend aktif
- `GET /api/rasa`: rasa yang tampil, urut sesuai panel admin
- `GET /api/favorit`: jumlah suara per rasa (angka saja, tanpa data pribadi)
- `GET /api/kesan`: kesan yang sudah disetujui admin
- `POST /api/kesan`: kirim pilihan + nama + kesan (opsional)

**Panel admin** (`/admin`)
- Dasbor: total suara, suara 7 hari terakhir, kesan yang menunggu dibaca, persentase per rasa.
- Kesan: saring status/rasa, cari, tampilkan/sembunyikan, hapus, unduh CSV untuk Excel.
- Rasa: ubah nama, kalimat, spesifikasi, gambar, hiasan, tata letak, warna, kemiringan, urutan; tampil/sembunyi.
- Akun: ganti password (wajib password lama).

## Keamanan

- **Content-Security-Policy ketat** di website dan panel admin: tidak ada skrip atau gaya inline, semua file dari
  server sendiri, halaman tidak bisa dibingkai situs lain (anti-clickjacking). Header nosniff, Referrer-Policy,
  Permissions-Policy, dan HSTS saat HTTPS.
- **Kiriman kesan**: hanya JSON (form lintas situs tidak bisa memalsukannya), maksimal 4 KB, batas 5 kiriman per
  10 menit per IP, satu suara per perangkat per hari, jebakan robot spam, tautan ditolak, karakter kontrol dan
  pembalik arah teks dibuang, rasa dicek dengan daftar di database.
- **Moderasi**: kesan baru tidak pernah langsung tampil; admin menyetujuinya dulu. Semua teks ditampilkan sebagai
  teks (bukan HTML), jadi kode jahat tidak bisa berjalan.
- **Privasi**: IP pengunjung tidak disimpan; yang disimpan hanya HMAC-SHA256 dengan garam rahasia dari `.env`.
- **Admin**: tidak ada password bawaan (seeder menolak password < 12 karakter tanpa huruf+angka), password di-hash
  bcrypt, batas percobaan login per IP dan per email, pesan galat yang tidak membocorkan email terdaftar, sesi baru
  setiap login, keluar otomatis setelah 30 menit diam, cookie HttpOnly + SameSite=Strict, CSRF di semua form, keluar
  lewat POST.
- **CSV**: sel yang diawali `=`, `+`, `-`, `@` dinetralkan supaya tidak dieksekusi Excel.
- Diuji dengan 35 skenario (format salah, robot, spam tautan, kirim berulang, IP palsu lewat `X-Forwarded-For`,
  body kebesaran, XSS, CSRF, tebak password, CSV injection, validasi warna/gambar, `.env` tidak bisa diunduh).

## Menjalankan frontend saja

Buka lewat server lokal (karena memakai ES modules):

- VS Code: klik kanan `frontend/index.html` → *Open with Live Server*, atau
- terminal: `cd frontend && python -m http.server 8000`, lalu buka http://localhost:8000

## Kontak

- Email: umraithi769@gmail.com
- GitHub: [KADAFERHIDUP](https://github.com/KADAFERHIDUP)
