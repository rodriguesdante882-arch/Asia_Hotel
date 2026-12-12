<?php

namespace App\Http\Controllers;

use App\Models\Huesped;
use App\Services\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Busca, crea y actualiza la ficha de identificación de cada huésped. */
class HuespedController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->validate(['q' => 'nullable|string|max:100'])['q'] ?? '';
        $huespedes = Huesped::when($busqueda !== '', function ($q) use ($busqueda) {
            $q->where(function ($sub) use ($busqueda) {
                foreach (['nombres', 'apellidos', 'numero_documento'] as $campo) {
                    $sub->orWhere($campo, 'like', '%'.$busqueda.'%');
                }
            });
        })->orderBy('apellidos')->paginate(20)->withQueryString();
        return view('huespedes.index', compact('huespedes', 'busqueda'));
    }

    public function formulario(?Huesped $huesped = null)
    {
        return view('huespedes.form', ['huesped' => $huesped ?? new Huesped]);
    }

    public function guardar(Request $request, ?Huesped $huesped = null)
    {
        $huesped ??= new Huesped;
        $tipo = $request->input('tipo_documento');
        $regla = Rule::unique('huespedes', 'numero_documento')->where('tipo_documento', is_string($tipo) ? $tipo : '');
        if ($huesped->exists) { $regla->ignore($huesped); }
        $datos = $request->validate([
            'tipo_documento' => 'required|in:DNI,CE,PASAPORTE',
            'numero_documento' => ['required', 'string', $tipo === 'DNI' ? 'regex:/^\d{8}$/' : 'regex:/^[A-Za-z0-9-]{3,20}$/', $regla],
            'nombres' => 'required|string|max:80', 'apellidos' => 'required|string|max:80', 'telefono' => 'nullable|string|max:20',
        ]);
        DB::transaction(function () use ($huesped, $datos, $request) {
            $huesped->fill($datos)->save();
            Bitacora::anotar($request->user(), 'Guardó ficha de huésped', $huesped);
        });
        return redirect()->route('huespedes.index')->with('ok', 'Ficha de huésped guardada.');
    }
}
