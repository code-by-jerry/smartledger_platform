<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'status',
    ]));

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

foreach (array_filter(([
    'status',
    ]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $colors = [
        'New' => 'animation bg-gradient-to-r from-green-400/70 to-green-600 text-white',
        'Pending' => 'bg-gradient-to-r from-yellow-400/70 to-yellow-600 text-white',
        'Closed' => 'bg-gradient-to-r from-red-400/70 to-red-600 text-white',
    ];

    $badgeClass = $colors[$status] ?? 'bg-gray-500 text-white';
?>

<span class="px-3 py-1 rounded-lg font-semibold <?php echo e($badgeClass); ?>">
    <?php echo e($status); ?>

</span>

<?php /**PATH C:\jerry\projects\smartAcc-main\smartAcc-main\resources\views/components/badge/pending-badge.blade.php ENDPATH**/ ?>