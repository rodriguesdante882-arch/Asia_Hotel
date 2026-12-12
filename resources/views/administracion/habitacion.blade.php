@extends('layouts.app')
@section('title','Habitación')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Administración</p>
        <h1>{{ $habitacion->exists ? 'Editar habitación' : 'Nueva habitación' }}</h1>
    </div>
</header>
<form class="sheet" method="post" action="{{ $habitacion->exists ? route('habitaciones.actualizar',$habitacion) : route('habitaciones.crear') }}">
    @csrf
    @if($habitacion->exists) @method('PUT') @endif
    <div class="fields">
        <x-field name="numero" label="Número de habitación" :value="$habitacion->numero" maxlength="3" required/>
        <x-field name="piso" label="Piso" type="number" min="1" max="4" :value="$habitacion->piso" required/>
        <x-select name="categoria_id" label="Categoría" required>
            @foreach($categorias as $c)
                <option value="{{ $c->id }}" @selected(old('categoria_id',$habitacion->categoria_id)==$c->id)>{{ $c->nombre }}</option>
            @endforeach
        </x-select>
        <x-field name="capacidad" label="Cantidad máxima de personas" type="number" min="1" max="99" :value="$habitacion->capacidad" required/>
        <x-field name="camas" label="Número de camas" type="number" min="1" max="99" :value="$habitacion->camas" required/>
        <x-select name="activa" label="En servicio">
            <option value="1" @selected(old('activa',$habitacion->activa ?? 1)==1)>Sí</option>
            <option value="0" @selected(old('activa',$habitacion->activa ?? 1)==0)>No</option>
        </x-select>
    </div>
    <div class="actions">
        <button class="btn">Guardar habitación</button>
        <a href="{{ route('admin.index') }}">Volver</a>
    </div>
</form>
@if($habitacion->exists)
    <x-eliminar :url="route('habitaciones.eliminar',$habitacion)"/>
@endif
@endsection
