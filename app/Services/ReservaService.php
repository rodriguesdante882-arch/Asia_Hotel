<?php

namespace App\Services;

use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservaService
{
    public function __construct(private PagoService $pagos) {}

    /** Una confirmación guarda la reserva y el adelanto juntos, o revierte ambos. */
    public function crear(array $datos, User $actor): Reserva
    {
        return DB::transaction(function () use ($datos, $actor) {
            // Serializa dos envíos del mismo operador antes de consultar la clave de solicitud.
            User::whereKey($actor->id)->lockForUpdate()->firstOrFail();
            $previa = Reserva::where('user_id', $actor->id)
                ->where('clave_solicitud', $datos['clave_solicitud'])->lockForUpdate()->first();
            if ($previa) {
                return $previa;
            }
            $cuarto = Habitacion::whereKey($datos['habitacion_id'])->lockForUpdate()->firstOrFail();
            $this->verificarCupo($cuarto, $datos);
            // Los datos del huésped se guardan junto con la reserva, sin un alta separada.
            // Se reutiliza su documento sin alterar sus reservas anteriores.
            $huesped = Huesped::firstOrCreate(
                ['tipo_documento' => $datos['tipo_documento'], 'numero_documento' => $datos['numero_documento']],
                ['nombres' => $datos['nombres'], 'apellidos' => $datos['apellidos'], 'telefono' => $datos['telefono'] ?? null]
            );
            if (mb_strtolower(trim($huesped->nombres)) !== mb_strtolower(trim($datos['nombres'])) ||
                mb_strtolower(trim($huesped->apellidos)) !== mb_strtolower(trim($datos['apellidos']))) {
                throw ValidationException::withMessages(['numero_documento' => 'Este documento ya tiene otros nombres registrados. Verifique los datos del huésped.']);
            }
            $reserva = Reserva::create([
                'codigo' => 'AH-'.Str::upper((string) Str::ulid()), 'clave_solicitud' => $datos['clave_solicitud'],
                'user_id' => $actor->id, 'huesped_id' => $huesped->id, 'habitacion_id' => $cuarto->id,
                'entrada' => $datos['entrada'], 'salida' => $datos['salida'],
                'cantidad_personas' => $datos['cantidad_personas'], 'tarifa_aplicada' => $cuarto->categoria->tarifa_base,
            ]);
            if (Dinero::centimos($datos['adelanto'] ?? 0) > 0) {
                $this->pagos->registrar($reserva, [
                    'monto' => $datos['adelanto'], 'metodo' => $datos['metodo'], 'referencia' => $datos['referencia'] ?? null,
                    'clave_solicitud' => $datos['clave_solicitud'],
                ], $actor);
            }
            Bitacora::anotar($actor, 'Confirmó reserva', $reserva);
            return $reserva;
        }, 5);
    }

    public function reprogramar(Reserva $original, array $datos, User $actor): void
    {
        DB::transaction(function () use ($original, $datos, $actor) {
            $reserva = Reserva::whereKey($original->id)->lockForUpdate()->firstOrFail();
            $this->exigirConfirmada($reserva);
            // Se bloquean los cuartos en el mismo orden aunque se intercambien dos reservas.
            $cuartos = Habitacion::whereIn('id', [$reserva->habitacion_id, $datos['habitacion_id']])
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $cuarto = $cuartos->get($datos['habitacion_id']);
            $this->verificarCupo($cuarto, $datos, $reserva->id);
            $reserva->fill(collect($datos)->only(['entrada', 'salida', 'habitacion_id', 'cantidad_personas'])->all());
            // La reprogramación conserva la tarifa pactada, incluso si el catálogo cambió.
            if ($reserva->total() < $reserva->abonado()) {
                throw ValidationException::withMessages(['salida' => 'El nuevo total es menor que los pagos vigentes. Revise los abonos antes de continuar.']);
            }
            $reserva->save();
            Bitacora::anotar($actor, 'Reprogramó reserva', $reserva, $datos['motivo']);
        }, 5);
    }

    public function cancelar(Reserva $original, string $motivo, User $actor): void
    {
        DB::transaction(function () use ($original, $motivo, $actor) {
            $reserva = Reserva::whereKey($original->id)->lockForUpdate()->firstOrFail();
            $this->exigirConfirmada($reserva);
            if ($reserva->abonado() > 0) {
                throw ValidationException::withMessages(['motivo' => 'Hay pagos vigentes. Administración debe conciliar y anular los abonos antes de cancelar.']);
            }
            $reserva->estado = 'CANCELADA';
            $reserva->motivo_cancelacion = $motivo;
            $reserva->save();
            Bitacora::anotar($actor, 'Canceló reserva', $reserva, $motivo);
        }, 5);
    }

    private function exigirConfirmada(Reserva $reserva): void
    {
        if ($reserva->estado !== 'CONFIRMADA') {
            throw ValidationException::withMessages(['estado' => 'Esta operación requiere una reserva confirmada.']);
        }
    }

    private function verificarCupo(Habitacion $cuarto, array $datos, ?int $excluir = null): void
    {
        if ($cuarto->estado_operativo !== 'DISPONIBLE' || !$cuarto->activa || !$cuarto->categoria->activa || $datos['cantidad_personas'] > $cuarto->capacidad) {
            throw ValidationException::withMessages(['habitacion_id' => 'La habitación debe estar disponible, activa y tener capacidad suficiente.']);
        }
        $consulta = $cuarto->reservas()->enConflicto($datos['entrada'], $datos['salida']);
        if ($excluir !== null) {
            $consulta->where('reservas.id', '<>', $excluir);
        }
        if ($consulta->lockForUpdate()->first()) {
            throw ValidationException::withMessages(['habitacion_id' => 'Esta habitación ya tiene una reserva para esas fechas. Elija otra habitación o período.']);
        }
    }
}
