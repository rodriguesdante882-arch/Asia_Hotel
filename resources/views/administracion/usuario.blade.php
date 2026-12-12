@extends('layouts.app')
@section('title','Cuenta de acceso')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Administración</p>
        <h1>{{ $usuario->exists ? 'Editar cuenta' : 'Nueva cuenta' }}</h1>
    </div>
</header>
<form class="sheet" method="post" action="{{ $usuario->exists ? route('usuarios.actualizar',$usuario) : route('usuarios.crear') }}">
    @csrf
    @if($usuario->exists) @method('PUT') @endif
    <div class="fields">
        <x-field name="name" label="Nombre del operador" :value="$usuario->name" maxlength="100" required/>
        <x-field name="email" label="Correo de acceso y contacto" type="email" :value="$usuario->email" required/>
        <x-field name="telefono" label="Teléfono de contacto" type="tel" :value="$usuario->telefono" maxlength="25" help="Se muestra en la constancia que emite esta cuenta. Puede incluir +51."/>
        <x-select name="rol" label="Rol">
            @foreach(['recepcionista','administrador'] as $rol)
                <option value="{{ $rol }}" @selected(old('rol',$usuario->rol)===$rol)>{{ ucfirst($rol) }}</option>
            @endforeach
        </x-select>
        <x-select name="activo" label="Cuenta activa">
            <option value="1" @selected(old('activo',$usuario->activo ?? 1)==1)>Sí</option>
            <option value="0" @selected(old('activo',$usuario->activo ?? 1)==0)>No</option>
        </x-select>
        <x-field name="password" label="Contraseña" type="password" autocomplete="new-password" minlength="8" maxlength="72" :help="$usuario->exists ? 'Dejar vacío para conservar la actual.' : 'Mínimo 8 caracteres.'"/>
        <x-field name="password_confirmation" label="Repetir contraseña" type="password" autocomplete="new-password"/>
    </div>
    <div class="actions">
        <button class="btn">Guardar cuenta</button>
        <a href="{{ route('admin.index') }}">Volver</a>
    </div>
</form>
@endsection
