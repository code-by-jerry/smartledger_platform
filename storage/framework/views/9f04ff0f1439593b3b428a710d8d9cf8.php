<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label' => '',
    'title' => '',
    'value' => '',
    'bgColor' => 'bg-indigo-100',
    'icon' => '',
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
    'label' => '',
    'title' => '',
    'value' => '',
    'bgColor' => 'bg-indigo-100',
    'icon' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="bg-white p-4 shadow rounded-lg flex items-center hover:shadow-md transform transition-all ease-in-out hover:scale-105">
    <div class="p-3 <?php echo e($bgColor); ?> text-indigo-600 rounded-full"><?php echo e($slot); ?></div>
    <div class="ml-4">
        <p class="text-gray-500 text-sm font-asul tracking-wider font-semibold"><?php echo e($title); ?></p>
        <p class="text-xl font-semibold font-lex inline-flex items-center gap-x-0.5"> <?php echo $icon ?? ''; ?><?php echo e($value); ?></p>
    </div>
</div>
<?php /**PATH C:\jerry\projects\smartAcc-main\smartAcc-main\resources\views/components/cards/card1.blade.php ENDPATH**/ ?>