@echo off
cd /d "%~dp0"
set "ASIA_PHP=php"
where php >nul 2>nul
if errorlevel 1 set "ASIA_PHP=C:\xampp\php\php.exe"
"%ASIA_PHP%" artisan config:clear
if errorlevel 1 goto error
"%ASIA_PHP%" artisan migrate
if errorlevel 1 goto error
"%ASIA_PHP%" artisan db:seed
if errorlevel 1 goto error
"%ASIA_PHP%" artisan db:seed --class=DistribucionHotelSeeder
if errorlevel 1 goto error
"%ASIA_PHP%" artisan db:seed --class=ReservasEjemploSeeder
if errorlevel 1 goto error
"%ASIA_PHP%" artisan view:clear
"%ASIA_PHP%" artisan route:clear
echo Actualizacion terminada. Puede ejecutar INICIAR_HOTEL.bat.
pause
exit /b 0
:error
echo No se completo la actualizacion. Revise el mensaje anterior.
pause
exit /b 1
