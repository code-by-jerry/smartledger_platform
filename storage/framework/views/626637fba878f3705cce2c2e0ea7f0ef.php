<div>
    <div class="bg-white p-4 shadow rounded-lg flex justify-between items-center mb-6">
        
        <?php if (isset($component)) { $__componentOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.head','data' => ['header' => 'Supplier']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['header' => 'Supplier']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0)): ?>
<?php $attributes = $__attributesOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0; ?>
<?php unset($__attributesOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0)): ?>
<?php $component = $__componentOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0; ?>
<?php unset($__componentOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0); ?>
<?php endif; ?>
        <!-- Search & Filter Container -->
        <div class="flex items-center gap-4">
            <!-- Search Bar -->
            <?php if (isset($component)) { $__componentOriginal1e3ee334ec09110b6d61d9fa0a61fe48 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e3ee334ec09110b6d61d9fa0a61fe48 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter.search','data' => ['wire:model.live.debounce.300ms' => 'search']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter.search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.live.debounce.300ms' => 'search']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1e3ee334ec09110b6d61d9fa0a61fe48)): ?>
<?php $attributes = $__attributesOriginal1e3ee334ec09110b6d61d9fa0a61fe48; ?>
<?php unset($__attributesOriginal1e3ee334ec09110b6d61d9fa0a61fe48); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1e3ee334ec09110b6d61d9fa0a61fe48)): ?>
<?php $component = $__componentOriginal1e3ee334ec09110b6d61d9fa0a61fe48; ?>
<?php unset($__componentOriginal1e3ee334ec09110b6d61d9fa0a61fe48); ?>
<?php endif; ?>
            <!-- Filter Button -->
            <?php if (isset($component)) { $__componentOriginal70c0df60926926ff7e9595be17d605e8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal70c0df60926926ff7e9595be17d605e8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter.btn','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter.btn'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal70c0df60926926ff7e9595be17d605e8)): ?>
<?php $attributes = $__attributesOriginal70c0df60926926ff7e9595be17d605e8; ?>
<?php unset($__attributesOriginal70c0df60926926ff7e9595be17d605e8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal70c0df60926926ff7e9595be17d605e8)): ?>
<?php $component = $__componentOriginal70c0df60926926ff7e9595be17d605e8; ?>
<?php unset($__componentOriginal70c0df60926926ff7e9595be17d605e8); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal2996c05fdeba7e8f49a45aa54dbe8b3a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2996c05fdeba7e8f49a45aa54dbe8b3a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.excel','data' => ['wire:click' => 'export']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button.excel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'export']); ?>Excel <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2996c05fdeba7e8f49a45aa54dbe8b3a)): ?>
<?php $attributes = $__attributesOriginal2996c05fdeba7e8f49a45aa54dbe8b3a; ?>
<?php unset($__attributesOriginal2996c05fdeba7e8f49a45aa54dbe8b3a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2996c05fdeba7e8f49a45aa54dbe8b3a)): ?>
<?php $component = $__componentOriginal2996c05fdeba7e8f49a45aa54dbe8b3a; ?>
<?php unset($__componentOriginal2996c05fdeba7e8f49a45aa54dbe8b3a); ?>
<?php endif; ?>

            <a href="<?php echo e(route('supplier.pdf', ['search' => $search, 'start_date' => $start_date, 'end_date' => $end_date])); ?>"
               target="_blank">
                <?php if (isset($component)) { $__componentOriginal52d79a2ab6df5c7925c5df7f5d6cfe3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal52d79a2ab6df5c7925c5df7f5d6cfe3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.pdf','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button.pdf'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Pdf <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal52d79a2ab6df5c7925c5df7f5d6cfe3d)): ?>
<?php $attributes = $__attributesOriginal52d79a2ab6df5c7925c5df7f5d6cfe3d; ?>
<?php unset($__attributesOriginal52d79a2ab6df5c7925c5df7f5d6cfe3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal52d79a2ab6df5c7925c5df7f5d6cfe3d)): ?>
<?php $component = $__componentOriginal52d79a2ab6df5c7925c5df7f5d6cfe3d; ?>
<?php unset($__componentOriginal52d79a2ab6df5c7925c5df7f5d6cfe3d); ?>
<?php endif; ?>
            </a>
        </div>
    </div>

    <?php if (isset($component)) { $__componentOriginalfc13c98dc0bd9cdc609db024926d638d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc13c98dc0bd9cdc609db024926d638d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter.drop-section','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter.drop-section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
        <div class="w-28 border rounded-md md:w-auto">
            <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'Start Date','type' => 'date','wire:model' => 'start_date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Start Date','type' => 'date','wire:model' => 'start_date']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3)): ?>
