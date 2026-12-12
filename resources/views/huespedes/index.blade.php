@extends('layouts.app')
@section('title','Huéspedes')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Recepción</p>
        <h1>Huéspedes</h1>
    </div>
    <a class="btn" href="{{ route('reservas.nueva') }}">Nueva reserva con datos del huésped</a>
</header>
<form class="box filters" method="get">
    <x-field name="q" label="Buscar por documento, nombre o apellido" :value="$busqueda"/>
    <div>
        <button class="btn light">Buscar</button>
    </div>
</form>
<section class="box">
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Huésped</th>
                    <th>Documento</th>
                    <th>Teléfono</th>
                    <th>Ficha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($huespedes as $h)
                    <tr>
                        <td>{{ $h->nombreCompleto() }}</td>
                        <td>{{ $h->tipo_documento }} {{ $h->numero_documento }}</td>
                        <td>{{ $h->telefono ?: '—' }}</td>
                        <td>
                            <a href="{{ route('huespedes.editar',$h) }}">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No se encontraron huéspedes.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pager :items="$huespedes"/>
</section>
@endsection
