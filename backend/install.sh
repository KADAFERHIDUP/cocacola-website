#!/usr/bin/env bash
# Pasang CodeIgniter 4 + salin frontend ke public/. Aman dijalankan ulang.
set -e
cd "$(dirname "$0")"

command -v composer >/dev/null || { echo "Composer belum terpasang: https://getcomposer.org/download/"; exit 1; }

if [ ! -d vendor/codeigniter4/framework ]; then
  echo "[1/3] Mengunduh CodeIgniter 4..."
  composer create-project codeigniter4/appstarter _ci4_base --no-interaction
  echo "      Menggabungkan file framework. File project ini tidak ditimpa..."
  cp -rn _ci4_base/. . 2>/dev/null || true
  rm -rf _ci4_base
else
  echo "[1/3] CodeIgniter sudah terpasang, lewati unduhan."
fi

echo "[2/3] Menyalin frontend ke public/..."
cp -r ../frontend/. public/

if [ ! -f .env ]; then
  echo "[3/3] Membuat file .env dengan garam IP acak..."
  cp .env.example .env
  SALT=$(php -r 'echo bin2hex(random_bytes(32));')
  sed -i.bak "s/^IP_SALT =.*/IP_SALT = $SALT/" .env && rm -f .env.bak
fi

cat <<'MSG'

Selesai! Langkah berikutnya:
  1. Buka .env, isi ADMIN_PASSWORD (minimal 12 karakter, huruf + angka)
  2. Nyalakan MySQL (XAMPP / Laragon)
  3. php spark db:create cocacola_db
  4. php spark migrate
  5. php spark db:seed DatabaseSeeder     lalu hapus ADMIN_PASSWORD dari .env
  6. php spark serve      lalu buka http://localhost:8080  (admin: /admin)
Kalau frontend diubah, jalankan ./install.sh lagi supaya public/ ikut terbarui.
MSG
