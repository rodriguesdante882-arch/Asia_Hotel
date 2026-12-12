# Instalación y ejecución en local

Sigue estos pasos para instalar y ejecutar este proyecto en tu computadora (usando XAMPP, Laragon o similar).

## 1. Descargar el proyecto
Clona este repositorio o descárgalo en formato ZIP y extráelo en tu carpeta de proyectos.

## 2. Importar la base de datos
El archivo de la base de datos se encuentra incluido dentro de la carpeta **`database/`** de este proyecto.

1. Abre **phpMyAdmin** en tu navegador.
2. Crea una base de datos nueva (por ejemplo: `nombre_base_datos`).
3. Entra a esa base de datos, ve a la pestaña **Importar**, selecciona el archivo `.sql` ubicado dentro de la carpeta `database/` y haz clic en **Continuar**.

## 3. Instalar dependencias y configurar entorno
Abre una terminal dentro de la carpeta principal del proyecto y ejecuta:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

*(Si el proyecto utiliza Node/Vite para los estilos, ejecuta también `npm install` y `npm run build`).*

## 4. Conectar la base de datos
Abre el archivo `.env` que se creó en la raíz del proyecto y modifica los datos de conexión según tu servidor local:

```env
DB_DATABASE=nombre_base_datos
DB_USERNAME=root
DB_PASSWORD=
```

## 5. Ejecutar el sistema
Inicia el servidor local con el siguiente comando:

```bash
php artisan serve
```

Luego abre en tu navegador: `http://127.0.0.1:8000`

## 6. Credenciales de acceso (Usuarios de prueba)
Para iniciar sesión en el sistema, utiliza cualquiera de los siguientes usuarios registrados en la base de datos:

* **Administrador:**
  * **Correo:** `administrador@asiahotel.pe`
  * **Contraseña:** `12345678`

* **Usuario normal:**
  * **Correo:** `recepcionista@asiahotel.pe`
  * **Contraseña:** `12345678`
