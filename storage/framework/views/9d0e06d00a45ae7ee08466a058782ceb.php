<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['name']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
        $paths = [
            'panel'=>'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
            'reservas'=>'M4 5h16v16H4z M8 3v4 M16 3v4 M4 10h16 M8 14h3 M14 14h2',
            'huespedes'=>'M12 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M4 21c0-8 16-8 16 0',
            'reportes'=>'M3 3v17h18 M7 16v-4 M12 16V8 M17 16V5',
            'admin'=>'M3 7h18 M3 17h18 M8 4v6 M16 14v6',
        ];
?>
<svg class="icon" aria-hidden="true" viewBox="0 0 24 24">
    <path d="<?php echo e($paths[$name]); ?>">
    </path>
</svg>
<?php /**PATH E:\Archivos 2026-II\ARQUI-JUAN CARLOS\PROYECTOS\Asia_Hotel (2) (1)\Asia_Hotel\resources\views/components/icon.blade.php ENDPATH**/ ?>