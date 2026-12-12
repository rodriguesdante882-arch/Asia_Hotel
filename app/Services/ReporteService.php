<?php

namespace App\Services;

use App\Models\Habitacion;
use App\Models\Pago;
use App\Models\Reserva;
use Carbon\CarbonImmutable;

class ReporteService
{
    /** Los cobros corresponden al día del pago. Las reservas se agrupan por llegada pactada. */
    public function periodo(string $desde, string $hasta): array
    {
        $inicio = CarbonImmutable::parse($desde)->startOfDay();
        $fin = CarbonImmutable::parse($hasta)->addDay()->startOfDay();
        $pagos = Pago::with('reserva')->where('estado', 'VIGENTE')
            ->where('fecha_pago', '>=', $inicio)->where('fecha_pago', '<', $fin);
        $porMetodo = (clone $pagos)->selectRaw('metodo, SUM(monto) as importe')->groupBy('metodo')->pluck('importe', 'metodo');
        $reservas = Reserva::whereBetween('entrada',[$desde, $hasta])->where('estado', '<>', 'CANCELADA')->get();
        // Ocupación en vivo: se mide con el estado físico, independiente del período de cobros.
        $activas = Habitacion::where('activa', true);
        return [
            'efectivo' => Dinero::centimos($porMetodo['EFECTIVO'] ?? 0), 'yape' => Dinero::centimos($porMetodo['YAPE'] ?? 0),
            'previsto' => $reservas->sum(fn (Reserva $r) => $r->total()), 'llegadas' => $reservas->count(),
            'ocupadas' => (clone $activas)->where('estado_operativo', 'OCUPADA')->count(), 'inventario' => $activas->count(),
            'pagos' => $pagos->latest('fecha_pago')->latest('id')->paginate(25)->withQueryString(),
        ];
    }
}
