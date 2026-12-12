<!doctype html>
<html lang="es-PE">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>@yield('title') · Asia Hotel</title>
        <link rel="stylesheet" href="{{ asset('assets/hotel.css') }}">
        <script defer src="{{ asset('assets/hotel.js') }}">
            </script>
    </head>
    <body>
        <a href="#principal" class="skip">Ir al contenido</a>
        <div class="shell">
            <aside class="rail">
                <button type="button" data-menu aria-expanded="false" aria-controls="navegacion" class="mobilemenu">Menú</button>
                <a class="brand" href="{{ route('panel') }}">
                    <span class="signet" aria-hidden="true">Ah</span>
                    <strong>Asia Hotel</strong>
                </a>
                <nav id="navegacion" aria-label="Menú principal">
                    @foreach([['panel','panel','Disponibilidad','panel'],['reservas.index','reservas.*','Reservas','reservas'],['reportes.index','reportes.*','Reportes','reportes']] as [$ruta,$patron,$texto,$icono])
                        <a href="{{ route($ruta) }}" @class(['active'=>request()->routeIs($patron)]) @if(request()->routeIs($patron)) aria-current="page" @endif>
                            <x-icon :name="$icono"/>{{ $texto }}</a>
                    @endforeach
                    @can('administrar')
                        <a href="{{ route('admin.index') }}" @class(['active'=>request()->routeIs('admin.*','categorias.*','habitaciones.editar','habitaciones.nueva','usuarios.*')])>
                            <x-icon name="admin"/>Administración</a>
                    @endcan
                </nav>
                <div class="railfooter">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ ucfirst(auth()->user()->rol) }}</small>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="linkbtn">Cerrar sesión</button>
                    </form>
                </div>
            </aside>
            <div class="workspace">
                <header class="topbar">
                    <span>Operación del hotel</span>
                    <span>{{ now()->locale('es')->translatedFormat('d \d\e F \d\e Y') }}</span>
                </header>
                <main id="principal" class="page">
                    <x-alerts/>@yield('contenido')</main>
            </div>
        </div>
    </body>
</html>
