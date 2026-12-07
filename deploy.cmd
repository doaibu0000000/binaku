@echo off
rem Deploy aplikasi TKQ Binaul Iman ke C:\xampp\htdocs\binaku
rem Jalankan: klik dua kali file ini ATAU dari terminal: deploy.cmd
setlocal
set "SRC=%~dp0"
if "%SRC:~-1%"=="\" set "SRC=%SRC:~0,-1%"
set DST=C:\xampp\htdocs\binaku

rem Deteksi junction: bila htdocs\binaku sudah menunjuk ke folder ini,
rem tidak perlu menyalin apa pun (file yang sama persis).
fsutil reparsepoint query "%DST%" >nul 2>&1
if %errorlevel%==0 (
  echo  "%DST%" sudah berupa junction ke folder proyek ini.
  echo  Tidak perlu menyalin file - aplikasi langsung ter-update.
  echo  Buka: http://localhost/binaku
  pause
  exit /b 0
)

echo.
echo  Menyalin aplikasi ke %DST% ...
if not exist "%DST%" mkdir "%DST%"

rem Hapus salinan index.html mockup lama agar tidak mengganggu routing
if exist "%DST%\index.html" del /f /q "%DST%\index.html"

robocopy "%SRC%" "%DST%" /E /XD .zcode _ci3tmp /XF ci3.zip deploy.cmd test_*.ps1 >nul
if errorlevel 8 (
  echo  GAGAL menyalin. Periksa pesan di atas.
  exit /b 1
)

echo  Selesai. Buka: http://localhost/binaku
echo  (Pastikan Apache ^& MySQL sudah Start di XAMPP Control Panel)
echo.
pause
