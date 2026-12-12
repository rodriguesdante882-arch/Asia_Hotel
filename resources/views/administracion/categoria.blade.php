@extends('layouts.app')
@section('title','Categoría de habitación')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Administración</p>
        <h1>{{ $categoria->exists ? 'Editar categoría' : 'Nueva categoría' }}</h1>
    </div>
</header>
<form class="sheet" method="post" action="{{ $categoria->exists ? route('categorias.actualizar',$categoria) : route('categorias.crear') }}">
    @csrf
    @if($categoria->exists) @method('PUT') @endif
    <div class="fields">
        <x-field name="nombre" label="Nombre de categoría" :value="$categoria->nombre" maxlength="40" required/>
        <x-field name="tarifa_base" label="Tarifa por noche (S/)" :value="$categoria->tarifa_base" type="number" min="0.01" step="0.01" required/>
        <x-select name="activa" label="Disponible para nuevas reservas">
            <option value="1" @selected(old('activa',$categoria->activa ?? 1)==1)>Sí</option>
            <option value="0" @selected(old('activa',$categoria->activa ?? 1)==0)>No</option>
        </x-select>
    </div>
    <div class="actions">
        <button class="btn">Guardar categoría</button>
        <a href="{{ route('admin.index') }}">Volver</a>
    </div>
</form>
@if($categoria->exists)
    <x-eliminar :url="route('categorias.eliminar',$categoria)"/>
@endif
@endsection
