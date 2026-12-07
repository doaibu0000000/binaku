@echo off
rem Ekspor database db_binaku ke database\db_binaku.sql.
rem Jalankan ini SEBELUM memindahkan folder ke PC lain agar data terbaru ikut terbawa.
rem Bila root MySQL diberi password, ubah "-u root" menjadi "-u root -pPASSWORDANDA".
setlocal
set MYSQLDUMP=C:\xampp\mysql\bin\mysqldump.exe
set TUJUAN=%~dp0database\db_binaku.sql

if not exist "%MYSQLDUMP%" (
  echo  mysqldump tidak ditemukan di %MYSQLDUMP%.
  echo  Pastikan XAMPP terpasang, atau sesuaikan jalur di berkas ini.
  pause
  exit /b 1
)

echo  Mengekspor database db_binaku ...
"%MYSQLDUMP%" -u root --databases db_binaku --default-character-set=utf8mb4 --single-transaction --routines > "%TUJUAN%"
if errorlevel 1 (
  echo  GAGAL mengekspor. Periksa apakah MySQL sudah Start di XAMPP Control Panel.
  pause
  exit /b 1
)

echo  Selesai. Data terbaru tersimpan di database\db_binaku.sql
echo  Di PC baru: import berkas itu lewat phpMyAdmin atau mysql.exe.
pause
