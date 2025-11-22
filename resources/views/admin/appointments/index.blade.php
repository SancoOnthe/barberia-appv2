@extends('layouts.admin')

@section('title', 'Agenda de Citas')
@section('header-title', 'Gestión de Citas')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h3 class="text-2xl font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-calendar-check text-barber-gold mr-2"></i> Agenda General
            </h3>
            <p class="text-gray-400 text-sm mt-1">Administra todas las reservas desde aquí.</p>
        </div>
        <a href="{{ route('admin.appointments.create') }}" class="btn-barber flex items-center justify-center gap-2 shadow-lg shadow-barber/20">
            <i class="bi bi-plus-lg"></i> Nueva Cita
        </a>
    </div>

    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-black/40 text-gray-400 text-xs uppercase font-semibold tracking-wider border-b border-gray-700">
                        <th class="px-6 py-4">Fecha y Hora</th>
                        <th class="px-6 py-4">Cliente</th>
                        <th class="px-6 py-4">Barbero</th>
                        <th class="px-6 py-4">Servicio</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-sm">
                    @forelse ($appointments as $cita)
                    <tr class="group hover:bg-white/5 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="bg-barber-dark p-2 rounded-lg text-center border border-gray-700 min-w-[50px]">
                                    <span class="block text-xs text-gray-400 uppercase">{{ \Carbon\Carbon::parse($cita->appointment_date)->translatedFormat('M') }}</span>
                                    <span class="block text-lg font-bold text-white">{{ \Carbon\Carbon::parse($cita->appointment_date)->format('d') }}</span>
                                </div>
                                <div>
                                    <span class="block text-white font-bold text-base">
                                        {{ \Carbon\Carbon::parse($cita->appointment_date)->format('H:i') }}
                                    </span>
                                    <span class="block text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($cita->appointment_date)->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="font-medium text-white text-base">
                                {{ $cita->client->name ?? 'Cliente Invitado' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $cita->client->email ?? 'Sin email' }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-xs font-bold text-barber-gold border border-barber-gold/30">
                                    {{ substr($cita->barber->name ?? 'A', 0, 1) }}
                                </div>
                                <span class="text-gray-300">{{ $cita->barber->name ?? 'N/A' }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-barber-gold font-medium">
                                {{ $cita->service->name ?? 'Servicio General' }}
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                <i class="bi bi-clock"></i> {{ $cita->service->duration_min ?? 0 }} min
                            </div>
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
                                $labels = [
                                    'confirmed' => 'Confirmada',
                                    'pending' => 'Pendiente',
                                    'cancelled' => 'Cancelada',
                                    'completed' => 'Completada',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $style }}">
                                {{ $labels[$cita->status] ?? ucfirst($cita->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right relative">
    <div class="flex items-center justify-end gap-2">
        
        <a href="{{ route('admin.appointments.edit', $cita->id) }}" class="p-2 rounded-lg text-blue-400 hover:text-white hover:bg-blue-900/30 transition-colors" title="Editar">
            <i class="bi bi-pencil-square"></i>
        </a>

        @if($cita->status !== 'cancelled')
        <form action="{{ route('admin.appointments.cancel', $cita->id) }}" method="POST" class="inline">
            @csrf
            @method('PATCH')
            <button type="submit" class="p-2 rounded-lg text-yellow-500 hover:text-white hover:bg-yellow-900/30 transition-colors" title="Cancelar Cita" onclick="return confirm('¿Cancelar esta cita? Pasará a estado Cancelada.')">
                <i class="bi bi-x-circle"></i>
            </button>
        </form>
        @endif
        
        <form action="{{ route('admin.appointments.destroy', $cita->id) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="p-2 rounded-lg text-red-500 hover:text-white hover:bg-red-900/30 transition-colors" title="Eliminar Registro" onclick="return confirm('¿Borrar permanentemente esta cita?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>

    </div>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                    <i class="bi bi-calendar-x text-2xl text-gray-500"></i>
                                </div>
                                <h3 class="text-lg font-medium text-white">No hay citas programadas</h3>
                                <p class="text-gray-500 text-sm mt-1">Comienza agregando una nueva reserva.</p>
                                <a href="{{ route('admin.appointments.create') }}" class="mt-4 text-barber-gold hover:text-white text-sm font-medium transition-colors">
                                    + Crear primera cita
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(method_exists($appointments, 'links'))
            <div class="px-6 py-4 border-t border-gray-700 bg-black/20">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection