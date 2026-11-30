@echo off
REM Pasang CodeIgniter 4 + salin frontend ke public\. Aman dijalankan ulang.
cd /d "%~dp0"
where composer >nul 2>nul || (echo Composer belum terpasang: https://getcomposer.org/download/ & pause & exit /b 1)

if not exist vendor\codeigniter4\framework (
  echo [1/3] Mengunduh CodeIgniter 4...
  call composer create-project codeigniter4/appstarter _ci4_base --no-interaction
  echo       Menggabungkan file framework. File project ini tidak ditimpa...
  robocopy _ci4_base . /E /XC /XN /XO /NFL /NDL /NJH /NJS >nul
  rmdir /s /q _ci4_base
) else (
  echo [1/3] CodeIgniter sudah terpasang, lewati unduhan.
)

echo [2/3] Menyalin frontend ke public\...
xcopy /E /Y /I /Q ..\frontend public >nul

if not exist .env (
  echo [3/3] Membuat file .env dengan garam IP acak...
  copy .env.example .env >nul
  for /f %%s in ('php -r "echo bin2hex(random_bytes(32));"') do powershell -NoProfile -Command "(Get-Content .env) -replace '^IP_SALT =.*','IP_SALT = %%s' | Set-Content .env"
)

echo.
echo Selesai! Langkah berikutnya:
echo   1. Buka .env, isi ADMIN_PASSWORD (minimal 12 karakter, huruf + angka)
echo   2. Nyalakan MySQL (XAMPP / Laragon)
echo   3. php spark db:create cocacola_db
echo   4. php spark migrate
echo   5. php spark db:seed DatabaseSeeder     lalu hapus ADMIN_PASSWORD dari .env
echo   6. php spark serve      lalu buka http://localhost:8080  (admin: /admin)
pause
