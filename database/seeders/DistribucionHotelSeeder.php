<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Habitacion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Ajusta el inventario del proyecto a 8 simples y 2 matrimoniales por piso. */
class DistribucionHotelSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('La distribución de ejemplo solo se aplica en local o testing.');
        }
        DB::transaction(function () {
            $simple = Categoria::firstOrCreate(['nombre' => 'Simple'], ['tarifa_base' => '40.00']);
            $matrimonial = Categoria::firstOrCreate(['nombre' => 'Matrimonial'], ['tarifa_base' => '80.00']);
            for ($piso = 1; $piso <= 4; $piso++) {
                for ($i = 1; $i <= 10; $i++) {
                    $numero = sprintf('%d%02d', $piso, $i);
                    $h = Habitacion::firstOrCreate(['numero' => $numero], [
                        'categoria_id' => $simple->id, 'piso' => $piso,
                        'capacidad' => 1, 'camas' => 1,
                    ]);
                    $h->piso = $piso;
                    $h->categoria_id = $i >= 9 ? $matrimonial->id : $simple->id;
                    // No reducir capacidad por debajo de una estadía abierta existente.
                    $comprometida = (int) $h->reservas()->whereIn('estado', ['CONFIRMADA', 'CHECK_IN'])->max('cantidad_personas');
                    $h->capacidad = max($i >= 9 ? 2 : 1, $comprometida);
                    $h->save();
                }
                // Si había habitaciones adicionales, no se eliminan; quedan como simples.
                Habitacion::where('piso', $piso)->where('categoria_id', $matrimonial->id)
                    ->whereNotIn('numero', [sprintf('%d09', $piso), sprintf('%d10', $piso)])
                    ->update(['categoria_id' => $simple->id]);
            }
        });
        $this->command?->info('Distribución aplicada: matrimoniales 109/110, 209/210, 309/310 y 409/410.');
    }
}