<?php $attributes = $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3; ?>
<?php unset($__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal648a88f6fddf5b5eae5979d80e252dd3)): ?>
<?php $component = $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3; ?>
<?php unset($__componentOriginal648a88f6fddf5b5eae5979d80e252dd3); ?>
<?php endif; ?>
        </div>
        <div class="w-28 border rounded-md md:w-auto">
            <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'End Date','type' => 'date','wire:model' => 'end_date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'End Date','type' => 'date','wire:model' => 'end_date']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3)): ?>
<?php $attributes = $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3; ?>
<?php unset($__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal648a88f6fddf5b5eae5979d80e252dd3)): ?>
<?php $component = $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3; ?>
<?php unset($__componentOriginal648a88f6fddf5b5eae5979d80e252dd3); ?>
<?php endif; ?>
        </div>
        <div>
            <?php if (isset($component)) { $__componentOriginale1e6afe1f05044e6c94c5fe87a5cf193 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale1e6afe1f05044e6c94c5fe87a5cf193 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.filter','data' => ['wire:click' => 'applyDateFilter']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button.filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'applyDateFilter']); ?>Filter <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale1e6afe1f05044e6c94c5fe87a5cf193)): ?>
<?php $attributes = $__attributesOriginale1e6afe1f05044e6c94c5fe87a5cf193; ?>
<?php unset($__attributesOriginale1e6afe1f05044e6c94c5fe87a5cf193); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale1e6afe1f05044e6c94c5fe87a5cf193)): ?>
<?php $component = $__componentOriginale1e6afe1f05044e6c94c5fe87a5cf193; ?>
<?php unset($__componentOriginale1e6afe1f05044e6c94c5fe87a5cf193); ?>
<?php endif; ?>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfc13c98dc0bd9cdc609db024926d638d)): ?>
<?php $attributes = $__attributesOriginalfc13c98dc0bd9cdc609db024926d638d; ?>
<?php unset($__attributesOriginalfc13c98dc0bd9cdc609db024926d638d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfc13c98dc0bd9cdc609db024926d638d)): ?>
<?php $component = $__componentOriginalfc13c98dc0bd9cdc609db024926d638d; ?>
<?php unset($__componentOriginalfc13c98dc0bd9cdc609db024926d638d); ?>
<?php endif; ?>

    <!-- Transactions Table -->
    <?php if (isset($component)) { $__componentOriginalb2d5ef2da6a10b4ca312969cae103678 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2d5ef2da6a10b4ca312969cae103678 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.temp','data' => ['title' => 'Supplier']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table.temp'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Supplier']); ?>
         <?php $__env->slot('head', null, []); ?> 
            
            
            <th class="p-2 text-left" width="5%">#</th>
            <th class="p-2 text-left" width="auto">Supplier Details</th>
            <th class="p-2 text-left" width="15%">Balance</th>
            <th class="p-2 text-left" width="15%">Status</th>
            <th class="p-2 text-center" width="15%">Actions</th>
         <?php $__env->endSlot(); ?>

        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index=>$row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-t font-lex font-semibold tracking-wider">
                <td class="p-2"><a href="<?php echo e(route('transaction.page',[$row->id])); ?>"><?php echo e($index+1); ?></td>
                <td class="p-2 inline-flex items-center">
                    <div class="flex items-center gap-x-3">
                        <div class="capitalize"><a href="<?php echo e(route('transaction.page',[$row->id])); ?>"><?php echo e($row->name); ?></a>
                        </div>
                        <div class="inline-flex items-center text-xs pt-1 gap-x-2 ">
                            <span class="text-gray-500 font-semibold">Cr:</span>
                            <span class="<?php echo e($row->totalCredit > 0 ? 'text-green-500' : 'text-gray-400'); ?> pl-2">
                              ₹ <?php echo e(number_format($row->totalCredit, 2)); ?>

                              </span>
                        </div>
                        <div class="inline-flex items-center text-xs pt-1 gap-x-2 ">
                            <span class="text-gray-500 font-semibold">Db :</span>
                            <span class="<?php echo e($row->totalDebit > 0 ? 'text-red-500' : 'text-gray-400'); ?> pl-2">
                             ₹ <?php echo e(number_format($row->totalDebit, 2)); ?>

                            </span>
                        </div>
                    </div>
                </td>
                <td class="p-2 text-green-500 text-left">
                    <a href="<?php echo e(route('transaction.page',[$row->id])); ?>">
                        <span class="font-semibold
                        <?php if($row->balance < 0): ?>
                                text-red-600
                            <?php else: ?> <?php endif; ?>">
                            ₹ <?php echo e(number_format($row->balance, 2)); ?>

                            </span>
                    </a></td>
                <td class="p-2 text-left">
                    <div class="">

                        <?php if (isset($component)) { $__componentOriginal1e56c72f27c9a3355932ffb88dff8263 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1e56c72f27c9a3355932ffb88dff8263 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge.pending-badge','data' => ['status' => $row->other]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge.pending-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($row->other)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1e56c72f27c9a3355932ffb88dff8263)): ?>
<?php $attributes = $__attributesOriginal1e56c72f27c9a3355932ffb88dff8263; ?>
<?php unset($__attributesOriginal1e56c72f27c9a3355932ffb88dff8263); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1e56c72f27c9a3355932ffb88dff8263)): ?>
<?php $component = $__componentOriginal1e56c72f27c9a3355932ffb88dff8263; ?>
<?php unset($__componentOriginal1e56c72f27c9a3355932ffb88dff8263); ?>
<?php endif; ?>

                        
                        
                        
                        
                        
                        
                        
                    </div>
                </td>
                <td class="p-2 text-center">
                    <span><?php if (isset($component)) { $__componentOriginal33da6640cbe7d6c3a4010c7f4798eed7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal33da6640cbe7d6c3a4010c7f4798eed7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.edit','data' => ['wire:click' => 'edit('.e($row->id).')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button.edit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'edit('.e($row->id).')']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal33da6640cbe7d6c3a4010c7f4798eed7)): ?>
