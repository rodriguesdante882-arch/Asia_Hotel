<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Reserva;
use App\Services\Bitacora;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Elimina registros de catálogo sin vínculos y guarda el motivo en la bitácora. */
class BajaCatalogoController extends Controller
{
    public function categoria(Categoria $categoria, Request $request)
    {
        return $this->eliminar($categoria, $request,
            fn () => Habitacion::where('categoria_id', $categoria->id)->exists(), 'admin.index');
    }

    public function habitacion(Habitacion $habitacion, Request $request)
    {
        return $this->eliminar($habitacion, $request, fn () => $habitacion->reservas()->exists(), 'admin.index');
    }

    public function huesped(Huesped $huesped, Request $request)
    {
        return $this->eliminar($huesped, $request,
            fn () => Reserva::where('huesped_id', $huesped->id)->exists(), 'huespedes.index');
    }

    /** Las claves foráneas complementan la comprobación aun ante solicitudes simultáneas. */
    private function eliminar(Model $registro, Request $request, callable $tieneDependencias, string $destino)
    {
        $motivo = $request->validate(['motivo' => 'required|string|min:4|max:200'])['motivo'];
        DB::transaction(function () use ($registro, $request, $tieneDependencias, $motivo) {
            $registro = $registro->newQuery()->whereKey($registro->getKey())->lockForUpdate()->firstOrFail();
            if ($tieneDependencias()) {
                throw ValidationException::withMessages(['motivo' => 'El registro tiene datos asociados y debe conservarse.']);
            }
            Bitacora::anotar($request->user(),'Eliminó registro sin dependencias', $registro, $motivo);
            $registro->delete();
        }, 5);
        return redirect()->route($destino)->with('ok', 'Registro eliminado.');
    }
}
