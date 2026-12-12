<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Representa un cuarto físico con piso, capacidad, estado y reservas relacionadas. */
class Habitacion extends Model
{
    protected $table = 'habitaciones';
    protected $fillable = ['numero', 'piso', 'capacidad', 'camas', 'categoria_id', 'activa'];
    protected $casts = ['activa' => 'boolean'];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }
}
