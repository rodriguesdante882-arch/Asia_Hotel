@extends('layouts.app')
@section('title','Detalle de reserva')
@section('contenido')
@php
        $r = $reserva;
        $abierta = in_array($r->estado,['CONFIRMADA','CHECK_IN'],true);
        $abonado = $r->abonado();
        $saldo = $r->total()-$abonado;
@endphp
<header class="heading">
    <div>
        <p class="eyebrow">Detalle de reserva</p>
        <h1>Habitación {{ $r->habitacion->numero }}</h1>
        <p class="muted code">{{ $r->codigo }}</p>
    </div>
    <a class="btn light" href="{{ route('reservas.constancia',$r) }}">Ver constancia</a>
</header>
<div class="columns">
    <section class="box">
        <div class="subhead">
            <h2>{{ $r->huesped->nombreCompleto() }}</h2>
            <span class="pill solid">{{ __('hotel.'.$r->estado) }}</span>
        </div>
        <dl class="details">
            <div>
                <dt>Documento</dt>
                <dd>{{ $r->huesped->tipo_documento }} {{ $r->huesped->numero_documento }}</dd>
            </div>
            <div>
                <dt>Estadía</dt>
                <dd>{{ $r->entrada->format('d/m/Y') }} – {{ $r->salida->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt>Personas / noches</dt>
                <dd>{{ $r->cantidad_personas }} / {{ $r->noches() }}</dd>
            </div>
            <div>
                <dt>Tarifa pactada</dt>
                <dd>S/ {{ $r->tarifa_aplicada }}</dd>
            </div>
            @if($r->check_in_at)
                <div>
                    <dt>Ingreso real</dt>
                    <dd>{{ $r->check_in_at->format('d/m/Y H:i') }}</dd>
                </div>
            @endif
            @if($r->check_out_at)
                <div>
                    <dt>Salida real</dt>
                    <dd>{{ $r->check_out_at->format('d/m/Y H:i') }}</dd>
                </div>
            @endif
            @if($r->motivo_cancelacion)
                <div>
                    <dt>Cancelación</dt>
                    <dd>{{ $r->motivo_cancelacion }}</dd>
                </div>
            @endif
        </dl>
        <div class="actions">
            @if($r->estado==='CONFIRMADA')
                <form method="post" action="{{ route('reservas.ingreso',$r) }}">
                    @csrf
                    <button class="btn">Registrar ingreso</button>
                </form>
                <a class="btn light" href="{{ route('reservas.editar',$r) }}">Reprogramar</a>
            @elseif($r->estado==='CHECK_IN')
                <form method="post" action="{{ route('reservas.salida',$r) }}">
                    @csrf
                    <button class="btn">Registrar salida</button>
                </form>
            @endif
        </div>
    </section>
    <aside class="summary">
        <p class="eyebrow">Cuenta de la habitación</p>
        <h2>Liquidación</h2>
        <dl>
            <div>
                <dt>Total pactado</dt>
                <dd>{{ \App\Services\Dinero::soles($r->total()) }}</dd>
            </div>
            <div>
                <dt>Pagos vigentes</dt>
                <dd>{{ \App\Services\Dinero::soles($abonado) }}</dd>
            </div>
            <div>
                <dt>{{ $r->estado==='CANCELADA' ? 'Saldo exigible' : 'Saldo' }}</dt>
                <dd class="total">{{ \App\Services\Dinero::soles($r->estado==='CANCELADA' ? 0 : $saldo) }}</dd>
            </div>
        </dl>
    </aside>
</div>
@if($abierta && $saldo>0)
    <section class="box">
        <h2>Registrar pago</h2>
        <form method="post" action="{{ route('pagos.crear',$r) }}">
            @csrf
            <input type="hidden" name="clave_solicitud" value="{{ old('clave_solicitud',(string) \Illuminate\Support\Str::uuid()) }}">
            <div class="filters">
                <x-field name="monto" label="Importe (S/)" type="number" step="0.01" min="0.01" :max="\App\Services\Dinero::decimal($saldo)" required/>
                <x-select name="metodo" label="Medio de pago" data-metodo>
                    <option value="EFECTIVO">Efectivo</option>
                    <option value="YAPE" @selected(old('metodo')==='YAPE')>Yape</option>
                </x-select>
                <x-field name="referencia" label="N.º de operación Yape" maxlength="60" help="Compruebe el abono recibido."/>
                <button class="btn">Guardar pago</button>
            </div>
        </form>
    </section>
@endif
<section class="box">
    <h2>Historial de pagos</h2>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Medio / referencia</th>
                    <th>Operador</th>
                    <th>Importe</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($r->pagos->sortByDesc('id') as $p)
                    <tr>
                        <td>{{ $p->fecha_pago->format('d/m/Y H:i') }}</td>
                        <td>{{ $p->metodo }} {{ $p->referencia }}</td>
                        <td>{{ $p->usuario->name }}</td>
                        <td class="money">S/ {{ $p->monto }}</td>
                        <td>{{ ucfirst(strtolower($p->estado)) }}
                            @if($p->motivo_anulacion)
                                <small>{{ $p->motivo_anulacion }}</small>
                            @endif
                            @can('administrar') @if($p->estado==='VIGENTE' && $abierta)
                                    <details>
                                        <summary>Anular pago</summary>
                                        <form method="post" action="{{ route('pagos.anular',$p) }}">
                                            @csrf
                                            <label class="field">
                                                <span>Motivo de anulación</span>
                                                <input name="motivo" minlength="4" maxlength="200" required>
                                            </label>
                                            <button class="btn small light">Confirmar anulación</button>
                                        </form>
                                    </details>
                                @endif @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Aún no se registraron pagos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@if($r->estado==='CONFIRMADA')
    <details class="box">
        <summary>Cancelar reserva</summary>
        <form method="post" action="{{ route('reservas.cancelar',$r) }}" class="filters">
            @csrf
            <x-field name="motivo" label="Motivo de cancelación" minlength="4" maxlength="200" required/>
            <div>
                <button class="btn light">Confirmar cancelación</button>
            </div>
        </form>
    </details>
@endif
<a href="{{ route('reservas.index') }}">Volver a reservas</a>
<section class="box">
    <h2>Historial de esta reserva</h2>
    <div class="scroll"><table>
        <thead><tr><th>Fecha</th><th>Movimiento</th><th>Responsable</th><th>Detalle</th></tr></thead>
        <tbody>
        @forelse($movimientos as $m)
            <tr><td>{{ \Illuminate\Support\Carbon::parse($m->fecha)->format('d/m/Y H:i') }}</td><td>{{ $m->accion }}</td><td>{{ $m->operador }}</td><td>{{ $m->detalle ?: '—' }}</td></tr>
        @empty
            <tr><td colspan="4">No hay movimientos registrados para esta reserva.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
