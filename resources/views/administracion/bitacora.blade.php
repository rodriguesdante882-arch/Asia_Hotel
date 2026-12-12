@extends('layouts.app')
@section('title','Bitácora')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Administración</p>
        <h1>Bitácora</h1>
    </div>
    <a href="{{ route('admin.index') }}">Volver a administración</a>
</header>
<section class="box">
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Operador</th>
                    <th>Acción</th>
                    <th>Registro</th>
                    <th>Detalle o motivo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movimientos as $m)
                    <tr>
                        <td>{{ $m->fecha }}</td>
                        <td>{{ $m->operador }}</td>
                        <td>{{ $m->accion }}</td>
                        <td>{{ $m->entidad }} #{{ $m->entidad_id }}</td>
                        <td>{{ $m->detalle ?: '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Aún no hay movimientos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pager :items="$movimientos"/>
</section>
@endsection
