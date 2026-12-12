<?php
/**
 * Prueba CP-05 con dos procesos PHP y dos conexiones MySQL reales.
 * Ejecutar únicamente con una base de ensayo separada. Véase docs/PRUEBAS.md.
 */
declare(strict_types=1);

use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Reserva;
use App\Models\User;
use App\Services\ReservaService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Process;

chdir(dirname(__DIR__));
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
if (config('database.default') !== 'mysql' || !str_ends_with((string) config('database.connections.mysql.database'), '_pruebas')) {
    fwrite(STDERR, "Use MySQL y una base cuyo nombre termine en _pruebas.\n");
    exit(2);
}

if (($argv[1] ?? '') === '--trabajador') {
    [, , $operador, $habitacion, $huesped, $entrada, $salida, $barrera, $numero] = $argv;
    touch($barrera.'/listo-'.$numero);
    $limite = microtime(true) + 15;
    while (!file_exists($barrera.'/iniciar') && microtime(true) < $limite) {
        usleep(10000);
        clearstatcache();
    }
    if (!file_exists($barrera.'/iniciar')) { exit(3); }
    $titular = \App\Models\Huesped::findOrFail($huesped);
    try {
        $app->make(ReservaService::class)->crear([
            'tipo_documento' => $titular->tipo_documento, 'numero_documento' => $titular->numero_documento, 'nombres' => $titular->nombres, 'apellidos' => $titular->apellidos, 'habitacion_id' => $habitacion, 'entrada' => $entrada, 'salida' => $salida,
            'cantidad_personas' => 1, 'clave_solicitud' => (string) Str::uuid(),
        ], User::findOrFail($operador));
        echo 'CONFIRMADA';
    } catch (ValidationException $error) {
        if (!isset($error->errors()['habitacion_id'])) { throw $error; }
        echo 'RECHAZADA';
    }
    exit(0);
}

$operadores = User::whereIn('email',['administrador@asiahotel.test', 'recepcionista@asiahotel.test'])->orderBy('id')->pluck('id');
$cuarto = Habitacion::where('numero', '101')->firstOrFail();
$huesped = Huesped::where('numero_documento', 'DEMO0001')->firstOrFail();
if ($operadores->count() !== 2) { throw new RuntimeException("Cargue las cuentas de demostración en la base de pruebas."); }
// Cada ejecución elige un intervalo libre de una noche sin alterar datos previos.
$inicio = today()->addYear();
while ($cuarto->reservas()->enConflicto($inicio->toDateString(),$inicio->copy()->addDay()->toDateString())->exists()) {
    $inicio->addDay();
}
$entrada = $inicio->toDateString();
$salida = $inicio->copy()->addDay()->toDateString();
$barrera = sys_get_temp_dir().'/asia-hotel-'.Str::uuid();
mkdir($barrera, 0700);
$procesos = [];
try {
    foreach ($operadores as $i => $id) {
        $proceso = new Process([PHP_BINARY, __FILE__, '--trabajador',(string) $id,(string) $cuarto->id,
            (string) $huesped->id, $entrada, $salida, $barrera,(string) $i]);
        $proceso->setTimeout(30);
        $proceso->start();
        $procesos[] = $proceso;
    }
    $limite = microtime(true) + 15;
    while (count(glob($barrera.'/listo-*')) < 2 && microtime(true) < $limite) {
        usleep(20000);
        clearstatcache();
    }
    if (count(glob($barrera.'/listo-*')) !== 2) { throw new RuntimeException('Los dos procesos no llegaron a la barrera.'); }
    touch($barrera.'/iniciar');
    $resultados = [];
    foreach ($procesos as $proceso) {
        $proceso->wait();
        if (!$proceso->isSuccessful()) { throw new RuntimeException($proceso->getErrorOutput()); }
        $resultados[] = trim($proceso->getOutput());
    }
    sort($resultados);
    $persistidas = Reserva::where('habitacion_id', $cuarto->id)->enConflicto($entrada, $salida)->count();
    if ($resultados !== ['CONFIRMADA', 'RECHAZADA'] || $persistidas !== 1) {
        throw new RuntimeException('CP-05 falló. Resultados: '.implode(', ', $resultados)."; reservas: {$persistidas}");
    }
    echo "CP-05 correcto. Una confirmación, un rechazo y una reserva persistida para {$entrada}.\n";
} finally {
    foreach ($procesos as $proceso) { if ($proceso->isRunning()) { $proceso->stop(); } }
    foreach (glob($barrera.'/*') as $archivo) { unlink($archivo); }
    rmdir($barrera);
}
