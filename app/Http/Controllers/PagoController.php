<?php

namespace App\Http\Controllers;

use App\Http\Requests\PagoRequest;
use App\Models\Pago;
use App\Models\Reserva;
use App\Services\PagoService;
use Illuminate\Http\Request;

/** Recibe cobros y anulaciones autorizadas. PagoService actualiza el historial y comprueba el saldo. */
class PagoController extends Controller
{
    public function guardar(PagoRequest $request, Reserva $reserva, PagoService $servicio)
    {
        $servicio->registrar($reserva, $request->validated(), $request->user());
        return back()->with('ok', 'Pago registrado. El saldo está actualizado.');
    }

    public function anular(Request $request, Pago $pago, PagoService $servicio)
    {
        $datos = $request->validate(['motivo' => 'required|string|min:4|max:200']);
        $servicio->anular($pago, $datos['motivo'], $request->user());
        return back()->with('ok', 'Pago anulado. El detalle queda en la bitácora.');
    }
}
