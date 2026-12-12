<!doctype html>
<html lang="es-PE">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Conoce Asia Hotel, consulta habitaciones disponibles y comunícate con recepción para organizar tu estadía.">
    <title>Asia Hotel · Bienvenido</title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/portada.css')); ?>">
</head>
<body>
<a class="skip" href="#contenido">Ir al contenido</a>
<div class="topbar"><div><span>BIENVENIDO A ASIA HOTEL</span><span>TU ESTADÍA COMIENZA AQUÍ</span></div></div>
<header class="nav-wrap">
    <nav class="nav" aria-label="Navegación principal">
        <a class="brand" href="<?php echo e(route('inicio')); ?>" aria-label="Asia Hotel, inicio"><span class="monogram">Ah</span><span><strong>ASIA HOTEL</strong><small>UN ESPACIO PARA DESCANSAR</small></span></a>
        <div class="links"><a href="#hotel">El hotel</a><a href="<?php echo e(route('publico.habitaciones')); ?>">Habitaciones</a><a href="#contacto">Contacto</a></div>
        <a class="button dark access" href="<?php echo e(route('login')); ?>">Ingresar al sistema <span aria-hidden="true">↗</span></a>
    </nav>
</header>
<main id="contenido">
    <section class="hero" aria-labelledby="bienvenida">
        <div class="hero-copy">
            <p class="eyebrow"><span></span> BIENVENIDO A ASIA HOTEL</p>
            <h1 id="bienvenida">Haz una pausa.<br>Encuentra tu<br><em>lugar de descanso.</em></h1>
            <p class="intro">Organiza tu próxima estadía con nosotros. Explora nuestras opciones de alojamiento, consulta las habitaciones libres y conversa directamente con recepción.</p>
            <div class="hero-actions"><a class="button dark" href="<?php echo e(route('publico.disponibilidad')); ?>">Ver habitaciones disponibles <span aria-hidden="true">↗</span></a><a class="text-link" href="#hotel">Conoce el hotel ↓</a></div>
            <p class="note">Consulta por fechas y número de personas. Sin iniciar sesión.</p>
        </div>
        
        <div class="hero-art" role="img" aria-label="Ilustración de una habitación en tonos blanco y negro">
            <div class="art-frame"></div><div class="art-brand">ASIA<br><i>Hotel</i></div>
            <div class="room-window"><span></span><span></span><span></span></div>
            <div class="room-floor"></div><div class="bed-head"></div><div class="bed"><i></i><i></i><span></span></div>
            <div class="side-table"></div><div class="lamp"></div>
            <div class="art-caption"><span>EL ARTE DE HACER UNA PAUSA</span><small>Ilustración referencial</small></div>
        </div>
    </section>
    <section class="section hotel-about" id="hotel" aria-labelledby="hotel-titulo">
        <div><p class="eyebrow">01 / EL HOTEL</p><h2 id="hotel-titulo">Tu estancia,<br>con atención cercana.</h2></div>
        <div><p>En Asia Hotel puedes elegir una habitación según las fechas de tu viaje y la cantidad de personas que te acompañan.</p><p>Nuestro equipo de recepción te orienta sobre disponibilidad y tarifas para coordinar tu reserva.</p><a class="text-link" href="#contacto">Habla con recepción ↗</a></div>
    </section>
    <section class="rooms-section" id="habitaciones" aria-labelledby="habitaciones-titulo">
        <div class="section-heading"><div><p class="eyebrow">02 / HABITACIONES</p><h2 id="habitaciones-titulo">Elige cómo quieres descansar.</h2></div><p>Encuentra la opción adecuada para tu estadía.</p></div>
        <div class="room-cards">
            <article class="room-card"><span class="card-number">01</span><div class="room-icon single" aria-hidden="true"><i></i></div><h3>Habitación simple</h3><p>Una opción para tu viaje individual. Consulta las habitaciones y tarifas disponibles para las fechas que necesitas.</p><a class="text-link" href="<?php echo e(route('publico.habitaciones',['tipo'=>'Simple'])); ?>">Ver habitaciones simples ↗</a></article>
            <article class="room-card"><span class="card-number">02</span><div class="room-icon double" aria-hidden="true"><i></i><i></i></div><h3>Habitación matrimonial</h3><p>Una opción para compartir la estadía. Revisa la capacidad y el precio por noche antes de contactar con recepción.</p><a class="text-link" href="<?php echo e(route('publico.habitaciones',['tipo'=>'Matrimonial'])); ?>">Ver habitaciones matrimoniales ↗</a></article>
        </div>
        <p class="note">Las opciones y tarifas vigentes se muestran en la consulta de disponibilidad.</p>
    </section>
    <section class="section contact-section" id="contacto" aria-labelledby="contacto-titulo">
        <div><p class="eyebrow">03 / CONTACTO</p><h2 id="contacto-titulo">Hablemos de tu próxima estadía.</h2><p>Consulta el correo y teléfono de nuestro equipo de recepción para resolver tus dudas y coordinar tu reserva.</p></div>
        <a class="button dark" href="<?php echo e(route('publico.habitaciones')); ?>#recepcion">Contactar con recepción <span aria-hidden="true">↗</span></a>
    </section>
</main>
<footer><a class="brand" href="<?php echo e(route('inicio')); ?>"><span class="monogram">Ah</span><strong>ASIA HOTEL</strong></a><span>Una pausa para ti.</span><a href="<?php echo e(route('login')); ?>">Ingresar al sistema ↗</a></footer>
</body>
</html>
<?php /**PATH E:\Archivos 2026-II\ARQUI-JUAN CARLOS\PROYECTOS\Asia_Hotel (2) (1)\Asia_Hotel\resources\views/publico/inicio.blade.php ENDPATH**/ ?>