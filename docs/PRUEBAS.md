# Pruebas y comprobación local

## Pruebas automáticas

Con PHP 8.2 o superior, las dependencias de desarrollo, la extensión `pdo_sqlite` y una clave de aplicación generada, ejecuta en la carpeta que contiene `artisan`:

```powershell
php artisan config:clear
php artisan test
```

`phpunit.xml` configura SQLite en memoria para las pruebas ordinarias. Los datos son ficticios y se crean de nuevo para cada escenario. Ejecuta las pruebas desde una terminal sin variables externas `DB_*` de producción.

| Evidencia | Qué comprueba |
|---|---|
| `tests/Unit/DineroTest.php` | Conversión y cálculo de soles y céntimos. |
| `tests/Feature/HotelTest.php` | Acceso, roles, pantallas, documentos duplicados, capacidad, intervalos adyacentes, reprogramación, tarifa histórica, pagos, reversión de una reserva fallida, cancelación y auditoría. |
| Flujo completo en la suite | Dos noches a S/ 80, adelanto de S/ 40, rechazo de salida con deuda, saldo cancelado mediante Yape, salida y limpieza. |
| `scripts/prueba-concurrencia.php` | Dos procesos PHP solicitan simultáneamente el mismo cuarto con usuarios distintos sobre MySQL. El resultado esperado es una reserva persistida y un rechazo. |

## Ejecutar la prueba con dos operadores

1. Crea una base vacía llamada `bd_asia_hotel_pruebas` en tu MySQL de demostración.
2. Desde PowerShell, usa la configuración MySQL del proyecto y cambia el nombre de base únicamente para esta terminal:

```powershell
$env:DB_CONNECTION = "mysql"
$env:DB_DATABASE = "bd_asia_hotel_pruebas"
php artisan config:clear
php artisan migrate --seed
php scripts/prueba-concurrencia.php
Remove-Item Env:DB_DATABASE
Remove-Item Env:DB_CONNECTION
```

El script conserva una reserva en la base de pruebas. Para repetirlo busca una noche libre. Registra la salida real de la consola, la fecha y la versión que probaste. La prueba funcional ordinaria comprueba los intervalos, y esta prueba adicional comprueba la concurrencia en el motor del informe.

## Verificaciones manuales de la guía

- **Acceso y seguridad.** Intenta abrir Administración como recepcionista. Desactiva una cuenta desde otra sesión y verifica que pierde acceso. Envía un formulario con el token CSRF eliminado en una copia local de pruebas y comprueba el rechazo y que los datos se conserven.
- **Usabilidad.** Recorre el login, los filtros, la reserva y los pagos con el teclado. Repite a 390 × 844 y a 1366 × 768.
- **Rendimiento.** Inicia sesión, abre las herramientas de desarrollo del navegador y mide 50 solicitudes a `/panel` con los mismos filtros e inventario. Ordena sus duraciones y toma el valor 48 para calcular el percentil 95 por rango más cercano. La meta del informe es como máximo 2 s. Anota equipo, navegador, volumen de datos, fecha y resultado observado.
- **Recuperación.** Exporta `bd_asia_hotel` desde phpMyAdmin en formato SQL sin la opción de crear o seleccionar la base original. Importa en una base nueva de respaldo. Compara conteos de huéspedes, reservas y pagos y el saldo de una reserva conocida. Programa el respaldo diario en el servidor que usará el hotel y conserva el archivo fuera del directorio público.
- **Evidencias.** Captura el conflicto por fechas, el acceso rechazado por rol, la constancia con saldo, la salida en limpieza, el reporte y las salidas de las pruebas reales. Usa cuentas y huéspedes de demostración.
