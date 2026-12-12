@extends('layouts.app')
@section('title','Disponibilidad')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Recepción</p>
        <h1>Disponibilidad</h1>
        <p class="muted">Consulta las fechas de la estadía y el estado actual de cada habitación.</p>
    </div>
    <a class="btn" href="{{ route('reservas.nueva',['entrada'=>$entrada,'salida'=>$salida]) }}">+ Nueva reserva</a>
</header>
@php
        $libres = $habitaciones->filter(fn ($h) => !$h->reservada && $h->categoria->activa)->count();
@endphp
<div class="kpis">
    <div class="kpi dark">
        <small>Libres en el período</small>
        <strong>{{ $libres }}</strong>
    </div>
    <div class="kpi">
        <small>Con reserva en el período</small>
        <strong>{{ $habitaciones->where('reservada',true)->count() }}</strong>
    </div>
    <div class="kpi">
        <small>Ocupadas ahora</small>
        <strong>{{ $habitaciones->where('estado_operativo','OCUPADA')->count() }}</strong>
    </div>
    <div class="kpi">
        <small>En limpieza ahora</small>
        <strong>{{ $habitaciones->where('estado_operativo','LIMPIEZA')->count() }}</strong>
    </div>
</div>
<form class="box filters" method="get" action="{{ route('panel') }}">
    <x-field name="entrada" label="Entrada" type="date" :value="$entrada" required/>
    <x-field name="salida" label="Salida" type="date" :value="$salida" required/>
    <x-select name="piso" label="Piso">
        <option value="">Todos</option>
        @for($i=1;$i<=4;$i++)
            <option value="{{ $i }}" @selected(request('piso')==$i)>{{ $i }}</option>
        @endfor
    </x-select>
    <x-select name="categoria" label="Categoría">
        <option value="">Todas</option>
        @foreach($categorias as $c)
            <option value="{{ $c->id }}" @selected(request('categoria')==$c->id)>{{ $c->nombre }}</option>
        @endforeach
    </x-select>
    <button class="btn light">Consultar</button>
</form>
@forelse($habitaciones->groupBy('piso') as $piso=>$lista)
    <section class="floor">
        <h2>Piso {{ $piso }}</h2>
        <div class="roomgrid">
            @foreach($lista as $h)
                <article @class(['room','blocked'=>$h->reservada || !$h->categoria->activa])>
                    <div class="roomhead">
                        <strong class="num">{{ $h->numero }}</strong>
                        <span class="pill">{{ $h->reservada ? 'Reservada' : ($h->categoria->activa ? 'Libre' : 'Inactiva') }}</span>
                    </div>
                    <span>{{ $h->categoria->nombre }}</span>
                    <small>S/ {{ $h->categoria->tarifa_base }} por noche</small>
                    <small>Ahora · {{ ucfirst(strtolower($h->estado_operativo)) }}</small>
                    @if(!$h->reservada && $h->categoria->activa && $entrada>=today()->toDateString())
                        <a href="{{ route('reservas.nueva',['habitacion_id'=>$h->id,'entrada'=>$entrada,'salida'=>$salida]) }}">Reservar habitación</a>
                    @endif
                    @if($h->estado_operativo==='LIMPIEZA')
                        <form method="post" action="{{ route('habitaciones.limpieza',$h) }}">
                            @csrf
                            <button class="linkbtn">Confirmar limpieza</button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@empty
    <p class="empty">No hay habitaciones activas con esos filtros.</p>
@endforelse
@endsection