<?php $attributes = $__attributesOriginal33da6640cbe7d6c3a4010c7f4798eed7; ?>
<?php unset($__attributesOriginal33da6640cbe7d6c3a4010c7f4798eed7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal33da6640cbe7d6c3a4010c7f4798eed7)): ?>
<?php $component = $__componentOriginal33da6640cbe7d6c3a4010c7f4798eed7; ?>
<?php unset($__componentOriginal33da6640cbe7d6c3a4010c7f4798eed7); ?>
<?php endif; ?></span>
                    <span><?php if (isset($component)) { $__componentOriginalc9f266a4795c6091a36d539e9ac3ca65 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.delete','data' => ['wire:click' => 'getDelete('.e($row->id).')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'getDelete('.e($row->id).')']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65)): ?>
<?php $attributes = $__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65; ?>
<?php unset($__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc9f266a4795c6091a36d539e9ac3ca65)): ?>
<?php $component = $__componentOriginalc9f266a4795c6091a36d539e9ac3ca65; ?>
<?php unset($__componentOriginalc9f266a4795c6091a36d539e9ac3ca65); ?>
<?php endif; ?></span>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2d5ef2da6a10b4ca312969cae103678)): ?>
<?php $attributes = $__attributesOriginalb2d5ef2da6a10b4ca312969cae103678; ?>
<?php unset($__attributesOriginalb2d5ef2da6a10b4ca312969cae103678); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2d5ef2da6a10b4ca312969cae103678)): ?>
<?php $component = $__componentOriginalb2d5ef2da6a10b4ca312969cae103678; ?>
<?php unset($__componentOriginalb2d5ef2da6a10b4ca312969cae103678); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal2b3245a5746dec4123f46f887cebc745 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2b3245a5746dec4123f46f887cebc745 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal.delete','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2b3245a5746dec4123f46f887cebc745)): ?>
<?php $attributes = $__attributesOriginal2b3245a5746dec4123f46f887cebc745; ?>
<?php unset($__attributesOriginal2b3245a5746dec4123f46f887cebc745); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2b3245a5746dec4123f46f887cebc745)): ?>
<?php $component = $__componentOriginal2b3245a5746dec4123f46f887cebc745; ?>
<?php unset($__componentOriginal2b3245a5746dec4123f46f887cebc745); ?>
<?php endif; ?>
    <div class="my-5 mb-12"><?php echo e($list->links()); ?></div>

    <?php if (isset($component)) { $__componentOriginalda074efadb5da906410cf6de45ef064e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalda074efadb5da906410cf6de45ef064e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.create','data' => ['id' => $vid]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.create'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($vid)]); ?>
        <div class="w-full flex gap-5">
            <div class="w-full flex flex-col gap-5">
                <div class="flex gap-5">
                    <?php if (isset($component)) { $__componentOriginal6cf02f362f09909f9b86e138f33a8609 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6cf02f362f09909f9b86e138f33a8609 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.radio.btn','data' => ['value' => '1','wire:model' => 'party_type','checked' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('radio.btn'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => '1','wire:model' => 'party_type','checked' => true]); ?>Customer <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6cf02f362f09909f9b86e138f33a8609)): ?>
<?php $attributes = $__attributesOriginal6cf02f362f09909f9b86e138f33a8609; ?>
<?php unset($__attributesOriginal6cf02f362f09909f9b86e138f33a8609); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6cf02f362f09909f9b86e138f33a8609)): ?>
<?php $component = $__componentOriginal6cf02f362f09909f9b86e138f33a8609; ?>
<?php unset($__componentOriginal6cf02f362f09909f9b86e138f33a8609); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal6cf02f362f09909f9b86e138f33a8609 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6cf02f362f09909f9b86e138f33a8609 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.radio.btn','data' => ['value' => '2','wire:model' => 'party_type']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('radio.btn'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['value' => '2','wire:model' => 'party_type']); ?>Supplier <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6cf02f362f09909f9b86e138f33a8609)): ?>
<?php $attributes = $__attributesOriginal6cf02f362f09909f9b86e138f33a8609; ?>
<?php unset($__attributesOriginal6cf02f362f09909f9b86e138f33a8609); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6cf02f362f09909f9b86e138f33a8609)): ?>
<?php $component = $__componentOriginal6cf02f362f09909f9b86e138f33a8609; ?>
<?php unset($__componentOriginal6cf02f362f09909f9b86e138f33a8609); ?>
<?php endif; ?>
                </div>
                <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'Name','wire:model' => 'name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Name','wire:model' => 'name']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3)): ?>
