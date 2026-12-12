<?php if(session('ok')): ?>
    <div class="notice" role="status"><?php echo e(session('ok')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div class="notice" role="alert">
        <strong>Revise los datos ingresados.</strong>
        <ul>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mensaje): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($mensaje); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>
<?php /**PATH E:\Archivos 2026-II\ARQUI-JUAN CARLOS\PROYECTOS\Asia_Hotel (2) (1)\Asia_Hotel\resources\views/components/alerts.blade.php ENDPATH**/ ?>