@echo off
setlocal
cd /d "%~dp0"
set "HOTEL_PHP=php"
where php >nul 2>nul
if errorlevel 1 (
    if exist "C:\xampp\php\php.exe" (
        set "HOTEL_PHP=C:\xampp\php\php.exe"
    ) else (
        echo No se encontro PHP. Instala PHP 8.2 o superior o agrega php.exe al PATH.
        pause
        exit /b 1
    )
)
"%HOTEL_PHP%" scripts\iniciar-local.php
if errorlevel 1 (
    echo Revisa el mensaje anterior y la configuracion de MySQL en .env.
    pause
    exit /b 1
)
endlocal
