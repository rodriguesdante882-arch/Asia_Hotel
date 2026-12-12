<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('rol', 20)->default('recepcionista');
            $t->boolean('activo')->default(true);
        });

        Schema::create('categorias_habitacion', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 40)->unique();
            $t->decimal('tarifa_base', 10, 2);
            $t->boolean('activa')->default(true);
            $t->timestamps();
        });
        Schema::create('habitaciones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('categoria_id')->constrained('categorias_habitacion')->restrictOnDelete();
            $t->string('numero', 3)->unique();
            $t->unsignedTinyInteger('piso');
            $t->unsignedTinyInteger('capacidad');
            $t->unsignedTinyInteger('camas');
            $t->string('estado_operativo', 20)->default('DISPONIBLE');
            $t->timestamp('ultima_limpieza_at')->nullable();
            $t->boolean('activa')->default(true);
            $t->timestamps();
        });
        Schema::create('huespedes', function (Blueprint $t) {
            $t->id();
            $t->string('tipo_documento', 12);
            $t->string('numero_documento', 20);
            $t->string('nombres', 80);
            $t->string('apellidos', 80);
            $t->string('telefono', 20)->nullable();
            $t->unique(['tipo_documento', 'numero_documento']);
            $t->timestamps();
        });
        Schema::create('reservas', function (Blueprint $t) {
            $t->id();
            $t->string('codigo', 45)->unique();
            $t->uuid('clave_solicitud');
            $t->foreignId('habitacion_id')->constrained('habitaciones')->restrictOnDelete();
            $t->foreignId('huesped_id')->constrained('huespedes')->restrictOnDelete();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->date('entrada');
            $t->date('salida');
            $t->unsignedTinyInteger('cantidad_personas');
            $t->decimal('tarifa_aplicada', 10, 2);
            $t->string('estado', 20)->default('CONFIRMADA');
            $t->timestamp('check_in_at')->nullable();
            $t->timestamp('check_out_at')->nullable();
            $t->text('motivo_cancelacion')->nullable();
            $t->unique(['user_id', 'clave_solicitud']);
            $t->index(['habitacion_id', 'estado', 'entrada', 'salida']);
            $t->timestamps();
        });
        Schema::create('pagos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('reserva_id')->constrained('reservas')->restrictOnDelete();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->uuid('clave_solicitud');
            $t->decimal('monto', 10, 2);
            $t->string('metodo', 15);
            $t->string('referencia', 60)->nullable();
            $t->timestamp('fecha_pago')->index();
            $t->string('estado', 15)->default('VIGENTE');
            $t->text('motivo_anulacion')->nullable();
            $t->unique(['user_id', 'clave_solicitud']);
            $t->timestamps();
        });
        // La bitácora registra operaciones incluso si la reserva o el pago se anulan.
        Schema::create('movimientos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->string('accion', 80);
            $t->string('entidad', 60);
            $t->unsignedBigInteger('entidad_id');
            $t->string('detalle', 255)->nullable();
            $t->timestamp('fecha')->index();
        });
    }

    public function down(): void
    {
        foreach (['movimientos', 'pagos', 'reservas', 'huespedes', 'habitaciones', 'categorias_habitacion'] as $tabla) {
            Schema::dropIfExists($tabla);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['rol', 'activo']));
    }
};
