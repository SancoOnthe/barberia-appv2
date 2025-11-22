@extends('layouts.app')

@section('title', 'Mi Dashboard')
@section('header-title', 'Bienvenido, Cliente')

@section('content')
<div class="space-y-8">
    
    <div class="bg-barber-panel p-8 rounded-xl border border-barber-gold/10 shadow-lg flex justify-between items-center">
        <div>
            <h3 class="text-3xl font-bold text-white font-display">
                ¡Hola, {{ Auth::user()->name }}!
            </h3>
            <p class="text-gray-400 mt-2">Gestiona tus próximas citas y revisa tu historial.</p>
        </div>
        <a href="{{ route('client.appointments.create') }}" class="btn-barber hidden sm:flex items-center gap-2 px-6 py-3">
            <i class="bi bi-calendar-plus"></i> Agendar Nueva Cita
        </a>
    </div>

    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        
        <div class="p-6 border-b border-gray-800 bg-black/20 flex justify-between items-center">
            <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-clock-history text-barber-gold mr-2"></i> Mis Próximas Citas
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-black/40 text-gray-400 text-xs uppercase font-semibold tracking-wider border-b border-gray-700">
                        <th class="px-6 py-4">Servicio</th>
                        <th class="px-6 py-4">Barbero</th>
                        <th class="px-6 py-4">Fecha y Hora</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-sm">
                    @forelse ($upcomingAppointments as $cita)
                    <tr class="group hover:bg-white/5 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="font-medium text-barber-gold text-base">{{ $cita->service->name ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $cita->service->duration_min ?? 0 }} min</div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-gray-300">{{ $cita->barber->name ?? 'Cualquiera' }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-white font-bold">{{ \Carbon\Carbon::parse($cita->appointment_date)->format('d/m/Y') }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($cita->appointment_date)->format('H:i') }} hrs</div>
                        </td>

                        <td class="px-6 py-4 text-center">
                            @php
                                $statusStyles = [
                                    'confirmed' => 'bg-green-500/10 text-green-400 border-green-500/20',
                                    'pending' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                    'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                    'completed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                ];
                                $style = $statusStyles[$cita->status] ?? 'bg-gray-700 text-gray-400 border-gray-600';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $style }}">
                                {{ ucfirst($cita->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right">
                            @if($cita->status !== 'cancelled' && \Carbon\Carbon::parse($cita->appointment_date)->isFuture())
                                <form action="{{ route('client.appointments.cancel', $cita->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="p-2 rounded-lg text-red-500 hover:text-white hover:bg-red-900/30 transition-colors" title="Cancelar Cita" onclick="return confirm('¿Estás seguro de cancelar esta cita?')">
                                        <i class="bi bi-x-circle"></i> Cancelar
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-500 text-xs">Finalizado</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="bi bi-calendar-x text-3xl block mb-3 opacity-20"></i>
                            <p class="text-white mb-2">No tienes citas programadas.</p>
                            <a href="{{ route('client.appointments.create') }}" class="text-barber-gold hover:text-white text-sm font-medium">
                                ¡Reserva tu próxima visita aquí!
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection