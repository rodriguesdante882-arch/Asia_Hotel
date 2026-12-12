<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Pago;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class HotelTest extends TestCase
{
    use RefreshDatabase;

    private User $recepcion;
    private User $admin;
    private Habitacion $cuarto;
    private Huesped $huesped;
    private array $datos;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->recepcion = User::where('rol', 'recepcionista')->firstOrFail();
        $this->admin = User::where('rol', 'administrador')->firstOrFail();
        $this->cuarto = Habitacion::where('numero', '109')->firstOrFail();
        $this->huesped = Huesped::firstOrFail();
        $this->datos = ['habitacion_id' => $this->cuarto->id, 'tipo_documento' => $this->huesped->tipo_documento, 'numero_documento' => $this->huesped->numero_documento, 'nombres' => $this->huesped->nombres, 'apellidos' => $this->huesped->apellidos,
            'entrada' => today()->toDateString(),'salida' => today()->addDays(2)->toDateString(),
            'cantidad_personas' => 2, 'clave_solicitud' => (string) Str::uuid()];
    }

    private function reservar(array $cambios = []): Reserva
    {
        $this->actingAs($this->recepcion)->post(route('reservas.crear'), array_replace($this->datos, $cambios))
            ->assertSessionHasNoErrors()->assertRedirect();
        return Reserva::firstOrFail();
    }

    public function test_constancia_muestra_contacto_de_quien_la_emite(): void
    {
        $r = $this->reservar();
        $this->admin->update(['telefono' => '+51 900 123 456']);
        $this->actingAs($this->admin)->get(route('reservas.constancia', $r))
            ->assertOk()->assertSee($this->admin->name)
            ->assertSee('+51 900 123 456')->assertSee($this->admin->email)
            ->assertDontSee($this->recepcion->email);
        $this->actingAs($this->recepcion)->get(route('reservas.constancia', $r))
            ->assertOk()->assertSee('No registrado')->assertSee($this->recepcion->email);
    }

    public function test_consulta_publica_oculta_cuartos_no_disponibles_y_datos_privados(): void
    {
        $this->recepcion->update(['telefono' => '+51 999 111 222']);
        Habitacion::query()->update(['estado_operativo' => 'LIMPIEZA']);
        $this->cuarto->forceFill(['estado_operativo' => 'DISPONIBLE'])->save();
        $this->get(route('publico.disponibilidad'))->assertOk()
            ->assertSee('Habitación '.$this->cuarto->numero)->assertSee($this->recepcion->email)
            ->assertSee('+51 999 111 222')->assertDontSee($this->huesped->numero_documento);
        $this->cuarto->forceFill(['estado_operativo' => 'OCUPADA'])->save();
        $this->get(route('publico.disponibilidad'))->assertOk()->assertSee('No hay habitaciones disponibles');
    }

    public function test_reserva_integrada_e_historial_de_cancelaciones(): void
    {
        $r = $this->reservar(['tipo_documento' => 'DNI', 'numero_documento' => '87654321', 'nombres' => 'Ana', 'apellidos' => 'Prueba']);
        $this->assertDatabaseHas('huespedes', ['numero_documento' => '87654321']);
        $this->post(route('reservas.cancelar', $r), ['motivo' => 'Cambio de planes'])->assertSessionHasNoErrors();
        $this->get(route('reservas.index'))->assertOk()->assertDontSee($r->codigo);
        $this->get(route('reservas.index', ['vista' => 'historial']))->assertOk()->assertSee($r->codigo);
        $this->get(route('reservas.ver', $r))->assertOk()->assertSee('Canceló reserva');
    }

    public function test_no_permite_reservar_un_cuarto_en_limpieza(): void
    {
        $this->cuarto->forceFill(['estado_operativo' => 'LIMPIEZA'])->save();
        $this->actingAs($this->recepcion)->post(route('reservas.crear'), $this->datos)
            ->assertSessionHasErrors('habitacion_id');
        $this->assertDatabaseCount('reservas', 0);
    }

    public function test_distribucion_y_ejemplos_son_repetibles(): void
    {
        $this->seed(\Database\Seeders\DistribucionHotelSeeder::class);
        $this->seed(\Database\Seeders\DistribucionHotelSeeder::class);
        foreach (range(1, 4) as $piso) {
            $this->assertSame(2, Habitacion::where('piso', $piso)->whereHas('categoria', fn ($q) => $q->where('nombre', 'Matrimonial'))->count());
        }
        $this->seed(\Database\Seeders\ReservasEjemploSeeder::class);
        $this->seed(\Database\Seeders\ReservasEjemploSeeder::class);
        $this->assertSame(6, Reserva::where('codigo', 'like', 'DEMO-%')->count());
        $this->assertSame(2, Reserva::where('estado', 'FINALIZADA')->count());
        $this->assertSame(1, Reserva::where('estado', 'CANCELADA')->count());
        foreach (Reserva::where('estado', 'FINALIZADA')->get() as $r) {
            $this->assertSame(0, $r->saldo());
            $this->assertNotNull($r->check_out_at);
        }
    }

    public function test_catalogo_completo_y_filtros_no_exponen_huespedes(): void
    {
        $this->cuarto->forceFill(['estado_operativo' => 'LIMPIEZA'])->save();
        $respuesta = $this->get(route('publico.habitaciones', ['tipo' => 'Matrimonial', 'piso' => 1]));
        $respuesta->assertOk()->assertSee('Habitación 109')->assertSee('Habitación 110')
            ->assertDontSee('Habitación 101')->assertDontSee('Habitación 209')
            ->assertDontSee($this->huesped->numero_documento);
        $this->get(route('publico.habitaciones', ['disponibles' => 1]))
            ->assertOk()->assertDontSee('Habitación 109');
        $this->get(route('login'))->assertOk()->assertDontSee('Para nuestros clientes');
    }

    public function test_del_ingreso_a_la_limpieza_con_saldo_conciliado(): void
    {
        $r = $this->reservar(['adelanto' => '40.00', 'metodo' => 'EFECTIVO']);
        $this->assertSame(12000, $r->saldo());
        $this->get(route('reservas.constancia', $r))->assertOk()->assertSee('120.00');
        $this->post(route('reservas.ingreso', $r))->assertSessionHasNoErrors();
        $this->post(route('reservas.salida', $r))->assertSessionHasErrors('estado');
        $abono = ['monto' => '120.00', 'metodo' => 'YAPE', 'referencia' => 'DEMO-A1', 'clave_solicitud' => (string) Str::uuid()];
        $this->post(route('pagos.crear', $r),$abono)->assertSessionHasNoErrors();
        $this->post(route('pagos.crear', $r),$abono)->assertSessionHasNoErrors();
        $this->assertSame(2, Pago::count());
        $this->post(route('reservas.salida', $r))->assertSessionHasNoErrors();
        $this->assertSame('FINALIZADA', $r->fresh()->estado);
        $this->assertSame('LIMPIEZA', $this->cuarto->fresh()->estado_operativo);
        $this->post(route('habitaciones.limpieza', $this->cuarto))->assertSessionHasNoErrors();
        $this->assertSame('DISPONIBLE', $this->cuarto->fresh()->estado_operativo);
        $this->get(route('reportes.index'))->assertOk()->assertSee('160.00');
    }

    public function test_rechaza_cruce_y_acepta_intervalos_adyacentes(): void
    {
        $r = $this->reservar();
        $this->post(route('reservas.crear'),$this->datos)->assertSessionHasNoErrors();
        $this->assertSame(1, Reserva::count());
        $this->post(route('reservas.crear'),array_replace($this->datos,['clave_solicitud' => (string) Str::uuid()]))
            ->assertSessionHasErrors('habitacion_id');
        $this->post(route('reservas.crear'),array_replace($this->datos,[
            'entrada' => $r->salida->toDateString(),'salida' => $r->salida->addDay()->toDateString(),
            'clave_solicitud' => (string) Str::uuid()]))->assertSessionHasNoErrors();
        $this->assertSame(2, Reserva::count());
    }

    public function test_un_adelanto_excesivo_revierte_la_reserva_y_su_bitacora(): void
    {
        $this->actingAs($this->recepcion)->post(route('reservas.crear'),$this->datos + ['adelanto' => 161, 'metodo' => 'EFECTIVO'])
            ->assertSessionHasErrors('monto');
        $this->assertDatabaseCount('reservas', 0);
        $this->assertDatabaseCount('pagos', 0);
        $this->assertDatabaseCount('movimientos', 0);
    }

    public function test_reprogramacion_conserva_tarifa_y_no_choca_con_su_propia_reserva(): void
    {
        $r = $this->reservar();
        $this->cuarto->categoria->update(['tarifa_base' => 99]);
        $this->put(route('reservas.actualizar', $r), array_replace($this->datos,[
            'motivo' => 'Ampliación de una noche', 'salida' => today()->addDays(3)->toDateString()]))->assertSessionHasNoErrors();
        $this->assertSame(24000, $r->fresh()->total());
    }

    public function test_roles_anulacion_y_cancelacion_conservan_historial(): void
    {
        $r = $this->reservar(['adelanto' => 40, 'metodo' => 'EFECTIVO']);
        $p = Pago::firstOrFail();
        $this->get(route('admin.index'))->assertForbidden();
        $this->post(route('pagos.anular', $p),['motivo' => 'Pago duplicado'])->assertForbidden();
        $this->post(route('reservas.cancelar', $r),['motivo' => 'Cambio de viaje'])->assertSessionHasErrors('motivo');
        $this->actingAs($this->admin)->post(route('pagos.anular', $p),['motivo' => 'Pago devuelto'])->assertSessionHasNoErrors();
        $this->post(route('reservas.cancelar', $r),['motivo' => 'Cambio de viaje'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('movimientos',['user_id' => $this->admin->id, 'accion' => 'Anuló pago']);
        $this->assertSame('CANCELADA', $r->fresh()->estado);
        $this->assertSame('ANULADO', $p->fresh()->estado);
    }

    public function test_sesion_y_vistas_de_los_dos_roles(): void
    {
        $this->get(route('panel'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();
        $this->recepcion->update(['password' => 'Prueba-local-123']);
        $this->post(route('sesion.iniciar'),['email' => $this->recepcion->email, 'password' => 'Prueba-local-123'])->assertRedirect();
        foreach (['panel', 'huespedes.index', 'reservas.index', 'reservas.nueva', 'reportes.index'] as $ruta) {
            $this->get(route($ruta))->assertOk();
        }
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->actingAs($this->admin);
        foreach (['admin.index', 'admin.bitacora', 'categorias.nueva', 'habitaciones.nueva', 'usuarios.nuevo'] as $ruta) {
            $this->get(route($ruta))->assertOk();
        }
        $this->admin->update(['activo' => false]);
        $this->get(route('panel'))->assertRedirect(route('login'));
    }

    public function test_identidad_unica_y_catalogos_con_dependencias(): void
    {
        $this->actingAs($this->admin)->post(route('reservas.crear'), array_replace($this->datos, ['nombres' => 'Otro nombre']))
            ->assertSessionHasErrors('numero_documento');
        $this->delete(route('categorias.eliminar', $this->cuarto->categoria),['motivo' => 'Revisión de catálogo'])
            ->assertSessionHasErrors('motivo');
        $this->assertSame(40, Habitacion::count());
    }

    public function test_rechaza_yape_sin_referencia_y_cuarto_con_capacidad_insuficiente(): void
    {
        $this->actingAs($this->recepcion)->post(route('reservas.crear'), array_replace($this->datos, ['cantidad_personas' => 3]))
            ->assertSessionHasErrors('habitacion_id');
        $r = $this->reservar();
        $this->post(route('pagos.crear', $r),['monto' => '10', 'metodo' => 'YAPE', 'clave_solicitud' => (string) Str::uuid()])
            ->assertSessionHasErrors('referencia');
        $this->assertDatabaseCount('pagos', 0);
        $this->get(route('reservas.ver', $r))->assertOk();
        $this->get(route('reservas.editar', $r))->assertOk();
    }
}
