# Contacto en la constancia

1. Detén el servidor con Ctrl+C. Copia el contenido de este proyecto sobre tu carpeta de Asia Hotel y conserva tu archivo .env.
2. Inicia MySQL. En la terminal del proyecto ejecuta `php artisan migrate` y luego `php artisan optimize:clear`.
3. Inicia con `php artisan serve`.
4. Ingresa como administrador, abre Administración, busca la cuenta del recepcionista y pulsa Editar. Registra su teléfono y verifica su correo. Guarda los cambios. El correo también es su usuario de acceso.
5. Ingresa con esa cuenta, abre una reserva y selecciona Ver constancia. El nombre, teléfono y correo aparecerán también al imprimir o guardar PDF.

Se muestra la cuenta que abre/emite la constancia, incluso si otra persona creó la reserva. Las reimpresiones toman el contacto vigente del emisor. Si no hay teléfono registrado se indica “No registrado”. No se inventan datos de contacto.

La migración agrega únicamente users.telefono. No reimportes tu base de datos ni ejecutes migrate:fresh. El SQL original no necesita cambios para esta actualización.

Archivos modificados: modelo User (campo editable), AdministracionController (validación y guardado), formulario y listado de cuentas, ReservaController (emisor autenticado), vista reservas/constancia (contacto imprimible) y nueva migración (columna teléfono).

Incluye las dependencias vendor del ZIP original. Si usas una copia sin vendor, ejecuta composer install primero.

Validación: revisión estática de cambios y prueba de contacto añadida a tests/Feature/HotelTest.php. No se pudo ejecutar PHP/Laravel en el entorno de edición. Para verificar localmente: php artisan test.
