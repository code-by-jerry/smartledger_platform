<div>
    <!-- Mobile Backdrop -->
    <div x-show="mobileMenuOpen" x-cloak
         x-transition.opacity
         @click="mobileMenuOpen = false"
         class="fixed inset-0 z-40 bg-black/40 lg:hidden"></div>

    <aside :class="[
               mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
               sidebarOpen ? 'lg:w-56' : 'lg:w-14'
           ]"
         class="fixed inset-y-0 left-0 z-50 w-64 shrink-0 bg-white text-gray-700 border-r border-zoho-border transition-all duration-200 flex flex-col h-screen overflow-y-auto lg:static">
        <div class="flex items-center justify-between gap-2 px-3 py-3 border-b border-zoho-border min-h-[52px]">
            <div class="flex items-center gap-2 min-w-0">
                <button type="button" @click="sidebarOpen = !sidebarOpen"
                        class="hidden lg:flex items-center justify-center w-8 h-8 rounded border border-zoho-border text-gray-600 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-zoho-blue/30 shrink-0"
                        aria-label="Toggle sidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="text-sm font-semibold text-gray-900 truncate" x-show="sidebarOpen || mobileMenuOpen" x-cloak>Tabbassam I Mart</span>
            </div>
            <button type="button" @click="mobileMenuOpen = false"
                    class="lg:hidden flex items-center justify-center w-8 h-8 rounded border border-zoho-border text-gray-600 hover:bg-gray-50"
                    aria-label="Close menu">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-2 py-3 space-y-0.5 text-[13px]">
            <a href="{{ route('dashboard') }}" wire:navigate
               class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-zoho-blue font-medium' : 'text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3m10-11v10a1 1 0 01-1 1h-3m-4 0h4"/>
                </svg>
                <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>Dashboard</span>
            </a>

            <a href="{{ route('customer.page') }}" wire:navigate
               class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('customer.page') ? 'bg-blue-50 text-zoho-blue font-medium' : 'text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>Customers</span>
            </a>

            <a href="{{ route('supplier.page') }}" wire:navigate
               class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('supplier.page') ? 'bg-blue-50 text-zoho-blue font-medium' : 'text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-9a4 4 0 11-8 0 4 4 0 018 0zm6 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>Suppliers</span>
            </a>

            <a href="{{ route('products.page') }}" wire:navigate
               class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('products.page') ? 'bg-blue-50 text-zoho-blue font-medium' : 'text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
                <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>Products</span>
            </a>

            <a href="{{ route('aging.page') }}" wire:navigate
               class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('aging.page') ? 'bg-blue-50 text-zoho-blue font-medium' : 'text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>Aging</span>
            </a>

            <a href="{{ route('cash-book.page') }}" wire:navigate
               class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('cash-book.page') ? 'bg-blue-50 text-zoho-blue font-medium' : 'text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>Cash Book</span>
            </a>

            <a href="{{ route('expenses.page') }}" wire:navigate
               class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 {{ request()->routeIs('expenses.page') ? 'bg-blue-50 text-zoho-blue font-medium' : 'text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                </svg>
                <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>Expenses</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="block">
                @csrf
                <a href="{{ route('logout') }}"
                   class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 text-gray-700"
                   onclick="event.preventDefault(); this.closest('form').submit();">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                    </svg>
                    <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>Logout</span>
                </a>
            </form>
        </nav>

        <div class="mt-auto border-t border-zoho-border px-2 py-3 space-y-0.5 text-[13px]">
            <a href="{{ route('profile.show') }}" wire:navigate
               class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>Profile</span>
            </a>

            <a href="{{ route('profile.show') }}" wire:navigate
               class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 text-gray-700">
                <span class="flex items-center justify-center w-4 h-4 rounded-full bg-gray-100 text-[10px] font-semibold text-gray-600 shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </span>
                <span class="truncate" x-show="sidebarOpen || mobileMenuOpen" x-cloak>{{ auth()->user()->name }}</span>
            </a>

            @if(Auth::user()?->isAdmin())
                @if (Route::has('register'))
                    <a href="{{ route('register-users') }}" wire:navigate
                       class="flex items-center gap-2.5 px-2.5 py-2 rounded hover:bg-gray-50 text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        <span x-show="sidebarOpen || mobileMenuOpen" x-cloak>{{ __('Register User') }}</span>
                    </a>
                @endif
            @endif
        </div>
    </aside>
</div>
