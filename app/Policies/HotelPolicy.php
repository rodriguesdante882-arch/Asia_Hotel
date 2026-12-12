<?php

namespace App\Policies;

use App\Models\User;

class HotelPolicy
{
    /** Ambos perfiles operan en recepción. Solo administración mantiene el catálogo y autoriza anulaciones. */
    public function operar(User $usuario): bool
    {
        return $usuario->activo && in_array($usuario->rol, ['administrador', 'recepcionista'], true);
    }

    public function administrar(User $usuario): bool
    {
        return $usuario->activo && $usuario->rol === 'administrador';
    }
}
