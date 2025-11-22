@extends('layouts.admin')

@section('title', 'Nueva Cita')
@section('header-title', 'Agendar Cita')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        
        <div class="p-6 border-b border-gray-800 bg-black/20">
            <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-plus-circle text-barber-gold mr-2"></i> Detalles de la Reserva
            </h3>
            <p class="text-gray-400 text-sm mt-1">Completa la información para agendar una nueva sesión.</p>
        </div>

        <div class="p-8">
            <form method="POST" action="{{ route('admin.appointments.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="barber_id" class="block text-sm font-medium text-gray-300 mb-2">Barbero Profesional</label>
                    <div class="relative">
                        <select name="barber_id" id="barber_id" class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 appearance-none">
                            <option value="" disabled selected>Selecciona un barbero...</option>
                            @foreach($barbers as $barber)
                                <option value="{{ $barber->id }}">
                                    {{ $barber->name }} {{ $barber->specialty ? '('.$barber->specialty.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-barber-gold">
                            <i class="bi bi-person-badge"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-300 mb-2">Cliente</label>
                    <div class="relative">
                        <select name="client_id" id="client_id" class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 appearance-none">
                            <option value="{{ Auth::id() }}">Yo (Administrador)</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->email }})</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-barber-gold">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="service_id" class="block text-sm font-medium text-gray-300 mb-2">Servicio Requerido</label>
                    <div class="relative">
                        <select name="service_id" id="service_id" class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 appearance-none">
                            <option value="" disabled selected>Elige el corte o tratamiento...</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">
                                    {{ $service->name }} - ${{ number_format($service->price, 0) }} ({{ $service->duration_min }} min)
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-barber-gold">
                            <i class="bi bi-scissors"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="appointment_date" class="block text-sm font-medium text-gray-300 mb-2">Fecha y Hora de Inicio</label>
                    <div class="relative">
                        <input type="datetime-local" name="appointment_date" id="appointment_date" required 
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 placeholder-gray-500 [color-scheme:dark]">
                    </div>
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="bi bi-info-circle mr-1"></i> La duración se calculará automáticamente según el servicio.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-800 mt-6">
                    <a href="{{ route('admin.appointments.index') }}" class="text-gray-400 hover:text-white text-sm font-medium transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-barber hover:bg-barber-hover text-white font-bold py-3 px-6 rounded-lg shadow-lg shadow-barber/20 transition-all duration-200 transform hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="bi bi-check-lg"></i> Confirmar Reserva
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection