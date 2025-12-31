@echo off
chcp 65001 >nul
echo ========================================
echo    BACKUP PROJECT KE GITHUB - CUCIIN
echo ========================================
echo.

:: Cek apakah ada perubahan
git status --short
if errorlevel 1 (
    echo ❌ Error: Git repository tidak ditemukan!
    pause
    exit /b 1
)

echo.
echo 📝 Masukkan pesan commit (atau tekan Enter untuk pesan default):
set /p commit_msg="Pesan: "

:: Jika tidak ada input, gunakan pesan default dengan timestamp
if "%commit_msg%"=="" (
    for /f "tokens=2-4 delims=/ " %%a in ('date /t') do (set mydate=%%c-%%a-%%b)
    for /f "tokens=1-2 delims=/:" %%a in ('time /t') do (set mytime=%%a:%%b)
    set commit_msg=Backup: %mydate% %mytime%
)

echo.
echo 🔄 Menambahkan semua perubahan...
git add .

echo.
echo 💾 Membuat commit...
git commit -m "%commit_msg%"

if errorlevel 1 (
    echo.
    echo ℹ️  Tidak ada perubahan untuk di-commit.
    echo.
    pause
    exit /b 0
)

echo.
echo 🚀 Pushing ke GitHub...
git push origin main

if errorlevel 1 (
    echo.
    echo ❌ Error saat push ke GitHub!
    echo    Pastikan koneksi internet aktif dan credentials sudah benar.
    echo.
    pause
    exit /b 1
)

echo.
echo ========================================
echo ✅ BACKUP BERHASIL!
echo ========================================
echo.
echo 🔗 Repository: https://github.com/ikhwantchy/Cuciin
echo.
pause
