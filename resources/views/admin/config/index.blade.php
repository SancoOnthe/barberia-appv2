@extends('layouts.admin')

@section('title', 'Configuración del Sistema')
@section('header-title', 'Configuración General')

@section('content')
<div class="space-y-6">

    {{-- Use the global session('success') alert from the admin layout to avoid duplicates --}}

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
                
                <div class="p-6 border-b border-gray-800 bg-black/20">
                    <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                        <i class="bi bi-shop text-barber-gold mr-2"></i> Datos del Negocio
                    </h3>
                    <p class="text-gray-400 text-sm mt-1">Esta información será visible en el pie de página y correos.</p>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.config.update') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Nombre del Negocio</label>
                                <input type="text" name="nombre_negocio" value="{{ $settings['nombre_negocio'] ?? '' }}"
                                    class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Email de Contacto</label>
                                <input type="email" name="email_contacto" value="{{ $settings['email_contacto'] ?? '' }}"
                                    class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Teléfono</label>
                                <input type="text" name="telefono" value="{{ $settings['telefono'] ?? '' }}"
                                    class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Dirección Física</label>
                                <input type="text" name="direccion" value="{{ $settings['direccion'] ?? '' }}"
                                    class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Moneda (Símbolo)</label>
                                <input type="text" name="moneda" value="{{ $settings['moneda'] ?? '$' }}"
                                    class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3 text-center font-bold text-barber-gold">
                            </div>
                        </div>

                        <div class="border-t border-gray-800 my-6"></div>

                        <h4 class="text-white font-display uppercase tracking-wide mb-4 text-sm border-l-4 border-barber-gold pl-3">
                            Redes Sociales
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs text-gray-400 mb-1 uppercase">Facebook</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-blue-500">
                                        <i class="bi bi-facebook"></i>
                                    </div>
                                    <input type="text" name="facebook" value="{{ $settings['facebook'] ?? '' }}" placeholder="URL"
                                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-2.5 focus:ring-barber-gold focus:border-barber-gold text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs text-gray-400 mb-1 uppercase">Instagram</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-pink-500">
                                        <i class="bi bi-instagram"></i>
                                    </div>
                                    <input type="text" name="instagram" value="{{ $settings['instagram'] ?? '' }}" placeholder="@usuario"
                                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-2.5 focus:ring-barber-gold focus:border-barber-gold text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs text-gray-400 mb-1 uppercase">WhatsApp</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-green-500">
                                        <i class="bi bi-whatsapp"></i>
                                    </div>
                                    <input type="text" name="whatsapp" value="{{ $settings['whatsapp'] ?? '' }}" placeholder="+57..."
                                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-2.5 focus:ring-barber-gold focus:border-barber-gold text-sm">
                                </div>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full btn-barber py-3 text-lg shadow-lg shadow-barber/20 flex items-center justify-center gap-2">
                                <i class="bi bi-save"></i> Guardar Configuración
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            
            <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
                <div class="p-4 border-b border-gray-800 bg-black/20">
                    <h5 class="text-white font-bold font-display uppercase tracking-wide">
                        <i class="bi bi-activity text-barber-gold mr-2"></i> Estado del Sistema
                    </h5>
                </div>
                <div class="p-0">
                    <ul class="divide-y divide-gray-800">
                        <li class="p-4 flex justify-between items-center hover:bg-white/5 transition">
                            <span class="text-gray-400 text-sm">Base de Datos</span>
                            @php
                                $statusColor = $dbStats['status_color'] == 'success' ? 'bg-green-500/20 text-green-400 border-green-500/30' : 'bg-red-500/20 text-red-400 border-red-500/30';
                            @endphp
                            <span class="px-2 py-1 rounded text-xs font-bold border {{ $statusColor }}">
                                {{ $dbStats['status'] }}
                            </span>
                        </li>
                        <li class="p-4 flex justify-between items-center hover:bg-white/5 transition">
                            <span class="text-gray-400 text-sm">Usuarios</span>
                            <span class="px-2 py-1 rounded bg-gray-700 text-white text-xs font-bold border border-gray-600">
                                {{ $dbStats['usuarios'] }}
                            </span>
                        </li>
                        <li class="p-4 flex justify-between items-center hover:bg-white/5 transition">
                            <span class="text-gray-400 text-sm">Servicios Activos</span>
                            <span class="px-2 py-1 rounded bg-gray-700 text-white text-xs font-bold border border-gray-600">
                                {{ $dbStats['servicios'] }}
                            </span>
                        </li>
                        <li class="p-4 flex justify-between items-center hover:bg-white/5 transition">
                            <span class="text-gray-400 text-sm">Total Citas</span>
                            <span class="px-2 py-1 rounded bg-gray-700 text-white text-xs font-bold border border-gray-600">
                                {{ $dbStats['citas'] }}
                            </span>
                        </li>
                    </ul>
                    <div class="p-4 bg-black/30 text-center border-t border-gray-800">
                        <p class="text-xs text-gray-600 font-mono">
                            Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-barber-panel rounded-xl shadow-lg border-l-4 border-blue-500 p-5 relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-2 -mr-2 opacity-10 text-blue-500">
                    <i class="bi bi-lightbulb-fill text-6xl"></i>
                </div>
                <h6 class="text-blue-400 font-bold uppercase text-xs tracking-widest mb-2">Consejo Útil</h6>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Los datos de contacto que configures aquí aparecerán automáticamente en el pie de página de la web pública y en las notificaciones por correo.
                </p>
            </div>

        </div>
    </div>
</div>
@endsection