<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Habitacion;
use App\Models\User;
use App\Services\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Mantiene categorías, tarifas, habitaciones y cuentas de acceso desde el panel administrativo. */
class AdministracionController extends Controller
{
    public function index()
    {
        return view('administracion.index', [
            'categorias' => Categoria::orderBy('nombre')->get(),
            'habitaciones' => Habitacion::with('categoria')->orderBy('numero')->get(),
            'usuarios' => User::orderBy('name')->get(),
        ]);
    }

    public function formularioCategoria(?Categoria $categoria = null)
    {
        return view('administracion.categoria', ['categoria' => $categoria ?? new Categoria]);
    }

    public function guardarCategoria(Request $request, ?Categoria $categoria = null)
    {
        $categoria ??= new Categoria;
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:40', Rule::unique('categorias_habitacion')->ignore($categoria)],
            'tarifa_base' => 'required|numeric|decimal:0,2|gt:0|max:99999999.99', 'activa' => 'required|boolean',
        ]);
        DB::transaction(function () use ($categoria, $datos, $request) {
            $categoria->fill($datos)->save();
            Bitacora::anotar($request->user(),'Guardó categoría y tarifa', $categoria);
        });
        return $this->volver();
    }

    public function formularioHabitacion(?Habitacion $habitacion = null)
    {
        return view('administracion.habitacion', ['habitacion' => $habitacion ?? new Habitacion,
            'categorias' => Categoria::orderBy('nombre')->get()]);
    }

    public function guardarHabitacion(Request $request, ?Habitacion $habitacion = null)
    {
        $habitacion ??= new Habitacion;
        $datos = $request->validate([
            'numero' => ['required', 'regex:/^[1-4][0-9]{2}$/', Rule::unique('habitaciones')->ignore($habitacion)],
            'piso' => 'required|integer|between:1,4', 'camas' => 'required|integer|between:1,99',
            'capacidad' => 'required|integer|between:1,99', 'categoria_id' => 'required|exists:categorias_habitacion,id',
            'activa' => 'required|boolean',
        ]);
        if ((int) $datos['numero'][0] !== (int) $datos['piso']) {
            throw ValidationException::withMessages(['numero' => 'El primer dígito debe coincidir con el piso.']);
        }
        DB::transaction(function () use ($habitacion, $datos, $request) {
            // El bloqueo de categoría evita crear dos matrimoniales a la vez sobre el límite.
            $categoriaElegida = Categoria::whereKey($datos['categoria_id'])->lockForUpdate()->firstOrFail();
            if ($categoriaElegida->nombre === 'Matrimonial' && Habitacion::where('piso', $datos['piso'])
                ->where('categoria_id', $categoriaElegida->id)->where('id', '<>', $habitacion->id ?? 0)->count() >= 2) {
                throw ValidationException::withMessages(['categoria_id' => 'Cada piso admite como máximo dos habitaciones matrimoniales.']);
            }
            if ($habitacion->exists) {
                $habitacion = Habitacion::whereKey($habitacion->id)->lockForUpdate()->firstOrFail();
                $abiertas = $habitacion->reservas()->whereIn('estado',['CONFIRMADA', 'CHECK_IN']);
                if ((!$datos['activa'] && $abiertas->exists()) || (int) $abiertas->max('cantidad_personas') > (int) $datos['capacidad']) {
                    throw ValidationException::withMessages(['capacidad' => 'Los cambios afectan una reserva abierta. Reprográmela primero.']);
                }
            }
            $habitacion->fill($datos)->save();
            Bitacora::anotar($request->user(),'Guardó habitación', $habitacion);
        }, 5);
        return $this->volver();
    }

    public function formularioUsuario(?User $usuario = null)
    {
        return view('administracion.usuario', ['usuario' => $usuario ?? new User]);
    }

    public function guardarUsuario(Request $request, ?User $usuario = null)
    {
        $usuario ??= new User;
        $datos = $request->validate([
            'name' => 'required|string|max:100', 'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($usuario)],
            'telefono' => ['nullable', 'string', 'max:25', 'regex:/^[+0-9() .-]{6,25}$/'],
            'rol' => 'required|in:administrador,recepcionista', 'activo' => 'required|boolean',
            'password' => [$usuario->exists ? 'nullable' : 'required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);
        if ($usuario->is($request->user()) && (!$datos['activo'] || $datos['rol'] !== 'administrador')) {
            throw ValidationException::withMessages(['rol' => 'Conserve su cuenta administrativa activa para gestionar el sistema.']);
        }
        if (blank($datos['password'] ?? null)) { unset($datos['password']); }
        unset($datos['password_confirmation']);
        DB::transaction(function () use ($usuario, $datos, $request) {
            $usuario->fill($datos)->save();
            Bitacora::anotar($request->user(),'Guardó cuenta de acceso', $usuario);
        });
        return $this->volver();
    }

    public function bitacora()
    {
        $movimientos = DB::table('movimientos as m')->join('users as u', 'u.id', '=', 'm.user_id')
            ->select('m.*', 'u.name as operador')->latest('m.id')->paginate(30);
        return view('administracion.bitacora', compact('movimientos'));
    }

    private function volver()
    {
        return redirect()->route('admin.index')->with('ok', 'Cambios guardados.');
    }
}
