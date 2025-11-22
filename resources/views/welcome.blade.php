<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $settings['nombre_negocio'] ?? 'Barbería Tilli' }} - Tu Estilo, Nuestra Pasión</title>

        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">
        <link rel="mask-icon" href="{{ asset('safari-pinned-tab.svg') }}" color="#111827">
        <meta name="msapplication-TileColor" content="#111827">
        <meta name="theme-color" content="#111827">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Oswald:wght@400;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-barber-dark text-gray-300 font-sans">
        
        <header class="fixed w-full top-0 z-50 transition-all duration-300 bg-barber-dark/95 backdrop-blur-md border-b border-barber-gold/20 shadow-lg shadow-black/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-2 text-2xl font-bold tracking-wider text-white font-display">
                        <i class="bi bi-scissors text-barber-gold"></i>
                        <span>{{ $settings['nombre_negocio'] ?? 'BARBERÍA TILLI' }}</span>
                    </div>

                    <nav class="hidden md:flex items-center gap-1">
                        <a href="#inicio" class="px-4 py-2 text-white hover:text-barber-gold transition-colors font-medium">Inicio</a>
                        <a href="#servicios" class="px-4 py-2 text-white hover:text-barber-gold transition-colors font-medium">Servicios</a>
                        <a href="#barberos" class="px-4 py-2 text-white hover:text-barber-gold transition-colors font-medium">Barberos</a>
                        <a href="#contacto" class="px-4 py-2 text-white hover:text-barber-gold transition-colors font-medium">Contacto</a>
                        
                        @if (Route::has('login'))
                            <div class="ml-4 flex items-center gap-2">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="px-6 py-2 bg-barber-gold hover:bg-barber-hover text-white font-bold rounded-full transition-all shadow-lg shadow-barber-gold/20">
                                        Mi Cuenta
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="px-4 py-2 text-gray-300 hover:text-white transition-colors">Login</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="px-6 py-2 bg-barber-gold hover:bg-barber-hover text-white font-bold rounded-full transition-all shadow-lg shadow-barber-gold/20 flex items-center gap-2">
                                            <i class="bi bi-calendar-check"></i> Reservar
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </nav>
                </div>
            </div>
        </header>

        <div id="inicio" class="relative h-screen min-h-[600px] flex items-center justify-center text-center px-4">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-1.2.1&auto=format&fit=crop&w=1953&q=80" 
                     alt="Interior Barbería" 
                     class="w-full h-full object-cover opacity-60"> <div class="absolute inset-0 bg-gradient-to-b from-barber-dark/80 via-barber-dark/70 to-barber-dark"></div>
            </div>

            <div class="relative z-10 max-w-4xl mx-auto mt-16">
                <h1 class="text-5xl md:text-7xl font-bold text-white font-display mb-6 leading-tight">
                    {{ $settings['headline'] ?? 'Estilo y Precisión' }} <br>
                    <span class="text-barber-gold">{{ $settings['subheadline'] ?? 'en Cada Corte' }}</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 mb-10 font-light max-w-2xl mx-auto">
                    Experimenta el arte de la barbería tradicional con un toque moderno. Reserva tu cita hoy mismo.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-barber-gold hover:bg-barber-hover text-white font-bold rounded-full text-lg transition-all shadow-lg shadow-barber-gold/30 transform hover:-translate-y-1">
                        Reservar Ahora
                    </a>
                    <a href="#servicios" class="px-8 py-4 bg-transparent border-2 border-gray-500 text-white hover:border-white hover:text-white font-bold rounded-full text-lg transition-all">
                        Ver Servicios
                    </a>
                </div>
            </div>
        </div>

        <div class="relative z-20 -mt-24 mx-4 md:mx-12">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-barber-panel p-8 rounded-xl border border-white/5 shadow-2xl hover:-translate-y-2 transition-transform duration-300 text-center group">
                        <i class="bi bi-award text-4xl text-barber-gold mb-4 block group-hover:scale-110 transition-transform"></i>
                        <h3 class="text-xl font-bold text-white mb-2 font-display">Profesionalismo</h3>
                        <p class="text-gray-400 text-sm">Barberos certificados dedicados a perfeccionar tu imagen con las últimas técnicas.</p>
                    </div>
                    <div class="bg-barber-panel p-8 rounded-xl border border-white/5 shadow-2xl hover:-translate-y-2 transition-transform duration-300 text-center group">
                        <i class="bi bi-clock-history text-4xl text-barber-gold mb-4 block group-hover:scale-110 transition-transform"></i>
                        <h3 class="text-xl font-bold text-white mb-2 font-display">Reserva Fácil</h3>
                        <p class="text-gray-400 text-sm">Agenda tu cita en segundos desde cualquier dispositivo sin esperas telefónicas.</p>
                    </div>
                    <div class="bg-barber-panel p-8 rounded-xl border border-white/5 shadow-2xl hover:-translate-y-2 transition-transform duration-300 text-center group">
                        <i class="bi bi-star-fill text-4xl text-barber-gold mb-4 block group-hover:scale-110 transition-transform"></i>
                        <h3 class="text-xl font-bold text-white mb-2 font-display">Calidad Premium</h3>
                        <p class="text-gray-400 text-sm">Utilizamos solo los mejores productos del mercado para el cuidado de tu cabello.</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="servicios" class="py-24 bg-barber-dark">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-barber-gold font-semibold tracking-widest uppercase text-sm mb-2">Catálogo</h2>
                    <p class="text-4xl font-bold text-white font-display">Nuestros Servicios</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($services as $service)
                    <div class="bg-barber-panel rounded-2xl overflow-hidden border border-white/5 hover:border-barber-gold/30 transition-all duration-300 hover:-translate-y-2 shadow-lg group flex flex-col h-full">
                        <div class="h-56 overflow-hidden relative">
                            @if(isset($service->image))
                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                            @else
                                <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=800&q=80" alt="Servicio" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 opacity-70">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-barber-panel to-transparent opacity-90"></div>
                        </div>

                        <div class="p-8 flex-1 flex flex-col relative">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-xl font-bold text-white font-display group-hover:text-barber-gold transition-colors">{{ $service->name }}</h3>
                                <div class="text-barber-gold font-bold text-xl">${{ number_format($service->price, 0) }}</div>
                            </div>
                            
                            <p class="text-gray-400 text-sm mb-6 flex-1">{{ $service->description ?? 'Experiencia de corte premium con acabado profesional.' }}</p>
                            
                            <div class="flex items-center justify-between pt-6 border-t border-white/10 mt-auto">
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <i class="bi bi-clock"></i> {{ $service->duration_min }} min
                                </span>
                                <a href="{{ route('login') }}" class="px-4 py-2 bg-white/5 hover:bg-barber-gold hover:text-barber-dark text-white text-sm font-bold rounded-lg transition-all border border-white/10 hover:border-transparent">
                                    Reservar
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                
            </div>
        </div>

        <div id="barberos" class="py-24 bg-barber-panel relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-barber-gold/50 to-transparent"></div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-barber-gold font-semibold tracking-widest uppercase text-sm mb-2">El Equipo</h2>
                    <p class="text-4xl font-bold text-white font-display">Maestros de la Navaja</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @forelse($barbers ?? collect() as $barber)
                        <div class="bg-barber-dark p-8 rounded-2xl text-center border border-white/5 hover:border-barber-gold/30 transition-all duration-300 hover:-translate-y-2 group">
                            <div class="w-32 h-32 mx-auto mb-6 rounded-full overflow-hidden border-4 border-barber-gold/20 group-hover:border-barber-gold transition-colors duration-300 p-1">
                                @if(!empty($barber->image))
                                    <img src="{{ asset('storage/' . $barber->image) }}" alt="{{ $barber->name }}" class="w-full h-full rounded-full object-cover grayscale group-hover:grayscale-0 transition-all">
                                @else
                                    <img src="https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=400&q=80" alt="{{ $barber->name }}" class="w-full h-full rounded-full object-cover grayscale group-hover:grayscale-0 transition-all">
                                @endif
                            </div>
                            <h3 class="text-xl font-bold text-white font-display">{{ $barber->name }}</h3>
                            <p class="text-barber-gold text-sm mb-2 font-medium">{{ $barber->specialty ?? 'Barbero' }}</p>
                            <div class="flex items-center justify-center gap-3 mb-4 text-sm text-gray-400">
                                <span class="flex items-center gap-2">
                                    <i class="bi bi-award text-barber-gold"></i>
                                    <span>{{ $barber->experience ?? 'N/A' }} {{ is_numeric($barber->experience) ? 'años' : '' }}</span>
                                </span>
                                <span class="hidden md:inline-block">&middot;</span>
                                <span class="flex items-center gap-2">
                                    <i class="bi bi-briefcase text-barber-gold"></i>
                                    <span>{{ $barber->specialty ?? 'General' }}</span>
                                </span>
                            </div>
                            <p class="text-gray-400 text-sm leading-relaxed mb-6">{{ Illuminate\Support\Str::limit($barber->bio ?? 'Profesional con experiencia.', 120) }}</p>
                        </div>
                    @empty
                        <div class="col-span-3 text-center text-gray-400">No hay barberos disponibles en este momento.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div id="contacto" class="py-24 bg-barber-dark border-t border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    
                    <div>
                        <h2 class="text-barber-gold font-semibold tracking-widest uppercase text-sm mb-2">Contacto</h2>
                        <p class="text-4xl font-bold text-white font-display mb-8">Estamos aquí para ayudarte</p>
                        
                        <div class="space-y-6">
                            <div class="flex items-start gap-4 p-6 bg-barber-panel rounded-xl border border-white/5 hover:border-barber-gold/30 transition-colors group">
                                <div class="p-3 bg-black/30 rounded-lg text-barber-gold group-hover:bg-barber-gold group-hover:text-barber-dark transition-colors">
                                    <i class="bi bi-geo-alt-fill text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-bold mb-1">Ubicación</h4>
                                    <p class="text-gray-400 text-sm">{{ $settings['direccion'] ?? 'Calle Principal #123, Centro Histórico' }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 p-6 bg-barber-panel rounded-xl border border-white/5 hover:border-barber-gold/30 transition-colors group">
                                <div class="p-3 bg-black/30 rounded-lg text-barber-gold group-hover:bg-barber-gold group-hover:text-barber-dark transition-colors">
                                    <i class="bi bi-telephone-fill text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-bold mb-1">Teléfono</h4>
                                    <p class="text-gray-400 text-sm">{{ $settings['telefono'] ?? '+57 300 123 4567' }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 p-6 bg-barber-panel rounded-xl border border-white/5 hover:border-barber-gold/30 transition-colors group">
                                <div class="p-3 bg-black/30 rounded-lg text-barber-gold group-hover:bg-barber-gold group-hover:text-barber-dark transition-colors">
                                    <i class="bi bi-envelope-fill text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-bold mb-1">Email</h4>
                                    <p class="text-gray-400 text-sm">{{ $settings['email_contacto'] ?? 'contacto@barberiatilli.com' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-barber-panel p-8 md:p-10 rounded-3xl border border-white/5 shadow-2xl">
                        <h3 class="text-2xl font-bold text-white mb-6 font-display">Envíanos un Mensaje</h3>
                        
                        @if(session('status'))
                            <div class="bg-green-900/30 border border-green-500 text-green-400 p-4 rounded-xl mb-6 text-sm flex items-center gap-2">
                                <i class="bi bi-check-circle-fill"></i> {{ session('status') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.send') }}" method="POST" class="space-y-5">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs text-gray-500 uppercase font-bold mb-2">Nombre</label>
                                    <input type="text" name="name" required class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg p-3 focus:border-barber-gold focus:ring-1 focus:ring-barber-gold transition-colors outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 uppercase font-bold mb-2">Email</label>
                                    <input type="email" name="email" required class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg p-3 focus:border-barber-gold focus:ring-1 focus:ring-barber-gold transition-colors outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 uppercase font-bold mb-2">Mensaje</label>
                                <textarea name="message" rows="4" required class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg p-3 focus:border-barber-gold focus:ring-1 focus:ring-barber-gold transition-colors outline-none resize-none"></textarea>
                            </div>
                            
                            <button type="submit" class="w-full bg-barber-gold hover:bg-barber-hover text-white font-bold py-4 rounded-lg transition-all shadow-lg shadow-barber-gold/20 transform hover:-translate-y-1 mt-2">
                                Enviar Mensaje
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-black py-10 border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-2 text-xl font-bold tracking-wider text-white font-display">
                    <i class="bi bi-scissors text-barber-gold"></i>
                    <span>BARBERÍA TILLI</span>
                </div>
                <p class="text-gray-600 text-sm">
                    &copy; {{ date('Y') }} Barbería Tilli. Todos los derechos reservados.
                </p>
                <div class="flex gap-4">
                    @if(!empty($settings['instagram']))
                        <a href="{{ $settings['instagram'] }}" class="text-gray-500 hover:text-barber-gold transition-colors" target="_blank"><i class="bi bi-instagram text-xl"></i></a>
                    @else
                        <a href="#" class="text-gray-500 hover:text-barber-gold transition-colors"><i class="bi bi-instagram text-xl"></i></a>
                    @endif
                    @if(!empty($settings['facebook']))
                        <a href="{{ $settings['facebook'] }}" class="text-gray-500 hover:text-barber-gold transition-colors" target="_blank"><i class="bi bi-facebook text-xl"></i></a>
                    @else
                        <a href="#" class="text-gray-500 hover:text-barber-gold transition-colors"><i class="bi bi-facebook text-xl"></i></a>
                    @endif
                    @if(!empty($settings['whatsapp']))
                        <a href="{{ $settings['whatsapp'] }}" class="text-gray-500 hover:text-barber-gold transition-colors" target="_blank"><i class="bi bi-whatsapp text-xl"></i></a>
                    @else
                        <a href="#" class="text-gray-500 hover:text-barber-gold transition-colors"><i class="bi bi-whatsapp text-xl"></i></a>
                    @endif
                </div>
            </div>
        </footer>
    </body>
</html>