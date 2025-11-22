@extends('layouts.barber')

@section('title', 'Agenda de Trabajo')
@section('header-title', 'Mi Agenda de Hoy')

@section('content')
<div class="space-y-6">
    
    <div class="bg-barber-panel p-6 rounded-xl border border-red-500/20 shadow-lg flex justify-between items-center">
        <h3 class="text-3xl font-bold text-white font-display">
            ¡Hola, {{ Auth::user()->name }}! 
        </h3>
        <span class="text-lg text-red-400 font-medium hidden sm:block">
            <i class="bi bi-calendar-check mr-2"></i> {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D MMM') }}
        </span>
    </div>

    <div class="bg-barber-dark overflow-hidden sm:rounded-lg">
        
        @if($appointments->isEmpty())
            <div class="p-12 text-center bg-barber-panel rounded-xl border border-gray-700">
                <i class="bi bi-calendar-x text-5xl text-gray-500 mb-4 block"></i>
                <p class="text-gray-400 font-medium">¡Agenda libre! No tienes citas pendientes a partir de este momento.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($appointments as $appointment)
                    <div class="bg-barber-panel border border-red-500/10 rounded-xl p-6 shadow-xl flex flex-col justify-between group">
    
                        <div>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-4xl font-bold text-barber-gold font-display">
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('H:i') }}
                                </span>
                                
                                @php
                                    $styles = [
                                        'pending' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/30',
                                        'confirmed' => 'bg-blue-500/10 text-blue-400 border-blue-500/30',
                                        'completed' => 'bg-green-500/10 text-green-400 border-green-500/30',
                                        'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/30',
                                    ];
                                    $statusStyle = $styles[$appointment->status] ?? 'bg-gray-700 text-gray-400 border-gray-600';
                                @endphp
                                
                                <span class="px-3 py-1 text-xs font-bold rounded-full border {{ $statusStyle }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-white mb-1">
                                {{ $appointment->client->name ?? 'Cliente General' }}
                            </h3>
                            
                            <p class="text-gray-400 mt-1 mb-4">
                                ✂️ <span class="text-barber-gold">{{ $appointment->service->name }}</span> ({{ $appointment->service->duration_min }} min)
                            </p>

                            @if($appointment->notes)
                                <div class="p-3 bg-barber-dark rounded-lg border border-gray-700 mt-3">
                                    <p class="text-xs text-red-400 italic">
                                        "{{ $appointment->notes }}"
                                    </p>
                                </div>
                            @endif
                        </div>

                        @if($appointment->status !== 'completed' && $appointment->status !== 'cancelled')
                            <div class="mt-6 grid grid-cols-2 gap-3 pt-4 border-t border-gray-700">
                                
                                <form method="POST" action="{{ route('barber.appointments.update', $appointment->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="w-full bg-barber-gold hover:bg-barber-hover text-barber-dark text-sm font-bold py-3 rounded-lg transition-all shadow-md shadow-barber-gold/10">
                                        ✅ Completar
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('barber.appointments.update', $appointment->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-bold py-3 rounded-lg transition-all" onclick="return confirm('¿Seguro que quieres cancelar esta cita?');">
                                        ❌ Cancelar
                                    </button>
                                </form>
                            </div>
                        @endif

                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
@endsection