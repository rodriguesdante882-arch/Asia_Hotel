@extends('layouts.app')
@section('title','Ficha del huésped')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Huéspedes</p>
        <h1>Datos del huésped</h1>
    </div>
</header>
<form class="sheet" method="post" action="{{ route('huespedes.actualizar',$huesped) }}">
    @csrf
    @if($huesped->exists) @method('PUT') @endif
    <div class="fields">
        <x-select name="tipo_documento" label="Tipo de documento" required>
            @foreach(['DNI','CE','PASAPORTE'] as $tipo)
                <option @selected(old('tipo_documento',$huesped->tipo_documento)===$tipo)>{{ $tipo }}</option>
            @endforeach
        </x-select>
        <x-field name="numero_documento" label="Número de documento" :value="$huesped->numero_documento" maxlength="20" required/>
        <x-field name="nombres" label="Nombres" :value="$huesped->nombres" maxlength="80" required/>
        <x-field name="apellidos" label="Apellidos" :value="$huesped->apellidos" maxlength="80" required/>
        <x-field name="telefono" label="Teléfono (opcional)" type="tel" :value="$huesped->telefono" maxlength="20"/>
    </div>
    <div class="actions">
        <button class="btn">Guardar ficha</button>
        <a class="btn light" href="{{ route('huespedes.index') }}">Volver</a>
    </div>
</form>
@if($huesped->exists)
    <x-eliminar :url="route('huespedes.eliminar',$huesped)"/>
@endif
@endsection
