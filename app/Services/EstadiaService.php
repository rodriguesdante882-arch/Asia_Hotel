<?php

namespace App\Services;

use App\Models\Habitacion;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Coordina los cambios de estado del huésped alojado y la habitación bajo la misma transacción. */
class EstadiaService
{
    public function ingresar(Reserva $original, User $actor): void
    {
        DB::transaction(function () use ($original, $actor) {
            $reserva = Reserva::whereKey($original->id)->lockForUpdate()->firstOrFail();
            $cuarto = Habitacion::whereKey($reserva->habitacion_id)->lockForUpdate()->firstOrFail();
            if ($reserva->estado !== 'CONFIRMADA' || !$reserva->entrada->isToday()
                || !$cuarto->activa || $cuarto->estado_operativo !== 'DISPONIBLE'
                || $reserva->cantidad_personas > $cuarto->capacidad) {
                throw ValidationException::withMessages(['estado' => 'El ingreso requiere reserva confirmada para hoy, capacidad suficiente y habitación lista.']);
            }
            $reserva->estado = 'CHECK_IN';
            $reserva->check_in_at = now();
            $reserva->save();
            $cuarto->estado_operativo = 'OCUPADA';
            $cuarto->save();
            Bitacora::anotar($actor, 'Registró ingreso', $reserva);
        }, 5);
    }

    public function salir(Reserva $original, User $actor): void
    {
        DB::transaction(function () use ($original, $actor) {
            $reserva = Reserva::whereKey($original->id)->lockForUpdate()->firstOrFail();
            $cuarto = Habitacion::whereKey($reserva->habitacion_id)->lockForUpdate()->firstOrFail();
            if ($reserva->estado !== 'CHECK_IN' || $reserva->saldo() !== 0) {
                throw ValidationException::withMessages(['estado' => 'Para registrar la salida se requiere un ingreso previo y saldo S/ 0.00.']);
            }
            $reserva->estado = 'FINALIZADA';
            $reserva->check_out_at = now();
            $reserva->save();
            $cuarto->estado_operativo = 'LIMPIEZA';
            $cuarto->save();
            Bitacora::anotar($actor, 'Registró salida', $reserva);
        }, 5);
    }

    public function confirmarLimpieza(Habitacion $original, User $actor): void
    {
        DB::transaction(function () use ($original, $actor) {
            $cuarto = Habitacion::whereKey($original->id)->lockForUpdate()->firstOrFail();
            if ($cuarto->estado_operativo !== 'LIMPIEZA' || $cuarto->reservas()->where('estado', 'CHECK_IN')->exists()) {
                throw ValidationException::withMessages(['estado' => 'Solo puede habilitar una habitación en limpieza sin estadía activa.']);
            }
            $cuarto->estado_operativo = 'DISPONIBLE';
            $cuarto->ultima_limpieza_at = now();
            $cuarto->save();
            Bitacora::anotar($actor, 'Confirmó limpieza', $cuarto);
        }, 5);
    }
}
