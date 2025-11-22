@extends('layouts.admin')

@section('title', 'Gestión de Barberos')
@section('header-title', 'Gestión de Barberos')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h3 class="text-2xl font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-person-badge text-barber-gold mr-2"></i> Equipo de Barberos
            </h3>
            <p class="text-gray-400 text-sm mt-1">Gestiona a los profesionales de tu barbería.</p>
        </div>
        <a href="{{ route('admin.barbers.create') }}" class="btn-barber flex items-center justify-center gap-2 shadow-lg shadow-barber/20">
            <i class="bi bi-plus-lg"></i> Nuevo Barbero
        </a>
    </div>

    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-black/40 text-gray-400 text-xs uppercase font-semibold tracking-wider border-b border-gray-700">
                        <th class="px-6 py-4">Nombre / Email</th>
                        <th class="px-6 py-4">Contacto</th>
                        <th class="px-6 py-4">Especialidad</th>
                        <th class="px-6 py-4 text-center">Exp.</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-sm">
                    @forelse($barbers as $barber)
                    <tr class="group hover:bg-white/5 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-full bg-barber-gold text-barber-dark font-bold flex items-center justify-center text-lg">
                                    {{ substr($barber->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-white text-base">{{ $barber->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $barber->email }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-col text-gray-300">
                                <span class="flex items-center gap-2"><i class="bi bi-telephone text-barber-gold/70"></i> {{ $barber->phone ?? 'N/A' }}</span>
                                <span class="text-xs text-gray-500 mt-1">ID: {{ $barber->cedula ?? '---' }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-barber-gold font-medium">{{ $barber->specialty ?? 'General' }}</span>
                        </td>

                        <td class="px-6 py-4 text-center text-white">
                            {{ $barber->experience ?? '0' }} <span class="text-xs text-gray-500">años</span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            @if($barber->activo)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-500/10 text-green-400 border border-green-500/20">
                                    Activo
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-700 text-gray-400 border border-gray-600">
                                    Inactivo
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.barbers.edit', $barber->id) }}" class="p-2 rounded-lg text-blue-400 hover:text-white hover:bg-blue-900/30 transition-colors" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                <form action="{{ route('admin.barbers.destroy', $barber->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar a este barbero?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-red-500 hover:text-white hover:bg-red-900/30 transition-colors" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="bi bi-people text-4xl mb-2 opacity-30 block"></i>
                            No hay barberos registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection