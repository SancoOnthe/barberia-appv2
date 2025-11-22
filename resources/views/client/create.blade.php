@extends('layouts.app')

@section('title', 'Agendar Cita')
@section('header-title', 'Reserva tu Cita')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        
        <div class="p-6 border-b border-gray-800 bg-black/20">
            <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-calendar-plus text-barber-gold mr-2"></i> Elige tu Servicio
            </h3>
            <p class="text-gray-400 text-sm mt-1">Completa los siguientes pasos para asegurar tu reserva.</p>
        </div>

        <div class="p-8">
            <form method="POST" action="{{ route('client.appointments.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="service_id" class="block text-sm font-medium text-gray-300 mb-2">Servicio Requerido *</label>
                    <div class="relative">
                        <select name="service_id" id="service_id" required 
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 appearance-none cursor-pointer">
                            <option value="" disabled selected>Selecciona un servicio...</option>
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
                    @error('service_id') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="barber_id" class="block text-sm font-medium text-gray-300 mb-2">Barbero de Preferencia</label>
                    <div class="relative">
                        <select name="barber_id" id="barber_id"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 appearance-none cursor-pointer">
                            <option value="" selected>Cualquier Barbero Disponible</option>
                            @foreach($barbers as $barber)
                                <option value="{{ $barber->id }}">
                                    {{ $barber->name }} ({{ $barber->specialty ?? 'General' }})
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-barber-gold">
                            <i class="bi bi-person-badge"></i>
                        </div>
                    </div>
                    @error('barber_id') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="appointment_date" class="block text-sm font-medium text-gray-300 mb-2">Fecha y Hora Deseada *</label>
                    <div class="relative">
                        <input type="datetime-local" name="appointment_date" id="appointment_date" required min="{{ date('Y-m-d\TH:i') }}"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 [color-scheme:dark]">
                    </div>
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="bi bi-info-circle mr-1"></i> Asegúrate de seleccionar una hora dentro del horario laboral.
                    </p>
                    @error('appointment_date') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-800 mt-6">
                    <a href="{{ route('client.dashboard') }}" class="text-gray-400 hover:text-white text-sm font-medium py-3">Cancelar</a>
                    <button type="submit" class="btn-barber flex items-center gap-2">
                        <i class="bi bi-check-lg"></i> Confirmar Reserva
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection