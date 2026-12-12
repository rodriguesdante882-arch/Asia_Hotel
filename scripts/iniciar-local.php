<?php
// Lanzador local para Windows y Linux. Usa el PHP con el que se ejecutó este archivo.
declare(strict_types=1);

$raiz = dirname(__DIR__);
chdir($raiz);

function ejecutarArtisan(array $argumentos): void
{
    $proceso = proc_open([PHP_BINARY, 'artisan', ...$argumentos], [STDIN, STDOUT, STDERR], $pipes);
    if (!is_resource($proceso)) {
        throw new RuntimeException('No se pudo iniciar Artisan.');
    }
    $estado = proc_close($proceso);
    if ($estado !== 0) {
        exit($estado);
    }
}

if (version_compare(PHP_VERSION, '8.2.0', '<')) {
    fwrite(STDERR, "Se requiere PHP 8.2 o posterior.\n");
    exit(1);
}
foreach (['pdo_mysql', 'mbstring', 'openssl', 'xml', 'ctype', 'tokenizer', 'fileinfo'] as $extension) {
    if (!extension_loaded($extension)) {
        fwrite(STDERR, "Falta la extensión PHP {$extension}. Revise php --ini.\n");
        exit(1);
    }
}
if (!is_file('vendor/autoload.php')) {
    fwrite(STDERR, "Ejecute composer install en esta carpeta antes de iniciar.\n");
    exit(1);
}
if (!is_file('.env')) {
    if (!copy('.env.example', '.env')) {
        throw new RuntimeException('No se pudo crear el archivo .env.');
    }
    echo "Se creó .env. El valor inicial usa bd_asia_hotel en 127.0.0.1:3306.\n";
}
ejecutarArtisan(['config:clear']);
if (!preg_match('/^APP_KEY=\s*["\']?base64:/m', (string) file_get_contents('.env'))) {
    ejecutarArtisan(['key:generate']);
}
echo "Verifique que MySQL esté iniciado y que exista la base configurada en .env.\n";
ejecutarArtisan(['migrate']);
// El arranque posterior respeta el catálogo editado, incluso si se eliminaron fichas ficticias.
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!\App\Models\User::query()->exists() && !\App\Models\Categoria::query()->exists()) {
    ejecutarArtisan(['db:seed']);
}
echo "Abra http://127.0.0.1:8000. Para salir, presione Ctrl+C.\n";
ejecutarArtisan(['serve', '--host=127.0.0.1', '--port=8000']);
