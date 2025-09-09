

<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'placeholder' => null,
    'trailingAddOn' => null,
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
    'placeholder' => null,
    'trailingAddOn' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="flex">
    <label>
        <select <?php echo e($attributes->merge(['class' => 'form-select bg-transparent text-xs font-lex block pl-3 pr-10 py-2.5 leading-6 border-gray-300 rounded-md focus:outline-none focus:shadow-outline-blue focus:border-blue-300 sm:leading-5' . ($trailingAddOn ? ' rounded-r-none' : '')])); ?>>
            <!--[if BLOCK]><![endif]--><?php if($placeholder): ?>
                <option disabled value=""><?php echo e($placeholder); ?></option>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

            <?php echo e($slot); ?>

        </select>
    </label>

    <!--[if BLOCK]><![endif]--><?php if($trailingAddOn): ?>
        <?php echo e($trailingAddOn); ?>

    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\jerry\projects\smartAcc-main\smartAcc-main\resources\views/components/input/select.blade.php ENDPATH**/ ?>