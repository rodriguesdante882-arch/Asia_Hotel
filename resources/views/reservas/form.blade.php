@extends('layouts.app')
@section('title','Formulario de reserva')
@section('contenido')
@php($edicion = $reserva->exists)
<header class="heading">
    <div>
        <p class="eyebrow">Reservas</p>
        <h1>{{ $edicion ? 'Reprogramar reserva' : 'Nueva reserva' }}</h1>
    </div>
    <a href="{{ route('panel') }}">Volver a disponibilidad</a>
</header>
<div class="columns">
    <form class="sheet" method="post" data-cotizacion
        data-tarifa="{{ $edicion ? $reserva->tarifa_aplicada : '' }}" data-abonado="{{ $edicion ? \App\Services\Dinero::decimal($reserva->abonado()) : 0 }}"
        action="{{ $edicion ? route('reservas.actualizar',$reserva) : route('reservas.crear') }}">
        @csrf
        @if($edicion) @method('PUT') @else
            <input type="hidden" name="clave_solicitud" value="{{ old('clave_solicitud',(string) \Illuminate\Support\Str::uuid()) }}">
        @endif
        <h2>Datos de la estadía</h2>
        @if(!$edicion)
            <h2>Datos del huésped</h2>
            <p class="muted">Completa sus datos aquí para confirmar la reserva.</p>
            <div class="fields">
                <x-select name="tipo_documento" label="Tipo de documento" required>
                    @foreach(['DNI','CE','PASAPORTE'] as $tipo)
                        <option value="{{ $tipo }}" @selected(old('tipo_documento','DNI')===$tipo)>{{ $tipo }}</option>
                    @endforeach
                </x-select>
                <x-field name="numero_documento" label="Número de documento" maxlength="20" required/>
                <x-field name="nombres" label="Nombres" maxlength="80" required/>
                <x-field name="apellidos" label="Apellidos" maxlength="80" required/>
                <x-field name="telefono" label="Teléfono del huésped (opcional)" type="tel" maxlength="20"/>
            </div>
        @else
            <p>{{ $reserva->huesped->nombreCompleto() }} · {{ $reserva->codigo }}</p>
        @endif
        <div class="fields">
            <x-field name="entrada" label="Fecha de entrada" type="date" :value="$reserva->entrada?->toDateString() ?? request('entrada', today()->toDateString())" required/>
            <x-field name="salida" label="Fecha de salida" type="date" :value="$reserva->salida?->toDateString() ?? request('salida', today()->addDay()->toDateString())" required/>
            <x-select name="habitacion_id" label="Habitación disponible" required>
                <option value="">Seleccionar habitación</option>

            </x-select>
            <x-field name="cantidad_personas" label="Cantidad de personas" type="number" min="1" max="99" :value="$reserva->cantidad_personas ?? 1" required/>
        </div>
        @if(!$edicion)
            <h2>Adelanto opcional</h2>
            <div class="fields">
                <x-field name="adelanto" label="Importe (S/)" type="number" step="0.01" min="0" value="0"/>
                <x-select name="metodo" label="Medio de pago" data-metodo>
                    <option value="EFECTIVO">Efectivo</option>
                    <option value="YAPE" @selected(old('metodo')==='YAPE')>Yape</option>
                </x-select>
                <x-field name="referencia" label="N.º de operación Yape" maxlength="60" help="Verifique el abono en la cuenta del hotel."/>
            </div>
        @else
            <div class="fields">
                <x-field name="motivo" label="Motivo de la reprogramación" maxlength="200" required/>
            </div>
        @endif
        <p class="muted" data-disponibilidad-aviso aria-live="polite"></p>
        <noscript>Activa JavaScript para consultar y seleccionar una habitación disponible.</noscript>
        <script type="application/json" id="habitaciones-opciones">{!! json_encode($opciones, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
        <input type="hidden" id="habitacion-inicial" value="{{ old('habitacion_id',$reserva->habitacion_id ?? request('habitacion_id')) }}">
        <button class="btn">{{ $edicion ? 'Guardar reprogramación' : 'Confirmar reserva' }}</button>
    </form>
    <aside class="summary" aria-live="polite">
        <p class="eyebrow">Importe de la estadía</p>
        <h2>Cotización</h2>
        <dl>
            <div>
                <dt>Noches</dt>
                <dd id="calculo-noches">—</dd>
            </div>
            <div>
                <dt>Tarifa por noche</dt>
                <dd id="calculo-tarifa">—</dd>
            </div>
            <div>
                <dt>Total</dt>
                <dd id="calculo-total">—</dd>
            </div>
            <div>
                <dt>Saldo</dt>
                <dd class="total" id="calculo-saldo">—</dd>
            </div>
        </dl>
        <small class="muted">{{ $edicion ? 'Se conserva la tarifa pactada en la reserva original.' : 'La disponibilidad se verifica al confirmar.' }}</small>
    </aside>
</div>
@endsection
