<div>
    <div class="bg-white p-4 shadow rounded-lg flex justify-between items-center mb-6">
        
        <?php if (isset($component)) { $__componentOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.head','data' => ['header' => 'Transaction']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['header' => 'Transaction']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter.search','data' => ['wire:model.live' => 'searchTerm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter.search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.live' => 'searchTerm']); ?>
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
            <!--[if BLOCK]><![endif]--><?php if($party_id): ?>
                <a href="<?php echo e(route('transactions.pdf', ['partyId' => $party_id])); ?>?searchTerm=<?php echo e($searchTerm); ?>&dateFilter=<?php echo e($dateFilter); ?>&startDate=<?php echo e($start_date); ?>&endDate=<?php echo e($end_date); ?>"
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
            <?php else: ?>
                <button disabled class="px-4 py-2 bg-gray-400 text-white rounded-md cursor-not-allowed">
                    Pdf
                </button>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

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
        <div class="w-full md:w-auto">
            <?php if (isset($component)) { $__componentOriginalec0f377b60f1e2ad7b17ff3295f4376d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalec0f377b60f1e2ad7b17ff3295f4376d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.select','data' => ['wire:model.live' => 'dateFilter','class' => 'w-40 md:w-40','label' => 'Sort BY Date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.live' => 'dateFilter','class' => 'w-40 md:w-40','label' => 'Sort BY Date']); ?>
                <option value="custom_range">Custom Range</option>
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="last_15_days">Last 15 Days</option>
                <option value="last_30_days">Last 30 Days</option>
                <option value="last_90_days">Last 90 Days</option>
                <option value="last_180_days">Last 180 Days</option>
                <option value="all">All Dates</option>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalec0f377b60f1e2ad7b17ff3295f4376d)): ?>
<?php $attributes = $__attributesOriginalec0f377b60f1e2ad7b17ff3295f4376d; ?>
<?php unset($__attributesOriginalec0f377b60f1e2ad7b17ff3295f4376d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalec0f377b60f1e2ad7b17ff3295f4376d)): ?>
<?php $component = $__componentOriginalec0f377b60f1e2ad7b17ff3295f4376d; ?>
<?php unset($__componentOriginalec0f377b60f1e2ad7b17ff3295f4376d); ?>
<?php endif; ?>
        </div>
        <!--[if BLOCK]><![endif]--><?php if($dateFilter == 'custom_range'): ?>
            <div class="w-28 rounded-md md:w-auto flex items-center gap-x-3">
                <div class="w-full md:w-auto">
                    <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'Start Date','type' => 'date','wire:model.live' => 'start_date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Start Date','type' => 'date','wire:model.live' => 'start_date']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'End Date','type' => 'date','wire:model.live' => 'end_date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'End Date','type' => 'date','wire:model.live' => 'end_date']); ?>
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
            </div>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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

    <div class="w-1/3  grid grid-cols-1 md-grid-cols-1 gap-4 mb-6">
        <?php if (isset($component)) { $__componentOriginalee6679c1b2813bf3bde5ed618858313f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee6679c1b2813bf3bde5ed618858313f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cards.card1','data' => ['title' => $party->name . ' ' . ($party->party_type == 1 ? ' (Customer)' : ' (Supplier)'),'value' => $party->phone . ' ' . $party->adrs_1]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cards.card1'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($party->name . ' ' . ($party->party_type == 1 ? ' (Customer)' : ' (Supplier)')),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($party->phone . ' ' . $party->adrs_1)]); ?>

             <?php $__env->slot('icon', null, []); ?> 
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="icon icon-tabler icons-tabler-outline icon-tabler-home-link">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M20.085 11.085l-8.085 -8.085l-9 9h2v7a2 2 0 0 0 2 2h4.5"/>
                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 1.807 1.143"/>
                    <path d="M21 21m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                    <path d="M21 16m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                    <path d="M16 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                    <path d="M21 16l-5 3l5 2"/>
                </svg>
             <?php $__env->endSlot(); ?>

            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="icon icon-tabler icons-tabler-outline icon-tabler-credit-card-pay">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 19h-6a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v4.5"/>
                <path d="M3 10h18"/>
                <path d="M16 19h6"/>
                <path d="M19 16l3 3l-3 3"/>
                <path d="M7.005 15h.005"/>
                <path d="M11 15h2"/>
            </svg>

         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee6679c1b2813bf3bde5ed618858313f)): ?>
