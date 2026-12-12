<?php

namespace App\Models;

use App\Services\Dinero;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Conserva las fechas y la tarifa pactada. Calcula noches, importe total y saldo. */
class Reserva extends Model
{
    protected $fillable = ['codigo', 'clave_solicitud', 'user_id', 'huesped_id', 'habitacion_id',
        'cantidad_personas', 'entrada', 'salida', 'tarifa_aplicada'];
    protected $casts = ['entrada' => 'date', 'salida' => 'date', 'tarifa_aplicada' => 'decimal:2',
        'check_in_at' => 'datetime', 'check_out_at' => 'datetime'];

    public function huesped(): BelongsTo { return $this->belongsTo(Huesped::class); }
    public function habitacion(): BelongsTo { return $this->belongsTo(Habitacion::class); }
    public function usuario(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function pagos(): HasMany { return $this->hasMany(Pago::class); }

    // MySQL y SQLite deben guardar exactamente YYYY-MM-DD, sin una hora que afecte los cruces.
    public function setEntradaAttribute($fecha): void
    {
        $this->attributes['entrada'] = $this->asDateTime($fecha)->toDateString();
    }

    public function setSalidaAttribute($fecha): void
    {
        $this->attributes['salida'] = $this->asDateTime($fecha)->toDateString();
    }

    /** Dos estadías pueden compartir la fecha de salida de una y entrada de la otra. */
    public function scopeEnConflicto(Builder $consulta, string $entrada, string $salida): Builder
    {
        return $consulta->whereIn('estado', ['CONFIRMADA', 'CHECK_IN'])
            ->where('entrada', '<', $salida)->where('salida', '>', $entrada);
    }

    public function noches(): int { return (int) $this->entrada->diffInDays($this->salida); }
    public function total(): int { return $this->noches() * Dinero::centimos($this->tarifa_aplicada); }

    public function abonado(): int
    {
        return Dinero::centimos($this->pagos()->where('estado', 'VIGENTE')->sum('monto'));
    }

    public function saldo(): int { return $this->total() - $this->abonado(); }
}
