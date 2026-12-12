<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Agrega el contacto sin modificar las cuentas ni los datos existentes.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('telefono', 25)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('telefono');
        });
    }
};
