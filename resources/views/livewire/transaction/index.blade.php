<div class="space-y-4 md:space-y-6">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Transactions</h1>
            <div class="text-sm text-gray-500">
                <span class="font-medium">{{ $party->name ?? 'Party' }}</span>
            </div>
        </div>
    </x-slot>
    
    <!-- Search and Filter Section -->
    <div class="bg-white border border-gray-200 p-4 md:p-6 rounded-lg shadow-sm transition-all duration-300 hover:shadow-md">
        <div class="space-y-4">
            <!-- Search Bar -->
            <div class="w-full">
                <x-input.floating
                    type="search"
                    wire:model.live="searchTerm"
                    label="Search Transactions"
                    placeholder="Search by type, description, amount..."
                    class="w-full"
                />
            </div>
            
            <!-- Filter Controls -->
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1 sm:max-w-xs">
                    <x-input.select
                        wire:model.live="dateFilter"
                        label="Filter by Date"
                        class="w-full">
                        <option value="all">All Dates</option>
                        <option value="today">Today</option>
                        <option value="yesterday">Yesterday</option>
                        <option value="last_15_days">Last 15 Days</option>
                        <option value="last_30_days">Last 30 Days</option>
                        <option value="last_90_days">Last 90 Days</option>
                        <option value="last_180_days">Last 180 Days</option>
                        <option value="custom_range">Custom Range</option>
                    </x-input.select>
                </div>
                @if ($dateFilter == 'custom_range')
                    <div class="flex flex-col sm:flex-row gap-4 flex-1">
                        <div class="flex-1">
                            <x-input.floating
                                label="Start Date"
                                type="date"
                                wire:model.live="start_date"
                                class="w-full"
                            />
                        </div>
                        <div class="flex-1">
                            <x-input.floating
                                label="End Date"
                                type="date"
                                wire:model.live="end_date"
                                class="w-full"
                            />
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 justify-end">
                <button wire:click="export" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export Excel
                </button>

                @if($party_id && $this->getPdfUrl() !== '#')
                    <a href="{{ $this->getPdfUrl() }}"
                       target="_blank"
                       class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        Export PDF
                    </a>
                @else
                    <button disabled
                            class="inline-flex items-center px-4 py-2 bg-gray-400 text-white rounded-md cursor-not-allowed text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        Export PDF
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Brand New Modern Transaction Modal -->
    <div x-data="{ 
        showModal: @entangle('showEditModal'),
        currentStep: 1,
        totalSteps: 2,
        nextStep() { if (this.currentStep < this.totalSteps) this.currentStep++ },
        prevStep() { if (this.currentStep > 1) this.currentStep-- },
        isStepValid(step) {
            if (step === 1) {
                return $wire.trans_type && $wire.date && $wire.amount > 0;
            }
            return true;
        }
    }" x-show="showModal" x-cloak>
        <!-- Backdrop -->
        <div class="fixed inset-0 z-50 overflow-y-auto" x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" @click="showModal = false"></div>
                
                <!-- Modal container -->
                <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-5xl sm:w-full" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                    
                    <!-- Header with Progress -->
                    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-8 py-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-white">
                                        {{ empty($vid) ? 'Create New Transaction' : 'Edit Transaction' }}
                                    </h3>
                                    <p class="text-indigo-100 text-sm">Step <span x-text="currentStep"></span> of <span x-text="totalSteps"></span></p>
                                </div>
                            </div>
                            <button @click="showModal = false" class="text-white hover:text-gray-200 transition-colors p-2 rounded-xl hover:bg-white hover:bg-opacity-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="w-full bg-white bg-opacity-20 rounded-full h-2">
                            <div class="bg-white h-2 rounded-full transition-all duration-300" :style="`width: ${(currentStep / totalSteps) * 100}%`"></div>
                        </div>
                    </div>
                    
                    <!-- Form Content -->
                    <div class="bg-white px-8 py-8">
                        @if ($errors->any())
                            <div class="mb-8 bg-red-50 border-l-4 border-red-400 p-6 rounded-r-2xl">
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-red-400 mr-4 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div>
                                        <h4 class="text-lg font-semibold text-red-800 mb-2">Please fix the following errors:</h4>
                                        <ul class="text-red-700 space-y-1">
                                            @foreach ($errors->all() as $error)
                                                <li class="flex items-center">
                                                    <span class="w-2 h-2 bg-red-400 rounded-full mr-2"></span>
                                                    {{ $error }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Step 1: Basic Information -->
                        <div x-show="currentStep === 1" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- Left Column -->
                                <div class="space-y-8">
                                    <!-- Transaction Type -->
                                    <div class="space-y-3">
                                        <label class="block text-lg font-semibold text-gray-800">Transaction Type</label>
                                        <div class="relative">
                                            <select wire:model.live="trans_type" 
                                                    class="w-full px-6 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-200 bg-white text-lg appearance-none">
                                                <option value="" disabled>Choose transaction type</option>
                                                @foreach($transaction_type as $type)
                                                    <option value="{{ $type->name }}">{{ $type->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-6 pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Amount -->
                                    <div class="space-y-3">
                                        <label class="block text-lg font-semibold text-gray-800">
                                            @if($trans_type == 'Item Out')
                                                Amount (Auto-calculated)
                                            @else
                                                Amount
                                            @endif
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                                                <span class="text-gray-500 text-2xl font-bold">₹</span>
                                            </div>
                                            <input type="number" 
                                                   wire:model="amount" 
                                                   step="0.01" 
                                                   min="0"
                                                   @if($trans_type == 'Item Out') readonly @endif
                                                   class="w-full pl-16 pr-6 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-200 text-xl font-semibold @if($trans_type == 'Item Out') bg-gray-50 @endif">
                                        </div>
                                    </div>
                                    
                                    <!-- Date -->
                                    <div class="space-y-3">
                                        <label class="block text-lg font-semibold text-gray-800">Transaction Date</label>
                                        <input type="date" 
                                               wire:model="date"
                                               class="w-full px-6 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-200 text-lg">
                                    </div>
                                </div>
                                
                                <!-- Right Column -->
                                <div class="space-y-8">
                                    <!-- Description -->
                                    <div class="space-y-3">
                                        <label class="block text-lg font-semibold text-gray-800">Description</label>
                                        <textarea wire:model="desc" 
                                                  rows="4"
                                                  placeholder="Add a description for this transaction..."
                                                  class="w-full px-6 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all duration-200 resize-none text-lg"></textarea>
                                    </div>
                                    
                                    <!-- Image Upload -->
                                    <div class="space-y-3">
                                        <label class="block text-lg font-semibold text-gray-800">Transaction Image</label>
                                        <div class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center hover:border-indigo-400 hover:bg-indigo-50 transition-all duration-200">
                                            <input type="file" 
                                                   wire:model="image" 
                                                   accept="image/*"
                                                   class="hidden" 
                                                   id="image-upload">
                                            <label for="image-upload" class="cursor-pointer">
                                                @if($image)
                                                    <div class="space-y-4">
                                                        <div class="relative inline-block">
                                                            <img src="{{ $image->temporaryUrl() }}" 
                                                                 alt="Preview" 
                                                                 class="w-32 h-32 object-cover rounded-2xl border-4 border-white shadow-lg mx-auto">
                                                            <button type="button" 
                                                                    wire:click="$set('image', null)"
                                                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm hover:bg-red-600 transition-colors shadow-lg">
                                                                ×
                                                            </button>
                                                        </div>
                                                        <p class="text-sm text-green-600 font-semibold">✓ Image uploaded successfully</p>
                                                    </div>
                                                @else
                                                    <div class="space-y-4">
                                                        <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto">
                                                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                            </svg>
                                                        </div>
                                                        <div>
                                                            <p class="text-lg text-gray-700 font-medium">Click to upload image</p>
                                                            <p class="text-sm text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                                        </div>
                                                    </div>
                                                @endif
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Step 2: Items (Only for Item Out) -->
                        <div x-show="currentStep === 2 && $wire.trans_type === 'Item Out'" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
                            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-3xl p-8 border border-indigo-200">
                                <div class="flex items-center justify-between mb-8">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center">
                                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-2xl font-bold text-gray-900">Transaction Items</h3>
                                            <p class="text-gray-600">Add items for this transaction</p>
                                        </div>
                                    </div>
                                    <button class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition-all duration-200 text-lg font-semibold shadow-lg hover:shadow-xl" 
                                            wire:click.prevent="addItem">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Add Item
                                    </button>
                                </div>
                                
                                <!-- Items Table -->
                                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                                    <table class="w-full">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">#</th>
                                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Item Name</th>
                                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Quantity</th>
                                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">Price</th>
                                                <th class="px-6 py-4 text-right text-sm font-bold text-gray-700 uppercase tracking-wider">Total</th>
                                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-700 uppercase tracking-wider">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            @foreach($items as $index => $item)
                                                <tr class="hover:bg-gray-50 transition-colors">
                                                    <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ $index + 1 }}</td>
                                                    <td class="px-6 py-4">
                                                        <input type="text" 
                                                               wire:model="items.{{ $index }}.item_name"
                                                               placeholder="Enter item name"
                                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-lg">
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <input type="number" 
                                                               wire:model.lazy="items.{{ $index }}.item_quantity"
                                                               step="0.01" 
                                                               min="0.01"
                                                               placeholder="0"
                                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-lg">
                                                    </td>
                                                    <td class="px-6 py-4">
                                                        <input type="number" 
                                                               wire:model.lazy="items.{{ $index }}.item_price"
                                                               step="0.01" 
                                                               min="0"
                                                               placeholder="0.00"
                                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-lg">
                                                    </td>
                                                    <td class="px-6 py-4 text-right text-lg font-bold text-gray-900">
                                                        ₹ {{ number_format(($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0), 2) }}
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <button class="text-red-500 hover:text-red-700 transition-colors p-2 rounded-xl hover:bg-red-50"
                                                                wire:click.prevent="removeItem({{ $index }})"
                                                                title="Remove item">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="bg-gradient-to-r from-indigo-50 to-purple-50">
                                            <tr>
                                                <td colspan="4" class="px-6 py-6 text-right text-xl font-bold text-gray-900">Grand Total:</td>
                                                <td class="px-6 py-6 text-right text-2xl font-bold text-indigo-600">
                                                    ₹ {{ number_format($grandTotal, 2) }}
                                                </td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="bg-gray-50 px-8 py-6 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" 
                                       wire:model="active_id"
                                       class="form-checkbox h-5 w-5 text-indigo-600 transition duration-150 ease-in-out rounded">
                                <span class="ml-3 text-lg text-gray-700 font-medium">Active</span>
                            </label>
                        </div>
                        <div class="flex space-x-4">
                            <button @click="showModal = false" 
                                    class="px-8 py-3 border-2 border-gray-300 rounded-2xl text-gray-700 hover:bg-gray-50 transition-all duration-200 font-semibold text-lg">
                                Cancel
                            </button>
                            
                            <!-- Step Navigation -->
                            <template x-if="currentStep > 1">
                                <button @click="prevStep()" 
                                        class="px-8 py-3 bg-gray-600 text-white rounded-2xl hover:bg-gray-700 transition-all duration-200 font-semibold text-lg">
                                    Previous
                                </button>
                            </template>
                            
                            <template x-if="currentStep < totalSteps && $wire.trans_type === 'Item Out'">
                                <button @click="nextStep()" 
                                        :disabled="!isStepValid(currentStep)"
                                        class="px-8 py-3 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition-all duration-200 font-semibold text-lg disabled:opacity-50 disabled:cursor-not-allowed">
                                    Next
                                </button>
                            </template>
                            
                            <button wire:click.prevent="getSave" 
                                    class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 font-semibold text-lg shadow-lg hover:shadow-xl">
                                <span class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    {{ empty($vid) ? 'Create Transaction' : 'Update Transaction' }}
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Party Information -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-4 md:p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">{{ $party->name ?? 'Party Information' }}</h2>
                <div class="flex flex-col sm:flex-row gap-4 text-sm text-gray-600">
                    @if($party->adrs_1)
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $party->adrs_1 }}
                        </div>
                    @endif
                    @if($party->phone)
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            {{ $party->phone }}
                        </div>
                    @endif
                </div>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-500">Total Transactions</div>
                <div class="text-2xl font-bold text-blue-600">{{ $list->count() }}</div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-4 md:px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Transaction History</h3>
        </div>
        
        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items & Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Debit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Credit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $totalCredit = 0;
                        $totalDebit = 0;
                    @endphp
                    @foreach($list as $index => $row)
                        @php
                            $items = json_decode($row->items, true) ?? [];
                            $itemTotal = 0;
                            if (!empty($items)) {
                                foreach ($items as $item) {
                                    $itemTotal += ($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0);
                                }
                            }
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    @if(!empty($items))
                                        <div class="space-y-1">
                                            @foreach($items as $item)
                                                <div class="flex items-center text-sm">
                                                    <div class="w-2 h-2 rounded-full bg-blue-400 mr-2"></div>
                                                    <span class="text-gray-900">{{ $item['item_name'] ?? 'N/A' }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-500 text-sm">No Items</span>
                                    @endif
                                    <div class="text-xs text-gray-500 mt-1">{{ $row->date ? \Carbon\Carbon::parse($row->date)->format('M d, Y') : 'N/A' }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if(!empty($items))
                                    <div class="space-y-1">
                                        @foreach($items as $item)
                                            <div class="text-sm text-gray-900">{{ $item['item_quantity'] ?? 0 }}</div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-gray-500 text-sm">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                @if($row->trans_type == 'Item Out')
                                    @php
                                        $totalDebit += $row->amount + $itemTotal;
                                    @endphp
                                    <span class="text-red-600 font-semibold">₹ {{ number_format($row->amount + $itemTotal, 2) }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                @if($row->trans_type == 'Amount Received')
                                    @php
                                        $totalCredit += $row->amount + $itemTotal;
                                    @endphp
                                    <span class="text-green-600 font-semibold">₹ {{ number_format($row->amount + $itemTotal, 2) }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                @php
                                    $runningBalance = $totalCredit - $totalDebit;
                                @endphp
                                <span class="font-medium {{ $runningBalance > 0 ? 'text-green-600' : ($runningBalance < 0 ? 'text-red-600' : 'text-gray-600') }}">
                                    ₹ {{ number_format($runningBalance, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <div class="flex items-center justify-center space-x-2">
                                    @if($row->image)
                                        <button wire:click="viewImage('{{ $row->image }}')" 
                                                class="text-purple-600 hover:text-purple-800 transition-colors"
                                                title="View Image">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                    @endif
                                    <button wire:click="edit({{ $row->id }})" 
                                            class="text-blue-600 hover:text-blue-800 transition-colors"
                                            title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <button wire:click="getDelete({{ $row->id }})" 
                                            class="text-red-600 hover:text-red-800 transition-colors"
                                            title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-right text-sm font-bold text-gray-900">Total Balance</td>
                        <td class="px-6 py-4 text-right text-sm font-bold {{ ($totalCredit - $totalDebit) > 0 ? 'text-green-600' : (($totalCredit - $totalDebit) < 0 ? 'text-red-600' : 'text-gray-600') }}">
                            ₹ {{ number_format($totalCredit - $totalDebit, 2) }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Mobile Card View -->
        <div class="md:hidden divide-y divide-gray-200">
            @php
                $totalCredit = 0;
                $totalDebit = 0;
            @endphp
            @foreach($list as $index => $row)
                @php
                    $items = json_decode($row->items, true) ?? [];
                    $itemTotal = 0;
                    if (!empty($items)) {
                        foreach ($items as $item) {
                            $itemTotal += ($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0);
                        }
                    }
                @endphp
                <div class="p-4">
                    <div class="flex items-center justify-between mb-3">
                        <div class="text-sm font-medium text-gray-900">Transaction #{{ $index + 1 }}</div>
                        <div class="text-xs text-gray-500">{{ $row->date ? \Carbon\Carbon::parse($row->date)->format('M d, Y') : 'N/A' }}</div>
                    </div>
                    
                    @if(!empty($items))
                        <div class="mb-3">
                            <div class="text-sm font-medium text-gray-700 mb-2">Items:</div>
                            <div class="space-y-1">
                                @foreach($items as $item)
                                    <div class="flex justify-between items-center text-sm">
                                        <div class="flex items-center">
                                            <div class="w-2 h-2 rounded-full bg-blue-400 mr-2"></div>
                                            <span class="text-gray-900">{{ $item['item_name'] ?? 'N/A' }}</span>
                                        </div>
                                        <span class="text-gray-600">Qty: {{ $item['item_quantity'] ?? 0 }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <div class="flex justify-between items-center mb-3">
                        <div class="text-sm text-gray-600">Type:</div>
                        <div class="text-sm font-medium {{ $row->trans_type == 'Item Out' ? 'text-red-600' : 'text-green-600' }}">
                            {{ $row->trans_type }}
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center mb-3">
                        <div class="text-sm text-gray-600">Amount:</div>
                        <div class="text-sm font-bold {{ $row->trans_type == 'Item Out' ? 'text-red-600' : 'text-green-600' }}">
                            ₹ {{ number_format($row->amount + $itemTotal, 2) }}
                        </div>
                    </div>
                    
                    @php
                        if ($row->trans_type == 'Item Out') {
                            $totalDebit += $row->amount + $itemTotal;
                        } else {
                            $totalCredit += $row->amount + $itemTotal;
                        }
                        $runningBalance = $totalCredit - $totalDebit;
                    @endphp
                    
                    <div class="flex justify-between items-center mb-3">
                        <div class="text-sm text-gray-600">Balance:</div>
                        <div class="text-sm font-bold {{ $runningBalance > 0 ? 'text-green-600' : ($runningBalance < 0 ? 'text-red-600' : 'text-gray-600') }}">
                            ₹ {{ number_format($runningBalance, 2) }}
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-2">
                        @if($row->image)
                            <button wire:click="viewImage('{{ $row->image }}')" 
                                    class="inline-flex items-center px-3 py-1 bg-purple-100 text-purple-700 rounded-md hover:bg-purple-200 transition-colors text-sm">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                View
                            </button>
                        @endif
                        <button wire:click="edit({{ $row->id }})" 
                                class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition-colors text-sm">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </button>
                        <button wire:click="getDelete({{ $row->id }})" 
                                class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded-md hover:bg-red-200 transition-colors text-sm">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>
            @endforeach
            
            <!-- Mobile Total Balance -->
            <div class="p-4 bg-gray-50">
                <div class="flex justify-between items-center">
                    <div class="text-lg font-bold text-gray-900">Total Balance</div>
                    <div class="text-lg font-bold {{ ($totalCredit - $totalDebit) > 0 ? 'text-green-600' : (($totalCredit - $totalDebit) < 0 ? 'text-red-600' : 'text-gray-600') }}">
                        ₹ {{ number_format($totalCredit - $totalDebit, 2) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <x-modal.delete/>
    
    <!-- Image View Modal -->
    <div x-data="{ showImageModal: @entangle('showImageModal') }" x-show="showImageModal" x-cloak>
        <div class="fixed inset-0 z-50 overflow-y-auto" x-show="showImageModal">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>
                
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                                    Transaction Image
                                </h3>
                                <div class="text-center">
                                    @if($selectedImage)
                                        <img src="{{ Storage::url($selectedImage) }}" 
                                             alt="Transaction Image" 
                                             class="max-w-full max-h-96 mx-auto rounded-lg shadow-lg">
                                    @else
                                        <div class="text-gray-500 py-8">No image available</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" 
                                @click="showImageModal = false"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-gray-600 text-base font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="fixed bottom-6 right-6 z-50">
        <button
            class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-full shadow-lg hover:bg-green-700 transition-all duration-200 transform hover:scale-105"
            wire:click="save"
            title="Add New Transaction">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span class="font-medium">New Transaction</span>
        </button>
    </div>
    
    <!-- Spacer for fixed button -->
    <div class="h-20"></div>

</div>
