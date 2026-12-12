# Asia Hotel · Instalación y ejecución en local

Sigue estos pasos para instalar y ejecutar este proyecto en tu computadora (usando XAMPP, Laragon o similar).

## 1. Descargar el proyecto
Clona este repositorio o descárgalo en formato ZIP y extráelo en tu carpeta de proyectos.

## 2. Importar la base de datos
El archivo de la base de datos (`.sql`) se encuentra incluido dentro de la carpeta **`database/`** de este proyecto.

1. Abre **phpMyAdmin** en tu navegador.
2. Crea una base de datos nueva llamada `bd_asia_hotel` (con cotejamiento `utf8mb4_unicode_ci`).
3. Entra a esa base de datos, ve a la pestaña **Importar**, selecciona el archivo `.sql` ubicado dentro de la carpeta `database/` y haz clic en **Continuar**.

## 3. Instalar dependencias y configurar entorno
Abre una terminal (CMD o PowerShell) dentro de la carpeta principal del proyecto y ejecuta (vendor no está integrado):

```bash
composer install
copy .env.example .env
php artisan key:generate
```

*(Los estilos y scripts ya están incluidos en `public/assets`, por lo que no necesitas ejecutar `npm install`).*

## 4. Conectar la base de datos
Abre el archivo `.env` que se creó en la raíz del proyecto y verifica que los datos de conexión coincidan con tu servidor local:

```env
DB_DATABASE=bd_asia_hotel
DB_USERNAME=root
DB_PASSWORD=
```

## 5. Ejecutar el sistema
Inicia el servidor local haciendo doble clic en **`INICIAR_HOTEL.bat`** o ejecutando en la terminal:

```bash
php artisan serve
```

Luego abre en tu navegador: `http://127.0.0.1:8000`

## 6. Credenciales de acceso (Usuarios de prueba)
Para iniciar sesión en el sistema, utiliza cualquiera de los siguientes usuarios registrados en la base de datos:

* **Administrador:**
  * **Correo:** `administrador@asiahotel.pe`
  * **Contraseña:** `12345678`

* **Recepcionista:**
  * **Correo:** `recepcionista@asiahotel.pe`
  * **Contraseña:** `12345678`
