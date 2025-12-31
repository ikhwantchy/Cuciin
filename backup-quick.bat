@echo off
chcp 65001 >nul
echo ========================================
echo   BACKUP CEPAT KE GITHUB - CUCIIN
echo ========================================
echo.

:: Timestamp otomatis
for /f "tokens=2-4 delims=/ " %%a in ('date /t') do (set mydate=%%c-%%a-%%b)
for /f "tokens=1-2 delims=/:" %%a in ('time /t') do (set mytime=%%a:%%b)

:: Commit dan push langsung dengan pesan timestamp
git add .
git commit -m "Quick backup: %mydate% %mytime%"
git push origin main

if errorlevel 1 (
    echo ❌ Backup gagal!
    pause
    exit /b 1
)

echo.
echo ✅ BACKUP BERHASIL! - %mydate% %mytime%
echo 🔗 https://github.com/ikhwantchy/Cuciin
timeout /t 3