<?php $attributes = $__attributesOriginalee6679c1b2813bf3bde5ed618858313f; ?>
<?php unset($__attributesOriginalee6679c1b2813bf3bde5ed618858313f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee6679c1b2813bf3bde5ed618858313f)): ?>
<?php $component = $__componentOriginalee6679c1b2813bf3bde5ed618858313f; ?>
<?php unset($__componentOriginalee6679c1b2813bf3bde5ed618858313f); ?>
<?php endif; ?>

    </div>

    <?php if (isset($component)) { $__componentOriginalda074efadb5da906410cf6de45ef064e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalda074efadb5da906410cf6de45ef064e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.create','data' => ['id' => $vid,'maxWidth' => '2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.create'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($vid),'max-width' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('2xl')]); ?>
        <div class="w-full flex flex-col gap-4">
            <div class="flex gap-5">
                <div class="w-full flex-col flex gap-5">
                    <!-- Dropdown to select transaction type -->
                    <?php if (isset($component)) { $__componentOriginal1151e6540e916b067af441ea3ea74c0b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1151e6540e916b067af441ea3ea74c0b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.modal-select','data' => ['wire:model.live' => 'trans_type','label' => 'Transaction Type','class' => 'w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.modal-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.live' => 'trans_type','label' => 'Transaction Type','class' => 'w-full']); ?>
                        <option value="" disabled>Select Transaction Type</option>
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $transaction_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($type->name); ?>"><?php echo e($type->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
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
                    <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'Amount','wire:model' => 'amount']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Amount','wire:model' => 'amount']); ?>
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
                <div class="w-full flex-col flex gap-5">

                    <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['type' => 'date','label' => 'Transaction Date','wire:model' => 'date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'date','label' => 'Transaction Date','wire:model' => 'date']); ?>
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
                    <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'Transaction Image','wire:model' => 'image','type' => 'file']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Transaction Image','wire:model' => 'image','type' => 'file']); ?>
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
            </div>
            <!--[if BLOCK]><![endif]--><?php if($trans_type == 'Item Out'): ?>

                <div class="mt-5 text-xs space-y-3 h-72 overflow-y-auto pr-6">
                    <h3 class="text-lg font-semibold">Items</h3>
                    <table class="table-auto w-full">
                        <thead class="pb-12">
                        <tr class="border-b border-gray-400 bg-gray-100">
                            <th width="5%" class="py-4">No</th>
                            <th>Name</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th width="15%" class="text-center">Total</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="py-6"><?php echo e($index + 1); ?></td>
                                <td>
                                    <?php if (isset($component)) { $__componentOriginala9dbd72984247e9847178e8c6fe7c039 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9dbd72984247e9847178e8c6fe7c039 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.product-float','data' => ['label' => 'Item Name','wire:model' => 'items.'.e($index).'.item_name']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.product-float'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Item Name','wire:model' => 'items.'.e($index).'.item_name']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala9dbd72984247e9847178e8c6fe7c039)): ?>
<?php $attributes = $__attributesOriginala9dbd72984247e9847178e8c6fe7c039; ?>
<?php unset($__attributesOriginala9dbd72984247e9847178e8c6fe7c039); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala9dbd72984247e9847178e8c6fe7c039)): ?>
<?php $component = $__componentOriginala9dbd72984247e9847178e8c6fe7c039; ?>
<?php unset($__componentOriginala9dbd72984247e9847178e8c6fe7c039); ?>
<?php endif; ?>
                                </td>
                                <td>
                                    <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'Quantity','type' => 'number','wire:model.lazy' => 'items.'.e($index).'.item_quantity']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Quantity','type' => 'number','wire:model.lazy' => 'items.'.e($index).'.item_quantity']); ?>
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
                                </td>
                                <td>
                                    <?php if (isset($component)) { $__componentOriginal648a88f6fddf5b5eae5979d80e252dd3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal648a88f6fddf5b5eae5979d80e252dd3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.floating','data' => ['label' => 'Price','type' => 'number','wire:model.lazy' => 'items.'.e($index).'.item_price']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input.floating'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Price','type' => 'number','wire:model.lazy' => 'items.'.e($index).'.item_price']); ?>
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
                                </td>
                                <td class="text-end pr-3">
                                    <span>₹ <?php echo e(number_format($item['item_quantity'] * $item['item_price'], 2)); ?></span>
                                </td>
                                <td>
                                    <button class="text-xs text-white bg-red-600 rounded-full p-1"
                                            wire:click.prevent="removeItem(<?php echo e($index); ?>)">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                             stroke-width="1.5" stroke="currentColor" class="size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M6 18 18 6M6 6l12 12"/>
                                        </svg>

                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="4" class="text-right font-bold px-12">Grand Total:</td>
                            <td colspan="1" class="text-end font-bold pr-3">
                                ₹ <?php echo e(number_format(collect($items)->sum(function ($item) {
                            return ($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0);
                        }), 2)); ?>

                            </td>
                            <td>&nbsp;</td>
                        </tr>
                        </tfoot>
                    </table>
                    <button class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-md" wire:click.prevent="addItem">Add
                        Item
                    </button>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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

    <!-- Transactions Table -->
    <?php if (isset($component)) { $__componentOriginalb2d5ef2da6a10b4ca312969cae103678 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2d5ef2da6a10b4ca312969cae103678 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.temp','data' => ['title' => 'Transaction']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table.temp'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Transaction']); ?>
         <?php $__env->slot('head', null, []); ?> 
            
            
            <th class="p-2 text-left">#</th>
            <th class="p-2 text-left">Name</th>
            <th class="p-2 text-left">Qty</th>
            <th class="p-2 text-left">Debit</th>
            <th class="p-2 text-left">Credit</th>
            <th class="p-2 text-left">Balance</th>
            <th class="p-2 text-left">Actions</th>
         <?php $__env->endSlot(); ?>

        <?php
            $totalCredit = 0;
            $totalDebit = 0;
        ?>
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-t font-lex font-semibold tracking-wider">
                <td class="p-2"><?php echo e($index+1); ?></td>
                <td class="p-2">
                    <div class="flex justify-start">
                        <?php
                            $items = json_decode($row->items, true) ?? [];
                            $itemTotal = 0;
                            if (!empty($items)) {
                                foreach ($items as $item) {
                                    $itemTotal += ($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0);
                                }
                            }
                        ?>
                        <!--[if BLOCK]><![endif]--><?php if(!empty($items)): ?>
                            <div class="flex flex-col">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center gap-x-2 text-xs font-semibold">
                                        <div class="w-2 h-2 rounded-full bg-gray-400"></div>
                                        <div class="capitalize">&nbsp;<?php echo e($item['item_name'] ?? 'N/A'); ?>,</div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        <?php else: ?>
                            <span class="text-gray-500 text-xs">No Items</span>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        <span class="text-xs px-5"><?php echo e($row->date); ?></span>
                    </div>
                </td>
                <td class="p-2 text-green-500">
                    <div class="flex justify-start">
                        <!--[if BLOCK]><![endif]--><?php if(!empty($items)): ?>
                            <div class="text-start text-xs font-semibold">
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex flex-col">
                                        <div><?php echo e($item['item_quantity'] ?? 0); ?></div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        <?php else: ?>
                            <span class="text-gray-500">No Items</span>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </td>
                <td class="p-2 text-red-500">
                    <!--[if BLOCK]><![endif]--><?php if($row->trans_type == 'Item Out'): ?>
                        <?php
                            $totalDebit += $row->amount + $itemTotal;
                        ?>
                        ₹ <?php echo e(number_format($row->amount + $itemTotal, 2)); ?>

                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </td>
                <td class="p-2 text-green-500">
                    <!--[if BLOCK]><![endif]--><?php if($row->trans_type == 'Amount Received'): ?>
                        <?php
                            $totalCredit += $row->amount + $itemTotal;
                        ?>
                        ₹ <?php echo e(number_format($row->amount + $itemTotal, 2)); ?>

                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </td>
                <td class="p-2">
                    ₹ <?php echo e(number_format($totalCredit - $totalDebit, 2)); ?>

                </td>
                <td class="p-2">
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

        <tr class="border-t font-lex font-semibold tracking-wider">
            <td class="p-2" colspan="5">Total Balance</td>
            <td class="p-2 text-green-500">
                ₹ <?php echo e(number_format($totalCredit - $totalDebit, 2)); ?>

            </td>
            <td class="p-2">
                &nbsp;
            </td>
        </tr>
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



    <div class="fixed bottom-1 right-6 max-w-max py-4 ">
        <?php if (isset($component)) { $__componentOriginald6d5a129e1c5e711793b7844f5994f6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald6d5a129e1c5e711793b7844f5994f6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.add','data' => ['wire:click' => 'save']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button.add'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'save']); ?>Add Transaction <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald6d5a129e1c5e711793b7844f5994f6a)): ?>
<?php $attributes = $__attributesOriginald6d5a129e1c5e711793b7844f5994f6a; ?>
<?php unset($__attributesOriginald6d5a129e1c5e711793b7844f5994f6a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald6d5a129e1c5e711793b7844f5994f6a)): ?>
<?php $component = $__componentOriginald6d5a129e1c5e711793b7844f5994f6a; ?>
<?php unset($__componentOriginald6d5a129e1c5e711793b7844f5994f6a); ?>
<?php endif; ?>
    </div>
</div>
<?php /**PATH C:\jerry\projects\smartAcc-main\smartAcc-main\resources\views/livewire/pages/transac.blade.php ENDPATH**/ ?>