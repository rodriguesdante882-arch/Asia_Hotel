<!doctype html>
<html lang="es-PE">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Ingresar al sistema · Asia Hotel</title>
        <link rel="stylesheet" href="{{ asset('assets/hotel.css') }}">
    </head>
    <body>
        <main class="login">
            <div class="loginframe">
                <section class="loginbrand" aria-label="Asia Hotel">
                    <span class="signet" aria-hidden="true">Ah</span>
                    <div class="arches" aria-hidden="true">
                        <i>
                        </i>
                        <i>
                        </i>
                        <i>
                        </i>
                        <i>
                        </i>
                        <i>
                        </i>
                    </div>
                    <h2>Asia<br>
                        <span>Hotel</span>
                    </h2>
                </section>
                <section class="loginform">
                    <a class="hint" href="{{ route('inicio') }}">← Volver a Asia Hotel</a>
                    <p class="eyebrow">Acceso del personal</p>
                    <h1>Ingresar al sistema</h1>
                    <x-alerts/>
                    <form method="post" action="{{ route('sesion.iniciar') }}">
                        @csrf
                        <x-field name="email" label="Correo electrónico" type="email" autocomplete="username" required autofocus/>
                        <x-field name="password" label="Contraseña" type="password" autocomplete="current-password" required/>
                        <button class="btn">Ingresar al sistema</button>
                    </form>

                </section>
            </div>
        </main>
    </body>
</html>
