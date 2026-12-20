@echo off
rem Menjalankan Karyaka di http://127.0.0.1:8000
cd /d "%~dp0"
set "PHP=%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe"
set "MYSQL=C:\xampp\mysql\bin"
if not exist "%PHP%" echo PHP 8.3 tidak ditemukan: %PHP% & goto gagal

"%MYSQL%\mysqladmin.exe" -uroot -h127.0.0.1 ping >nul 2>&1 && goto database
echo Menyalakan MySQL...
start "MySQL" /min "%MYSQL%\mysqld.exe" --defaults-file="%MYSQL%\my.ini"
set /a coba=0
:tunggu
ping -n 3 127.0.0.1 >nul
"%MYSQL%\mysqladmin.exe" -uroot -h127.0.0.1 ping >nul 2>&1 && goto database
set /a coba+=1
if %coba% lss 30 goto tunggu
echo MySQL tidak mau menyala.
goto gagal

:database
"%MYSQL%\mysql.exe" -uroot -h127.0.0.1 -e "CREATE DATABASE IF NOT EXISTS keystudio" || goto gagal
rem Seeder hanya mengisi data contoh kalau belum ada pengguna.
"%PHP%" artisan migrate --seed || goto gagal
start "" http://127.0.0.1:8000
"%PHP%" artisan serve
goto :eof

:gagal
pause
exit /b 1
