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

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased text-sm text-gray-800 bg-zoho-surface" x-data="{ sidebarOpen: true }">
        <div class="flex h-screen overflow-hidden">
            <x-menu.sidemenu />

            <div class="flex-1 min-w-0 h-screen overflow-y-auto relative z-0"
                 x-data="{ showFilter: false, startDate: '', endDate: '' }">
                <main class="p-3 sm:p-4 lg:p-5">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>
