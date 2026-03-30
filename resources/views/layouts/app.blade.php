<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @livewireStyles
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex"> 
        @include('layouts.navigation')

        <div class="flex-1 flex flex-col">
            @if (isset($header))
                <header class="bg-white shadow-sm h-16 flex items-center px-8 justify-between">
                    <div>
                        {{ $header }}
                    </div>
                    @auth
                        <div class="flex items-center gap-4">
                            <livewire:notificaciones-icono />

                            <div class="relative" x-data="{ open: false }">
                                <button type="button" @click="open = !open" class="flex items-center gap-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 rounded-full">
                                    <div class="rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold p-3 px-5">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-semibold text-gray-700">
                                        {{ explode(' ', trim(auth()->user()->name))[0] }}
                                    </span>
                                    <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                                </button>

                                <div x-show="open" @click.outside="open = false" x-transition
                                     class="absolute right-0 mt-3 w-56 bg-white border border-gray-100 rounded-xl shadow-lg overflow-hidden z-50">
                                    <div class="px-4 py-3 text-sm border-b border-gray-100">
                                        <div class="font-semibold text-gray-800">{{ auth()->user()->name }}</div>
                                        <div class="text-xs text-gray-500 truncate">{{ auth()->user()->email ?? '' }}</div>
                                    </div>
                                    <div class="px-4 py-2 text-xs text-gray-500 font-medium">
                                        {{ auth()->user()->role->nombre ?? 'Sin Rol' }}
                                    </div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition font-semibold">
                                            <i class="fas fa-sign-out-alt "></i> {{ __('Cerrar Sesion') }}
                                        </button>
                                    </form>
                        </div>
                    @endauth
                </header>
            @endif

            <main class="p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
            @livewireScripts
            <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
            <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales/es.global.min.js'></script>
</body>
</html>
