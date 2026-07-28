@echo off
cd "laravel"
start /b npm run dev
timeout 12
start /b php artisan serve
start http://127.0.0.1:8000
