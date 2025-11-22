@extends('layouts.admin')

@section('title', 'Editar Cita')
@section('header-title', 'Editar Reserva')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        
        <div class="p-6 border-b border-gray-800 bg-black/20 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                    <i class="bi bi-pencil-square text-barber-gold mr-2"></i> Editar Cita #{{ $appointment->id }}
                </h3>
                <p class="text-gray-400 text-sm mt-1">Modifica los detalles o cambia el estado.</p>
            </div>
            
            @if($appointment->status !== 'cancelled')
            <form action="{{ route('admin.appointments.cancel', $appointment->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar esta cita?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="text-xs text-red-400 hover:text-red-300 border border-red-500/30 px-3 py-1 rounded bg-red-900/10 hover:bg-red-900/30 transition">
                    Cancelar Cita
                </button>
            </form>
            @endif
        </div>

        <div class="p-8">
            <form method="POST" action="{{ route('admin.appointments.update', $appointment->id) }}" class="space-y-6">
                @csrf
                @method('PUT') {{-- Importante para actualizaciones --}}

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-300 mb-2">Estado Actual</label>
                    <select name="status" class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                        <option value="confirmed" {{ $appointment->status == 'confirmed' ? 'selected' : '' }}>Confirmada (Verde)</option>
                        <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>Pendiente (Amarillo)</option>
                        <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>Cancelada (Rojo)</option>
                        <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>Completada (Azul)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Barbero</label>
                    <select name="barber_id" class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                        @foreach($barbers as $barber)
                            <option value="{{ $barber->id }}" {{ $appointment->barber_id == $barber->id ? 'selected' : '' }}>
                                {{ $barber->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Cliente</label>
                    <select name="client_id" class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ $appointment->client_id == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Servicio</label>
                    <select name="service_id" class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ $appointment->service_id == $service->id ? 'selected' : '' }}>
                                {{ $service->name }} (${{ $service->price }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Fecha y Hora</label>
                    <input type="datetime-local" name="appointment_date" 
                        value="{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d\\TH:i') }}"
                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3 [color-scheme:dark]">
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-800 mt-6">
                    <button type="button" onclick="if(confirm('¿Estás seguro de eliminar permanentemente esta cita?')) document.getElementById('delete-form').submit();" class="text-red-500 hover:text-red-400 text-sm font-medium flex items-center gap-1">
                        <i class="bi bi-trash"></i> Eliminar Registro
                    </button>

                    <div class="flex gap-4">
                        <a href="{{ route('admin.appointments.index') }}" class="text-gray-400 hover:text-white text-sm font-medium py-3">Cancelar</a>
                        <button type="submit" class="btn-barber">
                            Guardar Cambios
                        </button>
                    </div>
                </div>
            </form>
            
            <form id="delete-form" action="{{ route('admin.appointments.destroy', $appointment->id) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>
@endsection
