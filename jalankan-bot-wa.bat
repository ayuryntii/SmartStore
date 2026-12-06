@echo off
title Chatbot WhatsApp RetailCore - 082125198230
color 0A
cls
echo ======================================================================
echo    CHATBOT WHATSAPP WARUNG OTOMATIS (RETAILCORE / BAWARA)
echo    Nomor WhatsApp: 0821-2519-8230
echo ======================================================================
echo.
echo Pastikan server Laravel Anda sudah berjalan (php artisan serve)!
echo Menjalankan modul robot WhatsApp...
echo.

cd /d "%~dp0bot-wa"
node bot.js

pause
