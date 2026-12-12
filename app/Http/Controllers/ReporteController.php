<?php

namespace App\Http\Controllers;

use App\Services\ReporteService;
use Illuminate\Http\Request;

/** Valida el intervalo y presenta los cobros consolidados y la ocupación actual. */
class ReporteController extends Controller
{
    public function index(Request $request, ReporteService $servicio)
    {
        $datos = validator([
            'desde' => $request->query('desde', today()->startOfMonth()->toDateString()),
            'hasta' => $request->query('hasta', today()->toDateString()),
        ], ['desde' => 'required|date_format:Y-m-d', 'hasta' => 'required|date_format:Y-m-d|after_or_equal:desde'])->validate();
        return view('reportes.index', $datos + $servicio->periodo($datos['desde'], $datos['hasta']));
    }
}
