<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Registra un abono de una reserva, el medio utilizado y el responsable. */
class Pago extends Model
{
    protected $fillable = ['reserva_id', 'user_id', 'clave_solicitud', 'monto', 'metodo', 'referencia', 'fecha_pago'];
    protected $casts = ['fecha_pago' => 'datetime', 'monto' => 'decimal:2'];

    public function reserva(): BelongsTo { return $this->belongsTo(Reserva::class); }
    public function usuario(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
}
