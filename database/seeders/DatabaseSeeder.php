<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // No creamos cuentas de demostración en un servidor de producción.
        if (!app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('Estos datos de ejemplo requieren APP_ENV=local o testing.');
        }
        DB::transaction(function () {
            $simple = Categoria::firstOrCreate(['nombre' => 'Simple'], ['tarifa_base' => '40.00']);
            $doble = Categoria::firstOrCreate(['nombre' => 'Matrimonial'], ['tarifa_base' => '80.00']);
            // Distribución ficticia editable del inventario para la sustentación.
            for ($piso = 1; $piso <= 4; $piso++) {
                for ($i = 1; $i <= 10; $i++) {
                    $categoria = $i <= 8 ? $simple : $doble;
                    Habitacion::firstOrCreate(['numero' => sprintf('%d%02d', $piso, $i)], [
                        'piso' => $piso, 'categoria_id' => $categoria->id, 'capacidad' => $i <= 8 ? 1 : 2, 'camas' => 1,
                    ]);
                }
            }
            foreach (['administrador' => 'Administración', 'recepcionista' => 'Recepción'] as $rol => $nombre) {
                $correo = $rol.'@asiahotel.test';
                if (!User::where('email', $correo)->exists()) {
                    $clave = Str::password(16, symbols: false);
                    User::create(['email' => $correo, 'name' => $nombre, 'rol' => $rol, 'activo' => true, 'password' => $clave]);
                    $this->command?->info("Cuenta local {$correo} | Contraseña inicial: {$clave}");
                }
            }
            Huesped::firstOrCreate(['tipo_documento' => 'PASAPORTE', 'numero_documento' => 'DEMO0001'],
                ['nombres' => 'Marina', 'apellidos' => 'Ejemplo', 'telefono' => null]);
        });
    }
}
