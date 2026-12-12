<!doctype html>
<html lang="es-PE">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Habitaciones · Asia Hotel</title><link rel="stylesheet" href="{{ asset('assets/hotel.css') }}"></head>
<body><main class="public-hotel">
<header class="heading"><div><p class="eyebrow"><a href="{{ route('inicio') }}">← Asia Hotel · Inicio</a></p><h1>Nuestras habitaciones</h1><p>Explora el hotel por tipo de habitación y piso.</p></div><a class="btn light" href="{{ route('login') }}">Ingresar al sistema</a></header>
<x-alerts/>
<form class="box filters" method="get" action="{{ route('publico.habitaciones') }}">
    <x-select name="tipo" label="Tipo de habitación"><option value="">Todas</option>@foreach(['Simple','Matrimonial'] as $t)<option value="{{ $t }}" @selected($tipo===$t)>{{ $t }}</option>@endforeach</x-select>
    <x-select name="piso" label="Piso"><option value="">Todos los pisos</option>@for($n=1;$n<=4;$n++)<option value="{{ $n }}" @selected((string)$piso===(string)$n)>Piso {{ $n }}</option>@endfor</x-select>
    <x-field name="entrada" label="Entrada" type="date" :value="$entrada" :min="today()->toDateString()" required/>
    <x-field name="salida" label="Salida" type="date" :value="$salida" required/>
    <x-field name="personas" label="Personas" type="number" :value="$personas" min="1" max="99" required/>
    <x-select name="disponibles" label="Mostrar"><option value="0" @selected(!$soloLibres)>Todas las habitaciones</option><option value="1" @selected($soloLibres)>Solo disponibles</option></x-select>
    <button class="btn">Filtrar habitaciones</button><a href="{{ route('publico.habitaciones') }}">Limpiar filtros</a>
</form>
<h2>{{ $soloLibres ? 'Habitaciones disponibles' : 'Catálogo de habitaciones' }} ({{ $habitaciones->count() }})</h2>
<p class="muted">La disponibilidad se calcula para las fechas indicadas. Comunícate con recepción para confirmar tu reserva.</p>
<div class="public-rooms">
@forelse($habitaciones as $h)
    @php($libre = $h->activa && $h->categoria->activa && $h->estado_operativo === 'DISPONIBLE' && $h->cruces == 0)
    <article class="box"><p class="eyebrow">Habitación {{ $h->numero }} · Piso {{ $h->piso }}</p><h2>{{ $h->categoria->nombre }}</h2><p>Capacidad para {{ $h->capacidad }} persona(s) · {{ $h->camas }} cama(s)</p><p class="room-price">S/ {{ $h->categoria->tarifa_base }} <small>por noche</small></p><p class="pill">{{ $libre ? 'Disponible para estas fechas' : 'No disponible para estas fechas' }}</p><p><a class="btn light" href="#recepcion">Contactar con recepción</a></p></article>
@empty
    <div class="box"><h3>{{ $soloLibres ? 'No hay habitaciones disponibles' : 'No hay habitaciones que coincidan con los filtros' }}</h3><p>Prueba con otros filtros o consulta con recepción.</p></div>
@endforelse
</div>
<section id="recepcion" class="box"><p class="eyebrow">Contacto del hotel</p><h2>Recepción</h2><p class="muted">Comunícate directamente por correo o teléfono.</p>
@forelse($recepcionistas as $indice => $persona)
    <article class="contact-person"><h3>{{ $persona->name }}</h3>
        {{-- Ficha de contacto de solo lectura. Solo Administración puede modificarla. --}}
        <div class="fields">
            <div class="field"><label for="correo-recepcion-{{ $indice }}">Correo de recepción</label><input id="correo-recepcion-{{ $indice }}" type="email" value="{{ $persona->email }}" readonly></div>
            <div class="field"><label for="telefono-recepcion-{{ $indice }}">Teléfono de recepción</label><input id="telefono-recepcion-{{ $indice }}" type="text" value="{{ $persona->telefono ?: 'Pendiente de registrar' }}" readonly></div>
        </div>
        <div class="actions"><a class="btn" href="mailto:{{ $persona->email }}">Escribir correo</a>@if($persona->telefono)<a class="btn light" href="tel:{{ preg_replace('/[^+0-9]/', '', $persona->telefono) }}">Llamar a recepción</a>@endif</div>
    </article>
@empty
    <p>El hotel todavía no ha configurado un contacto de recepción.</p>
@endforelse
</section>
</main></body></html>
