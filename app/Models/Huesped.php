<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Identifica al titular de las reservas por tipo y número de documento. */
class Huesped extends Model
{
    protected $table = 'huespedes';
    protected $fillable = ['tipo_documento', 'numero_documento', 'nombres', 'apellidos', 'telefono'];

    public function nombreCompleto(): string
    {
        return $this->nombres.' '.$this->apellidos;
    }
}
