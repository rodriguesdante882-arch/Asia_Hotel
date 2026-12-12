# Habitaciones y reservas de ejemplo

Conserva el .env de tu Asia Hotel que ya funciona. Copia los archivos del ZIP sobre tu proyecto. Con MySQL iniciado ejecuta ACTUALIZAR_HABITACIONES.bat. Después inicia INICIAR_HOTEL.bat.

La actualización aplica migraciones pendientes, completa el catálogo y cuentas de demostración que falten, ajusta la distribución y agrega seis reservas ficticias. Repetirla no duplica los registros de ejemplo. No importa SQL ni borra tablas.

## Cambios
- Se retiró el bloque Para nuestros clientes del login.
- Habitaciones en el menú principal abre /habitaciones y muestra el catálogo completo. Se puede filtrar por Simple/Matrimonial, piso, fechas, capacidad y solo disponibles. El botón Ver habitaciones disponibles de la portada se conserva y preselecciona solo disponibles.
- La ficha pública de recepción tiene campos de correo y teléfono de solo lectura, con botones para escribir o llamar. Los datos reales se editan en Administración → Editar cuenta de recepción. No se inventa un teléfono ni se permite que un visitante cambie el contacto.
- Cada piso del inventario inicial tiene 8 simples y 2 matrimoniales: 109/110, 209/210, 309/310 y 409/410. Las tarifas de reservas anteriores se conservan. Si una habitación reclasificada tiene una reserva abierta con más personas, se conserva la capacidad necesaria para no invalidarla.
- Se agregan tres reservas confirmadas futuras, dos finalizadas con pagos y una cancelada. Sus códigos empiezan por DEMO y los huéspedes son ficticios. Se omite un ejemplo si no hay cuarto elegible, sin desplazar reservas existentes. Los pagos ficticios aparecen también en los reportes.

## Comandos equivalentes
```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan db:seed --class=DistribucionHotelSeeder
php artisan db:seed --class=ReservasEjemploSeeder
php artisan view:clear
php artisan route:clear
php artisan serve
```

No ejecutes migrate:fresh. Conserva APP_ENV=local para cargar ejemplos. db:seed no cambia las contraseñas de cuentas existentes.

## Código
DisponibilidadPublicaController prepara filtros y calcula disponibilidad sin exponer datos privados. publico/disponibilidad.blade.php muestra catálogo y contacto. DistribucionHotelSeeder aplica la distribución solicitada. ReservasEjemploSeeder crea los ejemplos de manera repetible y en transacciones.

Se agregaron pruebas de distribución, repetición de ejemplos, filtros y privacidad. Solo se pudo verificar estáticamente el PHP, ya que PHP no está instalado en el entorno de edición. Ejecuta `php artisan test` en tu equipo para comprobarlas.
