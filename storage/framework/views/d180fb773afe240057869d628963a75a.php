<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

        <!-- Styles -->
        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    </head>
    <body class="font-sans antialiased">
    <div class="flex flex-col h-screen"
         x-data="{ sidebarOpen: true, dateFilter: 'Custom Range', startDate: '', endDate: '' }">
        <div class="flex flex-1">
            <!-- Sidebar -->
            <?php if (isset($component)) { $__componentOriginala77a4434b13c99a7dbff9782ed618159 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala77a4434b13c99a7dbff9782ed618159 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.menu.sidemenu','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('menu.sidemenu'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala77a4434b13c99a7dbff9782ed618159)): ?>
<?php $attributes = $__attributesOriginala77a4434b13c99a7dbff9782ed618159; ?>
<?php unset($__attributesOriginala77a4434b13c99a7dbff9782ed618159); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala77a4434b13c99a7dbff9782ed618159)): ?>
<?php $component = $__componentOriginala77a4434b13c99a7dbff9782ed618159; ?>
<?php unset($__componentOriginala77a4434b13c99a7dbff9782ed618159); ?>
<?php endif; ?>

            <div class="h-screen overflow-y-auto flex-1 p-6" x-data="{ showFilter: false, startDate: '', endDate: '' }">
                <!-- Top Navbar -->
                <?php echo e($slot); ?>

            </div>
        </div>
    </div>

        <?php echo $__env->yieldPushContent('modals'); ?>

        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    </body>
</html>
<?php /**PATH C:\jerry\projects\smartAcc-main\smartAcc-main\resources\views/layouts/web.blade.php ENDPATH**/ ?>