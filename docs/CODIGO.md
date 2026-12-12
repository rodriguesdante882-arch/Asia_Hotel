# Cómo está organizado Asia Hotel

Empieza por una reserva. La recepcionista elige un huésped y una habitación, indica dos fechas y pulsa **Confirmar reserva**. Este recorrido explica cómo colaboran las partes del sistema.

| Paso | Archivo | Qué hace |
|---|---|---|
| 1 | `routes/web.php` | Laravel recibe `POST /reservas` y comprueba la sesión, la cuenta activa y el permiso de operación. |
| 2 | `app/Http/Requests/ReservaRequest.php` | Valida los campos, la fecha de salida posterior a la entrada y los datos requeridos para un adelanto. |
| 3 | `app/Http/Controllers/ReservaController.php` | Entrega los datos validados y el operador al servicio. Después dirige al personal a la ficha de la reserva. |
| 4 | `app/Services/ReservaService.php` | Inicia la transacción, bloquea la habitación, comprueba capacidad y cruces, copia la tarifa y guarda. Si falla el adelanto, se revierte la operación completa. |
| 5 | `app/Models/Reserva.php` | Relaciona la reserva con huésped, habitación, pagos y operador. Calcula noches, total y saldo. |
| 6 | `resources/views/reservas/ver.blade.php` | Presenta la estadía, el historial de cobros y las acciones que admite el estado actual. |

## Rutas y permisos

`GET` consulta información. `POST` registra una acción, como iniciar una estadía. `PUT` modifica una ficha y `DELETE` solicita eliminar un registro de catálogo. Los formularios Blade incluyen `@csrf`, que Laravel verifica antes de aceptar cambios desde el navegador. `@method('PUT')` y `@method('DELETE')` permiten enviar esas operaciones desde formularios HTML.

`SesionController` comprueba las credenciales, limita los intentos de ingreso y renueva el identificador de sesión. `CuentaActiva` impide seguir trabajando con una cuenta desactivada. `HotelPolicy` define quién puede operar y quién puede administrar. `AppServiceProvider` registra estas reglas en Laravel. La directiva `@can` controla qué botones aparecen y el middleware de la ruta exige el permiso al procesar la solicitud.

## Módulos del sistema

| Tarea | Archivos que debes abrir | Regla o resultado |
|---|---|---|
| Ver el panel | `RecepcionController`, `recepcion/panel.blade.php` | Filtra por piso, categoría y período. Cada tarjeta distingue la disponibilidad para esas fechas de la condición física de hoy. |
| Registrar un huésped | `HuespedController`, `Models/Huesped.php` | Guarda una sola ficha por tipo y número de documento. La búsqueda acepta documento, nombres o apellidos. |
| Reservar o reprogramar | `ReservaRequest`, `ReservaService`, `reservas/form.blade.php` | Admite dos estancias consecutivas si una sale el mismo día que la otra entra. Reprogramar conserva la tarifa pactada. |
| Registrar un pago | `PagoRequest`, `PagoController`, `PagoService`, `Models/Pago.php` | Verifica importe, saldo y referencia de Yape. Un reenvío con la misma clave de solicitud del operador recupera el movimiento ya registrado. |
| Calcular importes | `Dinero.php`, `Reserva.php` | La base guarda dos decimales. El cálculo usa céntimos enteros. Dos noches a S/ 80 suman S/ 160 y un adelanto de S/ 40 deja S/ 120. |
| Registrar ingreso y salida | `EstadiaService.php` | En el ingreso se comprueban fecha, estado y capacidad. En la salida se exige saldo cero y se cambia el cuarto a limpieza dentro de la misma transacción. |
| Confirmar limpieza | `RecepcionController::limpieza`, `EstadiaService::confirmarLimpieza` | Recepción habilita el cuarto cuando limpieza da su conformidad y no hay estadía activa. |
| Anular o cancelar | `PagoService::anular`, `ReservaService::cancelar`, `Bitacora.php` | Cada operación conserva registro, motivo, operador y fecha. Antes de cancelar una reserva con abonos, administración concilia el dinero y anula los pagos correspondientes. |
| Administrar datos | `AdministracionController`, `BajaCatalogoController` | Administración mantiene habitaciones, tarifas y usuarios. La eliminación de categorías, habitaciones o huéspedes exige que no tengan dependencias. Las cuentas se desactivan. |
| Emitir constancia | `reservas/constancia.blade.php` | Permite imprimir desde el navegador o elegir «Guardar como PDF». Es un documento interno del hotel. |
| Consultar reportes | `ReporteController`, `ReporteService`, `reportes/index.blade.php` | Suma pagos vigentes por fecha de cobro y medio de pago. El valor pactado se agrupa por fecha de llegada. La ocupación muestra la situación actual. |

Las vistas de la tabla están en `resources/views`, los controladores en `app/Http/Controllers` y los servicios en `app/Services`. Los nombres de los métodos indican la operación que ejecutan.

## Persistencia

La migración `database/migrations/2026_11_18_000001_crear_gestion_hotelera.php` extiende la tabla original de usuarios y crea las tablas del hotel. Una categoría se asigna a muchas habitaciones. Cada reserva pertenece a una habitación y a un huésped titular. Cada pago pertenece a una reserva. El operador figura en la reserva, en el pago y en los movimientos de auditoría. La tabla auxiliar `movimientos` guarda el historial que se consulta en Administración.

Dentro de `ReservaService`, la condición de cruce exige que la entrada existente sea anterior a la salida solicitada **y** que la salida existente sea posterior a la nueva entrada. Solo se consideran reservas confirmadas o con ingreso registrado. El bloqueo de fila en MySQL/InnoDB obliga a dos operadores a confirmar la misma habitación por turnos. La segunda solicitud vuelve a comprobar las fechas con el bloqueo adquirido.

Se usa una clave de solicitud por operador para reconocer reenvíos. Un UUID identifica un intento de guardar desde el formulario. Al crear una nueva reserva desde otro formulario se genera otra clave.

## Interfaz en blanco y negro

`layouts/app.blade.php` reúne el menú, el operador y los mensajes. Los componentes `field`, `select`, `pager` y `alerts` dan el mismo aspecto a todos los módulos. `public/assets/hotel.css` define tipografía, contraste, distribución móvil y estilos de impresión. `public/assets/hotel.js` recalcula la cotización visible, abre el menú en móvil y muestra el campo de referencia al elegir Yape. El personal comprueba el abono en la cuenta del hotel.

## Ejemplo para la sustentación

1. Inicia como recepción y abre el panel. Señala la diferencia entre un cuarto **libre en las fechas** y un cuarto **listo para ingresar**.
2. Elige la 106 en el inventario inicial. Registra dos noches desde hoy para el huésped ficticio. Confirma con un adelanto de S/ 40 y muestra la constancia.
3. Desde otra reserva intenta usar la misma habitación y las mismas fechas. Muestra el mensaje de conflicto.
4. Registra el ingreso, intenta la salida con deuda y después paga los S/ 120 restantes. Registra la salida y confirma limpieza.
5. En reportes, compara el importe cobrado con el valor de la reserva. Inicia como administrador para mostrar la bitácora y quién registró cada movimiento.
