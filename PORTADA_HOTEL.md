# Portada pública de Asia Hotel

La dirección / muestra la presentación del hotel. El botón Ingresar al sistema abre /login y el panel del personal sigue en /panel. Se conserva Ver habitaciones disponibles y el contacto de recepción en la consulta pública.

El diseño utiliza blanco y negro, navegación superior, presentación en dos columnas, ilustración decorativa de una habitación, opciones de alojamiento y contacto. La ilustración es referencial y no una fotografía del hotel. No se añadieron direcciones, estrellas ni servicios no confirmados.

Para actualizar, conserva tu .env y copia los archivos del proyecto. Con MySQL iniciado ejecuta:

php artisan view:clear
php artisan route:clear
php artisan serve

Abre http://127.0.0.1:8000 para ver la portada. No necesitas reimportar la base ni volver a cargar datos para este cambio visual.

Archivos principales: routes/web.php define el inicio público; resources/views/publico/inicio.blade.php contiene la portada; public/assets/portada.css controla su diseño adaptable. El login y la consulta de disponibilidad incluyen un enlace de regreso al inicio.
