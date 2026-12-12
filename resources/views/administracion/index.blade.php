@extends('layouts.app')
@section('title','Administración')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Control del hotel</p>
        <h1>Administración</h1>
    </div>
    <a class="btn light" href="{{ route('admin.bitacora') }}">Ver bitácora</a>
</header>
<section class="box">
    <div class="subhead">
        <h2>Categorías y tarifas</h2>
        <a class="btn small" href="{{ route('categorias.nueva') }}">+ Categoría</a>
    </div>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th>Tarifa por noche</th>
                    <th>Estado</th>
                    <th>
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($categorias as $c)
                    <tr>
                        <td>{{ $c->nombre }}</td>
                        <td>S/ {{ $c->tarifa_base }}</td>
                        <td>{{ $c->activa ? 'Activa' : 'Inactiva' }}</td>
                        <td>
                            <a href="{{ route('categorias.editar',$c) }}">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
<section class="box">
    <div class="subhead">
        <h2>Cuentas de acceso</h2>
        <a class="btn small" href="{{ route('usuarios.nuevo') }}">+ Usuario</a>
    </div>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->telefono ?: 'Sin registrar' }}</td>
                        <td>{{ ucfirst($u->rol) }}</td>
                        <td>{{ $u->activo ? 'Activa' : 'Inactiva' }}</td>
                        <td>
                            <a href="{{ route('usuarios.editar',$u) }}">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
<section class="box">
    <div class="subhead">
        <h2>Inventario de habitaciones</h2>
        <a class="btn small" href="{{ route('habitaciones.nueva') }}">+ Habitación</a>
    </div>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Piso</th>
                    <th>Categoría</th>
                    <th>Capacidad</th>
                    <th>Camas</th>
                    <th>En servicio</th>
                    <th>
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($habitaciones as $h)
                    <tr>
                        <td>{{ $h->numero }}</td>
                        <td>{{ $h->piso }}</td>
                        <td>{{ $h->categoria->nombre }}</td>
                        <td>{{ $h->capacidad }}</td>
                        <td>{{ $h->camas }}</td>
                        <td>{{ $h->activa ? 'Sí' : 'No' }}</td>
                        <td>
                            <a href="{{ route('habitaciones.editar',$h) }}">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
