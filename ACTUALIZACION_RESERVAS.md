# Actualización de Asia Hotel

Conserva tu archivo .env y tu base de datos. Copia el contenido de esta carpeta sobre el proyecto anterior. Incluye vendor.

Con MySQL iniciado ejecuta, desde la carpeta que contiene artisan:

```powershell
php artisan config:clear
php artisan migrate
php artisan view:clear
php artisan serve
```

No cierres la terminal del servidor. Abre la dirección que muestra. No uses migrate:fresh ni reimportes el SQL sobre tus datos actuales.

## Cambios
- Reservas activas e Historial de reservas. El historial permite buscar también finalizadas y canceladas. El detalle muestra los movimientos y responsables registrados en la bitácora.
- Los datos del huésped se completan dentro de Nueva reserva. Ya no hay un registro separado en el menú. Internamente se conservan para relacionar las reservas y evitar duplicados por documento. Un documento existente debe coincidir con sus nombres, sin modificar el historial previo.
- El selector muestra solo habitaciones operativamente disponibles, activas, sin cruces de fechas y con capacidad suficiente. No muestra etiquetas ocupado/libre/limpieza. Esta regla también se verifica al confirmar en el servidor.
- El login tiene un apartado para clientes con acceso público a habitaciones libres por fecha y capacidad. Solo expone habitaciones y contacto de recepción, nunca huéspedes, pagos ni historial.
- El contacto público utiliza nombre, correo y teléfono de las cuentas activas con rol recepcionista. Configúralos en Administración → Editar cuenta. El correo también sirve para iniciar sesión.
- Se conserva el teléfono y correo del emisor en la constancia.

## Archivos principales
DisponibilidadPublicaController consulta habitaciones y contacto público. ReservaRequest valida la ficha del huésped y la estadía. ReservaService guarda huésped y reserva en una sola transacción. ReservaController prepara el historial. Las vistas publico/disponibilidad, reservas/form e index presentan cada flujo. hotel.js actualiza las opciones del selector sin borrar los datos ingresados.

La migración agregar_telefono_a_users agrega el campo de contacto sin borrar registros. Si aún no la ejecutaste, migrate la aplicará.

## Verificación local
Prueba crear una reserva ingresando los datos del huésped, variar fechas y personas, abrir el historial y consultar disponibilidad sin iniciar sesión. Comprueba que una habitación en limpieza u ocupada no aparezca y que los contactos correspondan a recepción. La consulta representa el estado actual y se vuelve a comprobar al confirmar.

Se añadieron pruebas de integración para consulta pública, reserva integrada, historial y rechazo de habitaciones en limpieza. No se ejecutaron porque PHP no está instalado en el entorno de edición. Puedes ejecutarlas localmente con `php artisan test`.
