<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

// Facilita una segunda demostración si se perdió la contraseña aleatoria de la instalación local.
Artisan::command('hotel:clave-demo {rol : administrador o recepcionista}', function () {
    $rol = $this->argument('rol');
    if (!app()->environment('local') || !in_array($rol,['administrador', 'recepcionista'],true)) {
        $this->error('Use un rol de demostración válido en un entorno local.');
        return 1;
    }
    $usuario = User::where('email', $rol.'@asiahotel.test')->where('rol', $rol)->where('activo', true)->first();
    if (!$usuario) {
        $this->error('No se encontró la cuenta de demostración activa. Revise el seeder o la administración.');
        return 1;
    }
    $clave = Str::password(16, symbols: false);
    $usuario->password = $clave;
    $usuario->save();
    $this->info('Cuenta: '.$usuario->email);
    $this->info('Nueva contraseña local: '.$clave);
    return 0;
})->purpose('Genera una contraseña nueva para una cuenta de demostración local');
