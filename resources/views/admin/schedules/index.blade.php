@extends('layouts.admin')

@section('title', 'Gestión de Horarios')
@section('header-title', 'Gestión de Horarios')

@section('content')
<style>
    /* Invierte el color de los iconos del sistema (Calendario/Reloj) para que se vean blancos */
    input[type="date"]::-webkit-calendar-picker-indicator,
    input[type="time"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }
</style>

<div class="max-w-3xl mx-auto">
    
    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        
        <div class="p-6 border-b border-gray-800 bg-black/20">
            <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-calendar-range text-barber-gold mr-2"></i> Generador de Disponibilidad
            </h3>
            <p class="text-gray-400 text-sm mt-1">Define los días y turnos laborales para tus barberos.</p>
        </div>
        
        <div class="p-8">
            <form action="{{ route('admin.schedules.store') }}" method="POST" class="space-y-8">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Barbero *</label>
                    <div class="relative">
                        <select name="barber_id" required class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 appearance-none cursor-pointer">
                            <option value="" selected disabled>Selecciona un profesional...</option>
                            @foreach($barbers as $barber)
                                <option value="{{ $barber->id }}">{{ $barber->name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-barber-gold">
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Fecha Inicio *</label>
                        <div class="relative">
                            <input type="date" name="date_start" required min="{{ date('Y-m-d') }}"
                                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Fecha Fin *</label>
                        <div class="relative">
                            <input type="date" name="date_end" required min="{{ date('Y-m-d') }}"
                                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-3">Días Laborales *</label>
                    
                    <div class="grid grid-cols-7 gap-2 sm:flex sm:flex-wrap sm:gap-3">
                        @php
                            $days = [
                                1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 
                                4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 0 => 'Dom'
                            ];
                        @endphp
                        
                        @foreach($days as $val => $label)
                            <div class="relative">
                                <input type="checkbox" name="days[]" id="day{{ $val }}" value="{{ $val }}" 
                                    {{ $val >= 1 && $val <= 5 ? 'checked' : '' }} 
                                    class="peer hidden">
                                
                                <label for="day{{ $val }}" 
                                    class="flex items-center justify-center w-full sm:w-12 h-10 sm:h-12 rounded-lg border border-gray-600 bg-gray-800 text-gray-400 font-bold text-sm cursor-pointer transition-all duration-200 select-none
                                    hover:border-gray-500 hover:text-gray-200
                                    peer-checked:bg-barber-gold peer-checked:text-barber-dark peer-checked:border-barber-gold peer-checked:shadow-[0_0_10px_rgba(197,160,89,0.3)]">
                                    {{ $label }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-3"><i class="bi bi-check-all mr-1"></i> Los días marcados en dorado serán laborables.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Hora Entrada *</label>
                        <input type="time" name="start_time" value="09:00" required
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Hora Salida *</label>
                        <input type="time" name="end_time" value="18:00" required
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>
                </div>

                <div class="bg-blue-900/10 border border-blue-500/20 rounded-lg p-4 flex gap-3 items-start">
                    <div class="text-blue-400 mt-0.5"><i class="bi bi-info-circle-fill"></i></div>
                    <div class="text-sm text-blue-200/80 leading-relaxed">
                        <span class="font-bold text-blue-300">Nota:</span> Se crearán horarios individuales para cada día seleccionado en el rango de fechas. Si ya existen horarios previos, se sobrescribirán.
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full btn-barber py-4 text-lg shadow-xl shadow-barber/10 flex items-center justify-center gap-2 font-display tracking-wider uppercase transform active:scale-[0.98] transition-transform">
                        <i class="bi bi-calendar-check"></i> Generar Horarios
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection