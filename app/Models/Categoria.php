<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Define la tarifa base disponible para nuevas reservas de este tipo de habitación. */
class Categoria extends Model
{
    protected $table = 'categorias_habitacion';
    protected $fillable = ['nombre', 'tarifa_base', 'activa'];
    protected $casts = ['activa' => 'boolean', 'tarifa_base' => 'decimal:2'];
}
