<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin - Barbería Tilli')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="mask-icon" href="{{ asset('safari-pinned-tab.svg') }}" color="#b78a04">
    <meta name="msapplication-TileColor" content="#111827">
    <meta name="theme-color" content="#111827">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Oswald:wght@400;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-barber-dark text-gray-100">
    
    <div class="min-h-screen flex flex-col">
        
        <nav x-data="{ open: false }" class="bg-barber-panel border-b border-barber-gold/20 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    
                    <div class="flex">
                        <div class="shrink-0 flex items-center gap-2">
                            <a href="{{ route('admin.index') }}" class="text-2xl text-barber-gold">
                                <i class="bi bi-scissors"></i>
                            </a>
                            <span class="hidden md:block font-display font-bold text-xl tracking-wide text-white">
                                BARBER ADMIN
                            </span>
                        </div>

                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <a href="{{ route('admin.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out {{ request()->routeIs('admin.index') ? 'border-barber-gold text-white' : 'border-transparent text-gray-400 hover:text-barber-gold hover:border-barber-gold/50' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('admin.appointments.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out {{ request()->routeIs('admin.appointments.*') ? 'border-barber-gold text-white' : 'border-transparent text-gray-400 hover:text-barber-gold hover:border-barber-gold/50' }}">
                                Citas
                            </a>
                            <a href="{{ route('admin.services.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out {{ request()->routeIs('admin.services.*') ? 'border-barber-gold text-white' : 'border-transparent text-gray-400 hover:text-barber-gold hover:border-barber-gold/50' }}">
                                Servicios
                            </a>
                            <a href="{{ route('admin.barbers.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out {{ request()->routeIs('admin.barbers.*') ? 'border-barber-gold text-white' : 'border-transparent text-gray-400 hover:text-barber-gold hover:border-barber-gold/50' }}">
                                Barberos
                            </a>
                            <a href="{{ route('admin.clients.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out {{ request()->routeIs('admin.clients.*') ? 'border-barber-gold text-white' : 'border-transparent text-gray-400 hover:text-barber-gold hover:border-barber-gold/50' }}">
                                Clientes
                            </a>
                            <a href="{{ route('admin.config.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out {{ request()->routeIs('admin.config.*') ? 'border-barber-gold text-white' : 'border-transparent text-gray-400 hover:text-barber-gold hover:border-barber-gold/50' }}">
                                Configuración
                            </a>
                            <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out {{ request()->routeIs('admin.messages.*') ? 'border-barber-gold text-white' : 'border-transparent text-gray-400 hover:text-barber-gold hover:border-barber-gold/50' }}">
                                Mensajes
                            </a>
                            <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out {{ request()->routeIs('admin.schedules.*') ? 'border-barber-gold text-white' : 'border-transparent text-gray-400 hover:text-barber-gold hover:border-barber-gold/50' }}">
                                Horarios
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center">
                        
                        <div class="hidden sm:flex sm:items-center sm:ml-6">
                            <div class="relative" x-data="{ dropdownOpen: false }">
                                <button @click="dropdownOpen = ! dropdownOpen" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-barber-gold bg-black/20 hover:text-white focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="ml-1">
                                        <i class="bi bi-chevron-down"></i>
                                    </div>
                                </button>
                                <div x-show="dropdownOpen" @click.away="dropdownOpen = false" class="absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 z-50" style="display: none;">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Mi Perfil</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Cerrar Sesión</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="-mr-2 flex items-center sm:hidden">
                            <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-barber-gold hover:text-white hover:bg-gray-700 focus:outline-none transition duration-150 ease-in-out">
                                <svg class="h-8 w-8" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-barber-panel border-t border-gray-700">
                <div class="pt-2 pb-3 space-y-1">
                    <a href="{{ route('admin.index') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.index') ? 'border-barber-gold text-barber-gold bg-white/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-gray-700' }}">Dashboard</a>
                    <a href="{{ route('admin.appointments.index') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.appointments.*') ? 'border-barber-gold text-barber-gold bg-white/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-gray-700' }}">Citas</a>
                    <a href="{{ route('admin.services.index') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.services.*') ? 'border-barber-gold text-barber-gold bg-white/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-gray-700' }}">Servicios</a>
                    <a href="{{ route('admin.barbers.index') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.barbers.*') ? 'border-barber-gold text-barber-gold bg-white/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-gray-700' }}">Barberos</a>
                    <a href="{{ route('admin.clients.index') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.clients.*') ? 'border-barber-gold text-barber-gold bg-white/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-gray-700' }}">Clientes</a>
                    <a href="{{ route('admin.config.index') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.config.*') ? 'border-barber-gold text-barber-gold bg-white/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-gray-700' }}">Configuración</a>
                    <a href="{{ route('admin.messages.index') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.messages.*') ? 'border-barber-gold text-barber-gold bg-white/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-gray-700' }}">Mensajes</a>
                    <a href="{{ route('admin.schedules.index') }}" class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.schedules.*') ? 'border-barber-gold text-barber-gold bg-white/5' : 'border-transparent text-gray-400 hover:text-white hover:bg-gray-700' }}">Horarios</a>
                </div>
                <div class="pt-4 pb-4 border-t border-gray-700">
                    <div class="flex items-center px-4">
                        <div class="ml-3">
                            <div class="text-base font-medium text-white">{{ Auth::user()->name }}</div>
                            <div class="text-sm font-medium text-gray-400">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <div class="mt-3 space-y-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-400 hover:text-white hover:bg-gray-700">Cerrar Sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1 py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">
                @if(session('success'))
                    <div class="mb-4 bg-green-900/50 border border-green-500 text-green-200 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </main>

        <footer class="bg-barber-panel border-t border-barber-gold/10 py-4 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} Barbería Tilli - Panel Administrativo
        </footer>
    </div>
    
    @stack('scripts')
</body>
</html>
