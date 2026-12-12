@extends('layouts.app')
@section('title','Reportes')
@section('contenido')
<header class="heading">
    <div>
        <p class="eyebrow">Control de operación</p>
        <h1>Reportes</h1>
        <p class="muted">Cobros del período, reservas con llegada prevista y ocupación actual.</p>
    </div>
</header>
<form class="box filters" method="get">
    <x-field name="desde" label="Desde" type="date" :value="$desde" required/>
    <x-field name="hasta" label="Hasta (incluido)" type="date" :value="$hasta" required/>
    <div>
        <button class="btn light">Consultar período</button>
    </div>
</form>
<div class="kpis">
    <div class="kpi dark">
        <small>Cobros vigentes</small>
        <strong>{{ \App\Services\Dinero::soles($efectivo+$yape) }}</strong>
    </div>
    <div class="kpi">
        <small>Efectivo</small>
        <strong>{{ \App\Services\Dinero::soles($efectivo) }}</strong>
    </div>
    <div class="kpi">
        <small>Yape</small>
        <strong>{{ \App\Services\Dinero::soles($yape) }}</strong>
    </div>
</div>
<div class="box">
    <h2>Reservas y ocupación</h2>
    <dl class="details">
        <div>
            <dt>Reservas con llegada en el período</dt>
            <dd>{{ $llegadas }}</dd>
        </div>
        <div>
            <dt>Valor pactado de esas estadías</dt>
            <dd>{{ \App\Services\Dinero::soles($previsto) }}</dd>
        </div>
        <div>
            <dt>Habitaciones ocupadas ahora</dt>
            <dd>{{ $ocupadas }} de {{ $inventario }} ({{ $inventario ? round(100*$ocupadas/$inventario,1) : 0 }} %)</dd>
        </div>
    </dl>
</div>
<section class="box">
    <h2>Cobros del período</h2>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Reserva</th>
                    <th>Medio</th>
                    <th>Importe</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pagos as $p)
                    <tr>
                        <td>{{ $p->fecha_pago->format('d/m/Y H:i') }}</td>
                        <td>
                            <a class="code" href="{{ route('reservas.ver',$p->reserva) }}">{{ $p->reserva->codigo }}</a>
                        </td>
                        <td>{{ $p->metodo }}</td>
                        <td class="money">S/ {{ $p->monto }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No hay cobros vigentes en estas fechas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pager :items="$pagos"/>
</section>
@endsection
