<!doctype html>
<html lang="es-PE">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Constancia · {{ $reserva->codigo }}</title>
        <link rel="stylesheet" href="{{ asset('assets/hotel.css') }}">
        <script defer src="{{ asset('assets/hotel.js') }}">
            </script>
    </head>
    <body>
        <main class="receipt">
            @php($r=$reserva)
            <header>
                <p class="eyebrow">Asia Hotel · Recepción</p>
                <h1>Constancia de reserva</h1>
                <p class="code">{{ $r->codigo }}</p>
            </header>
            <dl class="details">
                <div>
                    <dt>Estado</dt>
                    <dd>{{ __('hotel.'.$r->estado) }}</dd>
                </div>
                <div>
                    <dt>Huésped</dt>
                    <dd>{{ $r->huesped->nombreCompleto() }}</dd>
                </div>
                <div>
                    <dt>Habitación</dt>
                    <dd>{{ $r->habitacion->numero }}</dd>
                </div>
                <div>
                    <dt>Entrada / salida</dt>
                    <dd>{{ $r->entrada->format('d/m/Y') }} – {{ $r->salida->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt>Noches × tarifa</dt>
                    <dd>{{ $r->noches() }} × S/ {{ $r->tarifa_aplicada }}</dd>
                </div>
                <div>
                    <dt>Total pactado</dt>
                    <dd>{{ \App\Services\Dinero::soles($r->total()) }}</dd>
                </div>
                <div>
                    <dt>Pagos vigentes</dt>
                    <dd>{{ \App\Services\Dinero::soles($r->abonado()) }}</dd>
                </div>
                <div>
                    <dt>Saldo exigible</dt>
                    <dd>{{ \App\Services\Dinero::soles($r->estado==='CANCELADA' ? 0 : $r->saldo()) }}</dd>
                </div>
            </dl>
            {{-- Contacto del emisor: también aparece al imprimir o guardar como PDF. --}}
            <section aria-labelledby="contacto-emisor">
                <h2 id="contacto-emisor">Contacto de recepción</h2>
                <dl class="details">
                    <div>
                        <dt>Emitido por</dt>
                        <dd>{{ $emisor->name }}</dd>
                    </div>
                    <div>
                        <dt>Teléfono</dt>
                        <dd>{{ $emisor->telefono ?: 'No registrado' }}</dd>
                    </div>
                    <div>
                        <dt>Correo electrónico</dt>
                        <dd style="overflow-wrap:anywhere">{{ $emisor->email }}</dd>
                    </div>
                </dl>
            </section>
            <p class="muted">Documento de control interno. Emitido el {{ now()->format('d/m/Y H:i') }}.</p>
            <div class="actions noprint">
                <button class="btn" data-print>Imprimir / Guardar PDF</button>
                <a href="{{ route('reservas.ver',$r) }}">Volver a la reserva</a>
            </div>
        </main>
    </body>
</html>
