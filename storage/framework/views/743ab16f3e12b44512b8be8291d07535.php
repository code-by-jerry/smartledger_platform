


<div>
    <div class="bg-white p-4 shadow rounded-lg flex justify-between items-center mb-6">
        <?php if (isset($component)) { $__componentOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf3a70bb49f05e4b6ff19ebdd4d6a93d0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.head','data' => ['header' => 'Dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['header' => 'Dashboard']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter.search','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter.search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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
            
        </div>
    </div>

    <!-- Cards Section -->
    <div class="grid grid-cols-2 md-grid-cols-3 gap-4 mb-6">

        <?php if (isset($component)) { $__componentOriginalee6679c1b2813bf3bde5ed618858313f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee6679c1b2813bf3bde5ed618858313f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cards.card1','data' => ['title' => 'Total Customers','value' => ''.e($customers->count()).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cards.card1'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Total Customers','value' => ''.e($customers->count()).'']); ?>
             <?php $__env->slot('icon', null, []); ?> 
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="size-5 icon icon-tabler icons-tabler-outline icon-tabler-brand-days-counter">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M20.779 10.007a9 9 0 1 0 -10.77 10.772"/>
                    <path d="M13 21h8v-7"/>
                    <path d="M12 8v4l3 3"/>
                </svg>
             <?php $__env->endSlot(); ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="icon icon-tabler icons-tabler-outline icon-tabler-users-group">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10 13a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                <path d="M8 21v-1a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v1"/>
                <path d="M15 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                <path d="M17 10h2a2 2 0 0 1 2 2v1"/>
                <path d="M5 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                <path d="M3 13v-1a2 2 0 0 1 2 -2h2"/>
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

        <?php if (isset($component)) { $__componentOriginalee6679c1b2813bf3bde5ed618858313f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee6679c1b2813bf3bde5ed618858313f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cards.card1','data' => ['title' => 'Total Suppliers','value' => ''.e($suppliers->count()).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cards.card1'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Total Suppliers','value' => ''.e($suppliers->count()).'']); ?>
             <?php $__env->slot('icon', null, []); ?> 
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="size-5 icon icon-tabler icons-tabler-outline icon-tabler-brand-days-counter">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M20.779 10.007a9 9 0 1 0 -10.77 10.772"/>
                    <path d="M13 21h8v-7"/>
                    <path d="M12 8v4l3 3"/>
                </svg>
             <?php $__env->endSlot(); ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="icon icon-tabler icons-tabler-outline icon-tabler-moneybag">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path
                    d="M9.5 3h5a1.5 1.5 0 0 1 1.5 1.5a3.5 3.5 0 0 1 -3.5 3.5h-1a3.5 3.5 0 0 1 -3.5 -3.5a1.5 1.5 0 0 1 1.5 -1.5z"/>
                <path d="M4 17v-1a8 8 0 1 1 16 0v1a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z"/>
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

        <a href="<?php echo e(route('customer.page')); ?>">
            <?php if (isset($component)) { $__componentOriginalee6679c1b2813bf3bde5ed618858313f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee6679c1b2813bf3bde5ed618858313f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cards.card1','data' => ['title' => 'Customer Total']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cards.card1'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Customer Total']); ?>
                 <?php $__env->slot('icon', null, []); ?> 
                    <span class="<?php echo e($customerBalance >= 0 ? 'text-green-600' : 'text-red-600'); ?> flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         class="size-5 icon icon-tabler icons-tabler-outline icon-tabler-currency-rupee">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M18 5h-11h3a4 4 0 0 1 0 8h-3l6 6"/>
                        <path d="M7 9l11 0"/>
                    </svg>
                        <?php echo e(number_format($customerBalance, 2)); ?>

                    </span>
                 <?php $__env->endSlot(); ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="icon icon-tabler icons-tabler-outline icon-tabler-credit-card-refund">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 19h-6a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v4.5"/>
                    <path d="M3 10h18"/>
                    <path d="M7 15h.01"/>
                    <path d="M11 15h2"/>
                    <path d="M16 19h6"/>
                    <path d="M19 16l-3 3l3 3"/>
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
        </a>

        <a href="<?php echo e(route('supplier.page')); ?>">
            <?php if (isset($component)) { $__componentOriginalee6679c1b2813bf3bde5ed618858313f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee6679c1b2813bf3bde5ed618858313f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cards.card1','data' => ['title' => 'Supplier Total']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cards.card1'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Supplier Total']); ?>
                 <?php $__env->slot('icon', null, []); ?> 
                     <span class="<?php echo e($supplierBalance >= 0 ? 'text-green-600' : 'text-red-600'); ?> flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         class="size-5 icon icon-tabler icons-tabler-outline icon-tabler-currency-rupee">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M18 5h-11h3a4 4 0 0 1 0 8h-3l6 6"/>
                        <path d="M7 9l11 0"/>
                    </svg>
                         <?php echo e(number_format($supplierBalance, 2)); ?>

                     </span>
                 <?php $__env->endSlot(); ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="icon icon-tabler icons-tabler-outline icon-tabler-door-exit">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M13 12v.01"/>
                    <path d="M3 21h18"/>
                    <path d="M5 21v-16a2 2 0 0 1 2 -2h7.5m2.5 10.5v7.5"/>
                    <path d="M14 7h7m-3 -3l3 3l-3 3"/>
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
        </a>
    </div>

    <!-- Transactions Table -->
    <?php if (isset($component)) { $__componentOriginalb2d5ef2da6a10b4ca312969cae103678 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2d5ef2da6a10b4ca312969cae103678 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.temp','data' => ['title' => 'Recent Transactions']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table.temp'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Recent Transactions']); ?>
         <?php $__env->slot('head', null, []); ?> 
            
            
            <th class="p-2 text-left">Party Name</th>
            <th class="p-2 text-left">Party Type</th>
            <th class="p-2 text-left">Amount</th>
            <th class="p-2 text-left">Status</th>
            <th class="p-2 text-center ">Actions</th>
         <?php $__env->endSlot(); ?>

        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $customers->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index=>$row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <tr class="border-t font-lex font-semibold tracking-wider">
                
                <td class="p-2 inline-flex items-center">
                    <div class="flex items-center gap-x-3">
                        <div class="capitalize"><?php echo e($row->name); ?></div>
                        <div class="inline-flex items-center text-xs pt-1 gap-x-2">
                            <span class="text-gray-500 font-semibold">Cr:</span>
                            <span class="<?php echo e($row->totalCredit > 0 ? 'text-green-500' : 'text-gray-400'); ?> pl-2">
                              ₹ <?php echo e(number_format($row->totalCredit, 2)); ?>

                              </span>
                        </div>
                        <div class="inline-flex items-center text-xs pt-1 gap-x-2">
                            <span class="text-gray-500 font-semibold">Db:</span>
                            <span class="<?php echo e($row->totalDebit > 0 ? 'text-red-500' : 'text-gray-400'); ?> pl-2">
                             ₹ <?php echo e(number_format($row->totalDebit, 2)); ?>

                            </span>
                        </div>
                    </div>
                </td>
                <td class="p-2 text-left">
                    <div class="">
                        <!--[if BLOCK]><![endif]--><?php if($row->party_type == '1'): ?>
                            <div>Customer</div>
                        <?php elseif($row->party_type == '2'): ?>
                            <div>Supplier</div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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
                <span
                    class="bg-gradient-to-br from-indigo-500 to-fuchsia-500 text-white px-3 py-1 w-auto rounded-md inline-flex items-center">
                <a href="<?php echo e(route('customer.page')); ?>"
                   class="">
                    view
                </a>
                    </span>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $suppliers->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index=>$row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-t font-lex font-semibold tracking-wider">
                
                <td class="p-2 inline-flex items-center">
                    <div class="flex items-center gap-x-3">
                        <div class="capitalize"><?php echo e($row->name); ?></div>
                        <div class="inline-flex items-center text-xs pt-1 gap-x-2">
                            <span class="text-gray-500 font-semibold">Cr:</span>
                            <span class="<?php echo e($row->totalCredit > 0 ? 'text-green-500' : 'text-gray-400'); ?> pl-2">
                              ₹ <?php echo e(number_format($row->totalCredit, 2)); ?>

                              </span>
                        </div>
                        <div class="inline-flex items-center text-xs pt-1 gap-x-2">
                            <span class="text-gray-500 font-semibold">Db:</span>
                            <span class="<?php echo e($row->totalDebit > 0 ? 'text-red-500' : 'text-gray-400'); ?> pl-2">
                             ₹ <?php echo e(number_format($row->totalDebit, 2)); ?>

                            </span>
                        </div>
                    </div>
                </td>
                <td class="p-2 text-left">
                    <div class="">
                        <!--[if BLOCK]><![endif]--><?php if($row->party_type == '1'): ?>
                            <div>Customer</div>
                        <?php elseif($row->party_type == '2'): ?>
                            <div>Supplier</div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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
                <span
                    class="bg-gradient-to-br from-indigo-500 to-fuchsia-500 text-white px-3 py-1 w-auto rounded-md inline-flex items-center">
                <a href="<?php echo e(route('supplier.page')); ?>"
                   class="">
                    view
                </a>
                    </span>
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
    
</div>
<?php /**PATH C:\jerry\projects\smartAcc-main\smartAcc-main\resources\views/livewire/pages/dashboard.blade.php ENDPATH**/ ?>