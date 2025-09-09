<div class="bg-white p-4 shadow rounded-lg ">
    <h2 class="text-lg font-semibold mb-4 font-mono"><?php echo e($title ?? 'Table'); ?></h2>
    <table class="w-full border-collapse">
        <thead class="">
        <tr class="bg-indigo-500 text-white font-merri">
            <?php echo e($head); ?>

        </tr>
        </thead>
        <tbody>
        <?php echo e($slot); ?>

        </tbody>
    </table>
</div>
<?php /**PATH C:\jerry\projects\smartAcc-main\smartAcc-main\resources\views/components/table/temp.blade.php ENDPATH**/ ?>