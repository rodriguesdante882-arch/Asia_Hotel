<?php $__env->startSection('title','Administración'); ?>
<?php $__env->startSection('contenido'); ?>
<header class="heading">
    <div>
        <p class="eyebrow">Control del hotel</p>
        <h1>Administración</h1>
    </div>
    <a class="btn light" href="<?php echo e(route('admin.bitacora')); ?>">Ver bitácora</a>
</header>
<section class="box">
    <div class="subhead">
        <h2>Categorías y tarifas</h2>
        <a class="btn small" href="<?php echo e(route('categorias.nueva')); ?>">+ Categoría</a>
    </div>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th>Tarifa por noche</th>
                    <th>Estado</th>
                    <th>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($c->nombre); ?></td>
                        <td>S/ <?php echo e($c->tarifa_base); ?></td>
                        <td><?php echo e($c->activa ? 'Activa' : 'Inactiva'); ?></td>
                        <td>
                            <a href="<?php echo e(route('categorias.editar',$c)); ?>">Editar</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</section>
<section class="box">
    <div class="subhead">
        <h2>Cuentas de acceso</h2>
        <a class="btn small" href="<?php echo e(route('usuarios.nuevo')); ?>">+ Usuario</a>
    </div>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($u->name); ?></td>
                        <td><?php echo e($u->email); ?></td>
                        <td><?php echo e($u->telefono ?: 'Sin registrar'); ?></td>
                        <td><?php echo e(ucfirst($u->rol)); ?></td>
                        <td><?php echo e($u->activo ? 'Activa' : 'Inactiva'); ?></td>
                        <td>
                            <a href="<?php echo e(route('usuarios.editar',$u)); ?>">Editar</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</section>
<section class="box">
    <div class="subhead">
        <h2>Inventario de habitaciones</h2>
        <a class="btn small" href="<?php echo e(route('habitaciones.nueva')); ?>">+ Habitación</a>
    </div>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Piso</th>
                    <th>Categoría</th>
                    <th>Capacidad</th>
                    <th>Camas</th>
                    <th>En servicio</th>
                    <th>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $habitaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($h->numero); ?></td>
                        <td><?php echo e($h->piso); ?></td>
                        <td><?php echo e($h->categoria->nombre); ?></td>
                        <td><?php echo e($h->capacidad); ?></td>
                        <td><?php echo e($h->camas); ?></td>
                        <td><?php echo e($h->activa ? 'Sí' : 'No'); ?></td>
                        <td>
                            <a href="<?php echo e(route('habitaciones.editar',$h)); ?>">Editar</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\Archivos 2026-II\ARQUI-JUAN CARLOS\PROYECTOS\Asia_Hotel (2) (1)\Asia_Hotel\resources\views/administracion/index.blade.php ENDPATH**/ ?>