<?php $attributes = $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3; ?>
<?php unset($__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal648a88f6fddf5b5eae5979d80e252dd3)): ?>
<?php $component = $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3; ?>
<?php unset($__componentOriginal648a88f6fddf5b5eae5979d80e252dd3); ?>
<?php endif; ?>
                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="text-red-600 text-xs font-lex"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'Phone','wire:model' => 'phone']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Phone','wire:model' => 'phone']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3)): ?>
<?php $attributes = $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3; ?>
<?php unset($__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal648a88f6fddf5b5eae5979d80e252dd3)): ?>
<?php $component = $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3; ?>
<?php unset($__componentOriginal648a88f6fddf5b5eae5979d80e252dd3); ?>
<?php endif; ?>
                
                <?php if (isset($component)) { $__componentOriginal1151e6540e916b067af441ea3ea74c0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1151e6540e916b067af441ea3ea74c0b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.modal-select','data' => ['label' => 'Status','wire:model' => 'other']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.modal-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Status','wire:model' => 'other']); ?>
                    <option value="New">New</option>
                    <option value="Pending">Pending</option>
                    <option value="Closed">Closed</option>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1151e6540e916b067af441ea3ea74c0b)): ?>
<?php $attributes = $__attributesOriginal1151e6540e916b067af441ea3ea74c0b; ?>
<?php unset($__attributesOriginal1151e6540e916b067af441ea3ea74c0b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1151e6540e916b067af441ea3ea74c0b)): ?>
<?php $component = $__componentOriginal1151e6540e916b067af441ea3ea74c0b; ?>
<?php unset($__componentOriginal1151e6540e916b067af441ea3ea74c0b); ?>
<?php endif; ?>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalda074efadb5da906410cf6de45ef064e)): ?>
<?php $attributes = $__attributesOriginalda074efadb5da906410cf6de45ef064e; ?>
<?php unset($__attributesOriginalda074efadb5da906410cf6de45ef064e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalda074efadb5da906410cf6de45ef064e)): ?>
<?php $component = $__componentOriginalda074efadb5da906410cf6de45ef064e; ?>
<?php unset($__componentOriginalda074efadb5da906410cf6de45ef064e); ?>
<?php endif; ?>

    <div
        class="fixed bottom-0 bg-white p-4 font-lex text-xs shadow rounded-lg mt-4 max-w-max mb-4 flex items-center justify-start gap-x-6">
        <div class="inline-flex items-center ">
            <span class="text-gray-400 font-semibold">Total Balance : </span>
            <span class="font-semibold  text-blue-500 inline-flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="size-5 icon icon-tabler icons-tabler-outline icon-tabler-currency-rupee">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M18 5h-11h3a4 4 0 0 1 0 8h-3l6 6"/>
                    <path d="M7 9l11 0"/>
                </svg>
               <span class="text-blue-600"> <?php echo e(number_format($balanceSum, 2)); ?></span>
            </span>
        </div>
        <div class="inline-flex items-center">
            <span class="text-gray-400 font-semibold">Total Credit :</span>
            <span class="font-semibold  text-green-500 inline-flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="size-5 icon icon-tabler icons-tabler-outline icon-tabler-currency-rupee">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M18 5h-11h3a4 4 0 0 1 0 8h-3l6 6"/>
                    <path d="M7 9l11 0"/>
                </svg>
                <span class="text-green-600"><?php echo e(number_format($totalCreditSum, 2)); ?></span>
            </span>
        </div>
        <div class="inline-flex items-center">
            <span class="text-gray-400 font-semibold">Total Debit :</span>
            <span class="font-semibold  text-red-500 inline-flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="size-5 icon icon-tabler icons-tabler-outline icon-tabler-currency-rupee">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M18 5h-11h3a4 4 0 0 1 0 8h-3l6 6"/>
                    <path d="M7 9l11 0"/>
                </svg>
                <span class="text-red-600"> <?php echo e(number_format($totalDebitSum, 2)); ?></span>
            </span>
        </div>
    </div>

    <div class="fixed bottom-1 right-6 max-w-max py-4 flex items-center gap-x-3">
        
        
            <button wire:click="toggleInactiveFilter" class="inline-flex items-center gap-x-1 px-4 py-2 text-gray-600">
                <!--[if BLOCK]><![endif]--><?php if($is_active): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path
                            d="M3.53 2.47a.75.75 0 0 0-1.06 1.06l18 18a.75.75 0 1 0 1.06-1.06l-18-18ZM22.676 12.553a11.249 11.249 0 0 1-2.631 4.31l-3.099-3.099a5.25 5.25 0 0 0-6.71-6.71L7.759 4.577a11.217 11.217 0 0 1 4.242-.827c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113Z"/>
                        <path
                            d="M15.75 12c0 .18-.013.357-.037.53l-4.244-4.243A3.75 3.75 0 0 1 15.75 12ZM12.53 15.713l-4.243-4.244a3.75 3.75 0 0 0 4.244 4.243Z"/>
                        <path
                            d="M6.75 12c0-.619.107-1.213.304-1.764l-3.1-3.1a11.25 11.25 0 0 0-2.63 4.31c-.12.362-.12.752 0 1.114 1.489 4.467 5.704 7.69 10.675 7.69 1.5 0 2.933-.294 4.242-.827l-2.477-2.477A5.25 5.25 0 0 1 6.75 12Z"/>
                    </svg>
                <?php else: ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                        <path fill-rule="evenodd"
                              d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z"
                              clip-rule="evenodd"/>
                    </svg>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </button>
        <button wire:click="save"
                class="px-4 py-2 rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 text-white shadow-md
        flex items-center gap-2 hover:scale-105 transition-transform">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="icon icon-tabler icons-tabler-outline icon-tabler-plus"><path stroke="none"
                                                                                          d="M0 0h24v24H0z"
                                                                                          fill="none"/><path
                        d="M12 5l0 14"/><path d="M5 12l14 0"/>
                </svg>
            </span>
            <span class="text-lg font-semibold">Add Supplier</span>
        </button>
    </div>
</div>
<?php /**PATH C:\jerry\projects\smartAcc-main\smartAcc-main\resources\views/livewire/pages/supplier.blade.php ENDPATH**/ ?>