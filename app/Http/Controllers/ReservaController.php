<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservaRequest;
use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Reserva;
use App\Services\EstadiaService;
use App\Services\ReservaService;
use Illuminate\Http\Request;

/** Coordina las pantallas y acciones de la reserva. Los servicios validan las reglas del hotel. */
class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate(['q' => 'nullable|string|max:100', 'estado' => 'nullable|in:CONFIRMADA,CHECK_IN,FINALIZADA,CANCELADA', 'vista' => 'nullable|in:activas,historial']);
        $historial = $request->input('vista') === 'historial';
        $reservas = Reserva::with(['habitacion', 'huesped'])
            ->when(!$historial, fn ($q) => $q->whereIn('estado', ['CONFIRMADA', 'CHECK_IN']))
            ->when($filtros['estado'] ?? null, fn ($q, $e) => $q->where('estado', $e))
            ->when($filtros['q'] ?? null, function ($q, $texto) {
                $patron = '%'.$texto.'%';
                $q->where(fn ($sub) => $sub->where('codigo', 'like', $patron)
                    ->orWhereHas('huesped', fn ($h) => $h->where('numero_documento', 'like', $patron)
                        ->orWhere('apellidos', 'like', $patron)->orWhere('nombres', 'like', $patron))
                    ->orWhereHas('habitacion', fn ($h) => $h->where('numero', 'like', $patron)));
            })->latest('id')->paginate(20)->withQueryString();
        return view('reservas.index', compact('reservas', 'historial'));
    }

    public function formulario(?Reserva $reserva = null)
    {
        $reserva ??= new Reserva;
        $habitaciones = Habitacion::with(['categoria', 'reservas' => fn ($q) => $q->whereIn('estado', ['CONFIRMADA', 'CHECK_IN'])->where('id', '<>', $reserva->id ?? 0)])->where('estado_operativo', 'DISPONIBLE')->where('activa', true)
            ->whereHas('categoria', fn ($q) => $q->where('activa', true))->orderBy('numero')->get();
        $opciones = $habitaciones->map(fn ($h) => [
            'id' => $h->id, 'numero' => $h->numero, 'categoria' => $h->categoria->nombre,
            'capacidad' => $h->capacidad, 'tarifa' => $h->categoria->tarifa_base,
            'reservas' => $h->reservas->map(fn ($r) => ['entrada' => $r->entrada->toDateString(), 'salida' => $r->salida->toDateString()])->values(),
        ])->values();
        return view('reservas.form', compact('reserva', 'habitaciones', 'opciones'));
    }

    public function crear(ReservaRequest $request, ReservaService $servicio)
    {
        $reserva = $servicio->crear($request->validated(), $request->user());
        return redirect()->route('reservas.ver', $reserva)->with('ok', 'Reserva confirmada.');
    }

    public function actualizar(ReservaRequest $request, Reserva $reserva, ReservaService $servicio)
    {
        $servicio->reprogramar($reserva, $request->validated(), $request->user());
        return redirect()->route('reservas.ver', $reserva)->with('ok', 'Fechas y habitación actualizadas.');
    }

    public function ver(Reserva $reserva)
    {
        $reserva->load(['habitacion.categoria', 'huesped', 'usuario', 'pagos.usuario']);
        $movimientos = \Illuminate\Support\Facades\DB::table('movimientos as m')
            ->join('users as u', 'u.id', '=', 'm.user_id')
            ->where(function ($q) use ($reserva) {
                $q->where(fn ($s) => $s->where('m.entidad', 'reservas')->where('m.entidad_id', $reserva->id))
                  ->orWhere(fn ($s) => $s->where('m.entidad', 'pagos')->whereIn('m.entidad_id', $reserva->pagos->pluck('id')));
            })->select('m.*', 'u.name as operador')->orderByDesc('m.id')->get();
        return view('reservas.ver', compact('reserva', 'movimientos'));
    }

    public function constancia(Request $request, Reserva $reserva)
    {
        $reserva->load(['habitacion', 'huesped', 'pagos']);
        // La cuenta que abre el comprobante es quien lo emite en esta impresión.
        $emisor = $request->user();
        return view('reservas.constancia', compact('reserva', 'emisor'));
    }

    public function cancelar(Request $request, Reserva $reserva, ReservaService $servicio)
    {
        $datos = $request->validate(['motivo' => 'required|string|min:4|max:200']);
        $servicio->cancelar($reserva, $datos['motivo'], $request->user());
        return back()->with('ok', 'Reserva cancelada. Se conservó el historial.');
    }

    public function ingreso(Request $request, Reserva $reserva, EstadiaService $servicio)
    {
        $servicio->ingresar($reserva, $request->user());
        return back()->with('ok', 'Ingreso registrado.');
    }

    public function salida(Request $request, Reserva $reserva, EstadiaService $servicio)
    {
        $servicio->salir($reserva, $request->user());
        return back()->with('ok', 'Salida registrada. La habitación pasó a limpieza.');
    }
}
