<?php

namespace Database\Seeders;

use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Reserva;
use App\Models\Pago;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Seis reservas ficticias identificadas con DEMO. Repetir no las duplica. */
class ReservasEjemploSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('Las reservas ficticias requieren un entorno local o testing.');
        }
        $actor = User::where('rol', 'recepcionista')->where('activo', true)->first()
            ?? User::where('rol', 'administrador')->where('activo', true)->firstOrFail();
        foreach (['Ana', 'Bruno', 'Carla', 'Diego', 'Elena', 'Fabio'] as $i => $nombre) {
            DB::transaction(function () use ($actor, $i, $nombre) {
                $codigo = 'DEMO-RESERVA-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT);
                if (Reserva::where('codigo', $codigo)->exists()) { return; }
                $estado = $i < 3 ? 'CONFIRMADA' : ($i < 5 ? 'FINALIZADA' : 'CANCELADA');
                $entrada = $estado === 'FINALIZADA' ? today()->subDays(20 + $i * 3) : today()->addDays(7 + $i * 3);
                $salida = $entrada->copy()->addDays(2);
                $cuarto = Habitacion::with('categoria')->where('activa', true)
                    ->where('estado_operativo', 'DISPONIBLE')
                    ->whereHas('categoria', fn ($q) => $q->where('activa', true))
                    ->whereDoesntHave('reservas', fn ($q) => $q->enConflicto($entrada->toDateString(), $salida->toDateString()))
                    ->orderBy('numero')->lockForUpdate()->first();
                if (!$cuarto) {
                    $this->command?->warn('Sin cuarto libre para '.$codigo.'. No se modificó ninguna reserva existente.');
                    return;
                }
                $huesped = Huesped::firstOrCreate(['tipo_documento' => 'PASAPORTE', 'numero_documento' => 'EJEMPLO'.($i + 1)],
                    ['nombres' => $nombre, 'apellidos' => 'Demostración', 'telefono' => null]);
                $reserva = new Reserva;
                $reserva->forceFill([
                    'codigo' => $codigo, 'clave_solicitud' => (string) Str::uuid(),
                    'habitacion_id' => $cuarto->id, 'huesped_id' => $huesped->id, 'user_id' => $actor->id,
                    'entrada' => $entrada->toDateString(), 'salida' => $salida->toDateString(),
                    'cantidad_personas' => 1, 'tarifa_aplicada' => $cuarto->categoria->tarifa_base, 'estado' => $estado,
                    'check_in_at' => $estado === 'FINALIZADA' ? $entrada->copy()->setTime(14, 0) : null,
                    'check_out_at' => $estado === 'FINALIZADA' ? $salida->copy()->setTime(11, 0) : null,
                    'motivo_cancelacion' => $estado === 'CANCELADA' ? 'Cancelación ficticia para la demostración.' : null,
                ]);
                $reserva->save();
                if ($estado !== 'CANCELADA') {
                    Pago::create([
                        'reserva_id' => $reserva->id, 'user_id' => $actor->id, 'clave_solicitud' => (string) Str::uuid(),
                        'monto' => $estado === 'FINALIZADA' ? \App\Services\Dinero::decimal($reserva->total()) : $cuarto->categoria->tarifa_base,
                        'metodo' => 'EFECTIVO', 'fecha_pago' => $estado === 'FINALIZADA' ? $entrada : now(),
                    ]);
                }
                \App\Services\Bitacora::anotar($actor, 'Cargó reserva de ejemplo', $reserva, 'Datos ficticios para demostración: '.$estado);
            });
        }
        $this->command?->info('Reservas de ejemplo disponibles en Reservas e Historial (códigos DEMO).');
    }
}
