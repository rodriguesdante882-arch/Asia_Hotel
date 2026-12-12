<?php $__env->startSection('title','Disponibilidad'); ?>
<?php $__env->startSection('contenido'); ?>
<header class="heading">
    <div>
        <p class="eyebrow">Recepción</p>
        <h1>Disponibilidad</h1>
        <p class="muted">Consulta las fechas de la estadía y el estado actual de cada habitación.</p>
    </div>
    <a class="btn" href="<?php echo e(route('reservas.nueva',['entrada'=>$entrada,'salida'=>$salida])); ?>">+ Nueva reserva</a>
</header>
<?php
        $libres = $habitaciones->filter(fn ($h) => !$h->reservada && $h->categoria->activa)->count();
?>
<div class="kpis">
    <div class="kpi dark">
        <small>Libres en el período</small>
        <strong><?php echo e($libres); ?></strong>
    </div>
    <div class="kpi">
        <small>Con reserva en el período</small>
        <strong><?php echo e($habitaciones->where('reservada',true)->count()); ?></strong>
    </div>
    <div class="kpi">
        <small>Ocupadas ahora</small>
        <strong><?php echo e($habitaciones->where('estado_operativo','OCUPADA')->count()); ?></strong>
    </div>
    <div class="kpi">
        <small>En limpieza ahora</small>
        <strong><?php echo e($habitaciones->where('estado_operativo','LIMPIEZA')->count()); ?></strong>
    </div>
</div>
<form class="box filters" method="get" action="<?php echo e(route('panel')); ?>">
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'entrada','label' => 'Entrada','type' => 'date','value' => $entrada,'required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'entrada','label' => 'Entrada','type' => 'date','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($entrada),'required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'salida','label' => 'Salida','type' => 'date','value' => $salida,'required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'salida','label' => 'Salida','type' => 'date','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($salida),'required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginaled2cde6083938c436304f332ba96bb7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled2cde6083938c436304f332ba96bb7c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.select','data' => ['name' => 'piso','label' => 'Piso']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'piso','label' => 'Piso']); ?>
        <option value="">Todos</option>
        <?php for($i=1;$i<=4;$i++): ?>
            <option value="<?php echo e($i); ?>" <?php if(request('piso')==$i): echo 'selected'; endif; ?>><?php echo e($i); ?></option>
        <?php endfor; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaled2cde6083938c436304f332ba96bb7c)): ?>
<?php $attributes = $__attributesOriginaled2cde6083938c436304f332ba96bb7c; ?>
<?php unset($__attributesOriginaled2cde6083938c436304f332ba96bb7c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaled2cde6083938c436304f332ba96bb7c)): ?>
<?php $component = $__componentOriginaled2cde6083938c436304f332ba96bb7c; ?>
<?php unset($__componentOriginaled2cde6083938c436304f332ba96bb7c); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginaled2cde6083938c436304f332ba96bb7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled2cde6083938c436304f332ba96bb7c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.select','data' => ['name' => 'categoria','label' => 'Categoría']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'categoria','label' => 'Categoría']); ?>
        <option value="">Todas</option>
        <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($c->id); ?>" <?php if(request('categoria')==$c->id): echo 'selected'; endif; ?>><?php echo e($c->nombre); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaled2cde6083938c436304f332ba96bb7c)): ?>
<?php $attributes = $__attributesOriginaled2cde6083938c436304f332ba96bb7c; ?>
<?php unset($__attributesOriginaled2cde6083938c436304f332ba96bb7c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaled2cde6083938c436304f332ba96bb7c)): ?>
<?php $component = $__componentOriginaled2cde6083938c436304f332ba96bb7c; ?>
<?php unset($__componentOriginaled2cde6083938c436304f332ba96bb7c); ?>
<?php endif; ?>
    <button class="btn light">Consultar</button>
</form>
<?php $__empty_1 = true; $__currentLoopData = $habitaciones->groupBy('piso'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $piso=>$lista): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <section class="floor">
        <h2>Piso <?php echo e($piso); ?></h2>
        <div class="roomgrid">
            <?php $__currentLoopData = $lista; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="<?php echo \Illuminate\Support\Arr::toCssClasses(['room','blocked'=>$h->reservada || !$h->categoria->activa]); ?>">
                    <div class="roomhead">
                        <strong class="num"><?php echo e($h->numero); ?></strong>
                        <span class="pill"><?php echo e($h->reservada ? 'Reservada' : ($h->categoria->activa ? 'Libre' : 'Inactiva')); ?></span>
                    </div>
                    <span><?php echo e($h->categoria->nombre); ?></span>
                    <small>S/ <?php echo e($h->categoria->tarifa_base); ?> por noche</small>
                    <small>Ahora · <?php echo e(ucfirst(strtolower($h->estado_operativo))); ?></small>
                    <?php if(!$h->reservada && $h->categoria->activa && $entrada>=today()->toDateString()): ?>
                        <a href="<?php echo e(route('reservas.nueva',['habitacion_id'=>$h->id,'entrada'=>$entrada,'salida'=>$salida])); ?>">Reservar habitación</a>
                    <?php endif; ?>
                    <?php if($h->estado_operativo==='LIMPIEZA'): ?>
                        <form method="post" action="<?php echo e(route('habitaciones.limpieza',$h)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="linkbtn">Confirmar limpieza</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="empty">No hay habitaciones activas con esos filtros.</p>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\Archivos 2026-II\ARQUI-JUAN CARLOS\PROYECTOS\Asia_Hotel (2) (1)\Asia_Hotel\resources\views/recepcion/panel.blade.php ENDPATH**/ ?>