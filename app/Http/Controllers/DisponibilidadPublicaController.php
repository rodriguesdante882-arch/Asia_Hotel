<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\User;
use Illuminate\Http\Request;

/** Catálogo público: nunca consulta ni devuelve nombres de huéspedes o pagos. */
class DisponibilidadPublicaController extends Controller
{
    public function index(Request $request)
    {
        $datos = $request->validate([
            'entrada' => 'nullable|date_format:Y-m-d|after_or_equal:today',
            'salida' => 'nullable|date_format:Y-m-d|after:entrada|required_with:entrada',
            'personas' => 'nullable|integer|min:1|max:99',
            'tipo' => 'nullable|in:Simple,Matrimonial',
            'piso' => 'nullable|integer|between:1,4',
            'disponibles' => 'nullable|boolean',
        ]);
        $entrada = $datos['entrada'] ?? today()->toDateString();
        $salida = $datos['salida'] ?? today()->addDay()->toDateString();
        if ($salida <= $entrada) {
            throw \Illuminate\Validation\ValidationException::withMessages(['salida' => 'Seleccione una salida posterior a la entrada.']);
        }
        $personas = $datos['personas'] ?? 1;
        // El acceso desde la portada permite elegir todas o solo libres.
        $soloLibres = (bool) ($datos['disponibles'] ?? $request->routeIs('publico.disponibilidad'));
        $tipo = $datos['tipo'] ?? '';
        $piso = $datos['piso'] ?? '';
        $consulta = Habitacion::with('categoria')
            ->withCount(['reservas as cruces' => fn ($q) => $q->enConflicto($entrada, $salida)])
            ->when($tipo, fn ($q) => $q->whereHas('categoria', fn ($c) => $c->where('nombre', $tipo)))
            ->when($piso, fn ($q) => $q->where('piso', $piso))
            ->where('capacidad', '>=', $personas);
        if ($soloLibres) {
            $consulta->where('activa', true)->where('estado_operativo', 'DISPONIBLE')
                ->whereHas('categoria', fn ($q) => $q->where('activa', true))
                ->whereDoesntHave('reservas', fn ($q) => $q->enConflicto($entrada, $salida));
        }
        $habitaciones = $consulta->orderBy('piso')->orderBy('numero')->get();
        $recepcionistas = User::where('activo', true)->where('rol', 'recepcionista')
            ->orderBy('name')->get(['name', 'email', 'telefono']);
        return view('publico.disponibilidad', compact('habitaciones', 'recepcionistas', 'entrada', 'salida', 'personas', 'soloLibres', 'tipo', 'piso'));
    }
}
