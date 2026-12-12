<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/** Guarda el operador, el objeto y el motivo de una operación dentro de la transacción del negocio. */
class Bitacora
{
    public static function anotar(User $actor, string $accion, Model $objeto, ?string $detalle = null): void
    {
        DB::table('movimientos')->insert([
            'user_id' => $actor->id, 'accion' => $accion, 'entidad' => $objeto->getTable(),
            'entidad_id' => $objeto->getKey(), 'detalle' => $detalle, 'fecha' => now(),
        ]);
    }
}
