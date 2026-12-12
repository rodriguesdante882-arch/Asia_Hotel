@extends('layouts.app')
@section('title','Reservas')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Recepción</p>
        <h1>Reservas</h1>
    </div>
    <a class="btn" href="{{ route('reservas.nueva') }}">+ Nueva reserva</a>
</header>
<nav class="actions" aria-label="Vista de reservas">
    <a class="btn {{ $historial ? 'light' : '' }}" href="{{ route('reservas.index') }}">Reservas activas</a>
    <a class="btn {{ $historial ? '' : 'light' }}" href="{{ route('reservas.index',['vista'=>'historial']) }}">Historial de reservas</a>
</nav>
<h2>{{ $historial ? 'Historial completo de reservas' : 'Reservas activas' }}</h2>
<form class="box filters" method="get">
    <input type="hidden" name="vista" value="{{ $historial ? 'historial' : 'activas' }}">
    <x-field name="q" label="Código, huésped o habitación" :value="request('q')"/>
    <x-select name="estado" label="Estado">
        <option value="">Todos</option>
        @foreach(($historial ? ['CONFIRMADA','CHECK_IN','FINALIZADA','CANCELADA'] : ['CONFIRMADA','CHECK_IN']) as $e)
            <option value="{{ $e }}" @selected(request('estado')===$e)>{{ __('hotel.'.$e) }}</option>
        @endforeach
    </x-select>
    <div>
        <button class="btn light">Buscar reservas</button>
    </div>
</form>
<section class="box">
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Habitación</th>
                    <th>Huésped</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Estado</th>
                    <th>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservas as $r)
                    <tr>
                        <td>{{ $r->codigo }}</td>
                        <td>{{ $r->habitacion->numero }}</td>
                        <td>{{ $r->huesped->nombreCompleto() }}</td>
                        <td>{{ $r->entrada->format('d/m/Y') }}</td>
                        <td>{{ $r->salida->format('d/m/Y') }}</td>
                        <td>
                            <span class="pill">{{ __('hotel.'.$r->estado) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('reservas.ver',$r) }}">Ver reserva</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No hay reservas que coincidan con la búsqueda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pager :items="$reservas"/>
</section>
@endsection
