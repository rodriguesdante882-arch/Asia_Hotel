<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Habitacion;
use App\Services\EstadiaService;
use Illuminate\Http\Request;

/** Consulta el inventario por fechas y deriva la confirmación de limpieza al servicio de estadías. */
class RecepcionController extends Controller
{
    public function index(Request $request)
    {
        $entrada = $request->query('entrada', today()->toDateString());
        $salida = $request->query('salida', today()->addDay()->toDateString());
        $filtros = validator(array_merge($request->query(), compact('entrada', 'salida')), [
            'entrada' => 'required|date_format:Y-m-d', 'salida' => 'required|date_format:Y-m-d|after:entrada',
            'piso' => 'nullable|integer|between:1,4', 'categoria' => 'nullable|integer|exists:categorias_habitacion,id',
        ])->validate();
        $habitaciones = Habitacion::with('categoria')->where('activa', true)
            ->withExists(['reservas as reservada' => fn ($q) => $q->enConflicto($entrada, $salida)])
            ->when($filtros['piso'] ?? null, fn ($q, $piso) => $q->where('piso', $piso))
            ->when($filtros['categoria'] ?? null, fn ($q, $cat) => $q->where('categoria_id', $cat))
            ->orderBy('numero')->get();
        $categorias = Categoria::orderBy('nombre')->get();
        return view('recepcion.panel', compact('habitaciones', 'categorias', 'entrada', 'salida'));
    }

    public function limpieza(Habitacion $habitacion, EstadiaService $servicio, Request $request)
    {
        $servicio->confirmarLimpieza($habitacion, $request->user());
        return back()->with('ok', 'Limpieza confirmada. La habitación está lista para un nuevo ingreso.');
    }
}
