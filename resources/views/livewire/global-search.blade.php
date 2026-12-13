<div class="relative w-full max-w-md" x-data="{ open: false }" @click.outside="open = false">
    <div class="relative">
        <input type="text"
               wire:model.live.debounce.250ms="query"
               @focus="open = true"
               @input="open = true"
               placeholder="Search customer or supplier by name or phone..."
               class="w-full pl-9 pr-8 py-1.5 text-sm bg-gray-50 border border-zoho-border rounded-md focus:bg-white focus:border-zoho-blue focus:ring-1 focus:ring-zoho-blue" />
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-2.5 top-2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
        </svg>
        @if($query !== '')
            <button type="button" wire:click="$set('query', '')"
                    class="absolute right-2 top-1.5 text-xs text-gray-400 hover:text-gray-600 px-1">✕</button>
        @endif
    </div>

    @if(mb_strlen($term) >= 2)
        <div x-show="open" x-cloak
             class="absolute left-0 right-0 mt-1 bg-white border border-zoho-border rounded-md shadow-lg z-50 max-h-72 overflow-y-auto divide-y divide-gray-100">
            @forelse($results as $party)
                <a href="{{ route('transaction.page', $party->id) }}" wire:navigate
                   @click="open = false"
                   class="flex items-center justify-between px-3 py-2 hover:bg-gray-50 text-sm">
                    <div class="min-w-0">
                        <p class="font-medium text-gray-900 truncate">{{ $party->name }}</p>
                        @if($party->phone)
                            <p class="text-xs text-zoho-muted">{{ $party->phone }}</p>
                        @endif
                    </div>
                    <span class="ml-2 shrink-0 text-[11px] font-medium px-2 py-0.5 rounded {{ (int) $party->party_type === 1 ? 'bg-blue-50 text-blue-700' : 'bg-violet-50 text-violet-700' }}">
                        {{ (int) $party->party_type === 1 ? 'Customer' : 'Supplier' }}
                    </span>
                </a>
            @empty
                <div class="px-3 py-3 text-xs text-zoho-muted text-center">
                    No customer or supplier found for "{{ $term }}".
                </div>
            @endforelse
        </div>
    @endif
</div>
