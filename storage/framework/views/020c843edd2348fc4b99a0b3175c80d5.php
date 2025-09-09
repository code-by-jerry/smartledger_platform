<!-- Delete Record -->
<?php if (isset($component)) { $__componentOriginaldc6ea9e6cb99ae67e12910a2898ef296 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc6ea9e6cb99ae67e12910a2898ef296 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal.confirmation','data' => ['wire:model.defer' => 'showDeleteModal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal.confirmation'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.defer' => 'showDeleteModal']); ?>
     <?php $__env->slot('title', null, []); ?> Delete Entry <?php $__env->endSlot(); ?>
     <?php $__env->slot('content', null, []); ?> 
        <div class="py-8 text-cool-gray-700 ">Are you sure you? This action is irreversible.</div>
     <?php $__env->endSlot(); ?>
     <?php $__env->slot('footer', null, []); ?> 
        <div class=" flex gap-5 justify-end">
            <button wire:click.prevent="$set('showDeleteModal', false)" class="px-4 py-2 bg-gray-600 text-white font-lex rounded">Cancel</button>
            <button wire:click.prevent="trashData" class="px-4 py-2 bg-red-600 text-white font-lex rounded">Delete</button>
        </div>
     <?php $__env->endSlot(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldc6ea9e6cb99ae67e12910a2898ef296)): ?>
<?php $attributes = $__attributesOriginaldc6ea9e6cb99ae67e12910a2898ef296; ?>
<?php unset($__attributesOriginaldc6ea9e6cb99ae67e12910a2898ef296); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldc6ea9e6cb99ae67e12910a2898ef296)): ?>
<?php $component = $__componentOriginaldc6ea9e6cb99ae67e12910a2898ef296; ?>
<?php unset($__componentOriginaldc6ea9e6cb99ae67e12910a2898ef296); ?>
<?php endif; ?>
<?php /**PATH C:\jerry\projects\smartAcc-main\smartAcc-main\resources\views/components/modal/delete.blade.php ENDPATH**/ ?>