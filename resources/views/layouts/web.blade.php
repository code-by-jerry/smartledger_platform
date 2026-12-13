<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased text-sm text-gray-800 bg-zoho-surface"
          x-data="{ sidebarOpen: window.innerWidth >= 1024, mobileMenuOpen: false }"
          x-on:livewire:navigated.window="mobileMenuOpen = false">
        <div class="flex h-screen overflow-hidden">
            <x-menu.sidemenu />

            <div class="flex-1 min-w-0 h-screen overflow-y-auto overflow-x-hidden relative z-0 flex flex-col"
                 x-data="{ showFilter: false, startDate: '', endDate: '' }">
                <!-- Top Bar (Mobile menu + Global search) -->
                <header class="sticky top-0 z-30 bg-white border-b border-zoho-border px-3 py-2 flex items-center gap-3 justify-between">
                    <div class="flex items-center gap-2.5 lg:hidden shrink-0">
                        <button type="button" @click="mobileMenuOpen = true"
                                class="flex items-center justify-center w-8 h-8 rounded border border-zoho-border text-gray-600 hover:bg-gray-50"
                                aria-label="Open menu">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <span class="text-sm font-semibold text-gray-900 truncate hidden sm:inline">Tabbassam I Mart</span>
                    </div>

                    <div class="flex-1 flex justify-end lg:justify-start">
                        <livewire:global-search />
                    </div>
                </header>

                <main class="flex-1 p-3 sm:p-4 lg:p-5">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>
