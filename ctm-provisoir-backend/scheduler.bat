@echo off
cd /d C:\laragon\www\ctm-provisoir-backend
SET "APP_ENV=local"
php artisan schedule:run >> scheduler.log 2>&1
