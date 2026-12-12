<?php

namespace App\Services;

use App\Models\Pago;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Serializa los cobros y las anulaciones sobre cada reserva para mantener un saldo consistente. */
class PagoService
{
    public function registrar(Reserva $original, array $datos, User $actor): Pago
    {
        return DB::transaction(function () use ($original, $datos, $actor) {
            User::whereKey($actor->id)->lockForUpdate()->firstOrFail();
            $reserva = Reserva::whereKey($original->id)->lockForUpdate()->firstOrFail();
            $anterior = Pago::where('user_id', $actor->id)->where('clave_solicitud', $datos['clave_solicitud'])
                ->lockForUpdate()->first();
            if ($anterior) {
                if ((int) $anterior->reserva_id !== (int) $reserva->id) {
                    throw ValidationException::withMessages(['monto' => 'La solicitud corresponde a otra reserva. Recargue el formulario.']);
                }
                return $anterior;
            }
            $monto = Dinero::centimos($datos['monto']);
            if (!in_array($reserva->estado, ['CONFIRMADA', 'CHECK_IN'], true) || $monto <= 0 || $monto > $reserva->saldo()) {
                throw ValidationException::withMessages(['monto' => 'El importe debe ser positivo, no superar el saldo y corresponder a una reserva abierta.']);
            }
            if ($datos['metodo'] === 'YAPE' && blank($datos['referencia'] ?? null)) {
                throw ValidationException::withMessages(['referencia' => 'Compruebe el pago en Yape y escriba el número de operación.']);
            }
            $pago = $reserva->pagos()->create([
                'user_id' => $actor->id, 'monto' => Dinero::decimal($monto), 'metodo' => $datos['metodo'],
                'referencia' => $datos['metodo'] === 'YAPE' ? $datos['referencia'] : null,
                'clave_solicitud' => $datos['clave_solicitud'], 'fecha_pago' => now(),
            ]);
            Bitacora::anotar($actor, 'Registró pago', $pago, $reserva->codigo);
            return $pago;
        }, 5);
    }

    public function anular(Pago $original, string $motivo, User $actor): void
    {
        DB::transaction(function () use ($original, $motivo, $actor) {
            $reserva = Reserva::whereKey($original->reserva_id)->lockForUpdate()->firstOrFail();
            $pago = Pago::whereKey($original->id)->lockForUpdate()->firstOrFail();
            if ($pago->estado !== 'VIGENTE' || !in_array($reserva->estado, ['CONFIRMADA', 'CHECK_IN'], true)) {
                throw ValidationException::withMessages(['motivo' => 'Solo se anulan pagos vigentes de una reserva abierta.']);
            }
            $pago->estado = 'ANULADO';
            $pago->motivo_anulacion = $motivo;
            $pago->save();
            Bitacora::anotar($actor, 'Anuló pago', $pago, $motivo);
        }, 5);
    }
}
