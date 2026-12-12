<?php

use App\Http\Controllers\AdministracionController as Admin;
use App\Http\Controllers\HuespedController;
use App\Http\Controllers\BajaCatalogoController;
use App\Http\Middleware\CuentaActiva;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\RecepcionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

Route::get('/habitaciones', [\App\Http\Controllers\DisponibilidadPublicaController::class, 'index'])->name('publico.habitaciones');
Route::get('/habitaciones-disponibles', [\App\Http\Controllers\DisponibilidadPublicaController::class, 'index'])->name('publico.disponibilidad');
// Portada pública del hotel. El panel del personal conserva su acceso protegido.
Route::view('/', 'publico.inicio')->name('inicio');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [SesionController::class, 'iniciar'])->name('sesion.iniciar');
});
Route::post('/salir', [SesionController::class, 'cerrar'])->middleware('auth')->name('logout');

// Cada operación comprueba sesión, cuenta activa y rol, incluso al abrir la URL directamente.
Route::middleware(['auth', CuentaActiva::class, 'can:operar'])->group(function () {
    Route::get('/panel', [RecepcionController::class, 'index'])->name('panel');
    Route::post('/habitaciones/{habitacion}/limpieza', [RecepcionController::class, 'limpieza'])->name('habitaciones.limpieza');

    Route::get('/huespedes', [HuespedController::class, 'index'])->name('huespedes.index');
    Route::redirect('/huespedes/nuevo', '/reservas/nueva')->name('huespedes.nuevo');

    Route::get('/huespedes/{huesped}/editar', [HuespedController::class, 'formulario'])->name('huespedes.editar');
    Route::put('/huespedes/{huesped}', [HuespedController::class, 'guardar'])->name('huespedes.actualizar');

    Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');
    Route::get('/reservas/nueva', [ReservaController::class, 'formulario'])->name('reservas.nueva');
    Route::post('/reservas', [ReservaController::class, 'crear'])->name('reservas.crear');
    Route::get('/reservas/{reserva}', [ReservaController::class, 'ver'])->name('reservas.ver');
    Route::get('/reservas/{reserva}/editar', [ReservaController::class, 'formulario'])->name('reservas.editar');
    Route::put('/reservas/{reserva}', [ReservaController::class, 'actualizar'])->name('reservas.actualizar');
    Route::get('/reservas/{reserva}/constancia', [ReservaController::class, 'constancia'])->name('reservas.constancia');
    Route::post('/reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar'])->name('reservas.cancelar');
    Route::post('/reservas/{reserva}/ingreso', [ReservaController::class, 'ingreso'])->name('reservas.ingreso');
    Route::post('/reservas/{reserva}/salida', [ReservaController::class, 'salida'])->name('reservas.salida');
    Route::post('/reservas/{reserva}/pagos', [PagoController::class, 'guardar'])->name('pagos.crear');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    Route::middleware('can:administrar')->group(function () {
        Route::get('/administracion', [Admin::class, 'index'])->name('admin.index');
        Route::get('/administracion/bitacora', [Admin::class, 'bitacora'])->name('admin.bitacora');
        Route::get('/categorias/nueva', [Admin::class, 'formularioCategoria'])->name('categorias.nueva');
        Route::post('/categorias', [Admin::class, 'guardarCategoria'])->name('categorias.crear');
        Route::get('/categorias/{categoria}/editar', [Admin::class, 'formularioCategoria'])->name('categorias.editar');
        Route::put('/categorias/{categoria}', [Admin::class, 'guardarCategoria'])->name('categorias.actualizar');
        Route::get('/habitaciones/nueva', [Admin::class, 'formularioHabitacion'])->name('habitaciones.nueva');
        Route::post('/habitaciones', [Admin::class, 'guardarHabitacion'])->name('habitaciones.crear');
        Route::get('/habitaciones/{habitacion}/editar', [Admin::class, 'formularioHabitacion'])->name('habitaciones.editar');
        Route::put('/habitaciones/{habitacion}', [Admin::class, 'guardarHabitacion'])->name('habitaciones.actualizar');
        Route::get('/usuarios/nuevo', [Admin::class, 'formularioUsuario'])->name('usuarios.nuevo');
        Route::post('/usuarios', [Admin::class, 'guardarUsuario'])->name('usuarios.crear');
        Route::get('/usuarios/{usuario}/editar', [Admin::class, 'formularioUsuario'])->name('usuarios.editar');
        Route::put('/usuarios/{usuario}', [Admin::class, 'guardarUsuario'])->name('usuarios.actualizar');
        Route::delete('/categorias/{categoria}', [BajaCatalogoController::class, 'categoria'])->name('categorias.eliminar');
        Route::delete('/habitaciones/{habitacion}', [BajaCatalogoController::class, 'habitacion'])->name('habitaciones.eliminar');
        Route::delete('/huespedes/{huesped}', [BajaCatalogoController::class, 'huesped'])->name('huespedes.eliminar');
        Route::post('/pagos/{pago}/anular', [PagoController::class, 'anular'])->name('pagos.anular');
    });
});
