@extends('layouts.admin')

@section('title', 'Servicios')
@section('header-title', 'Catálogo de Servicios')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h3 class="text-2xl font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-scissors text-barber-gold mr-2"></i> Lista de Servicios
            </h3>
            <p class="text-gray-400 text-sm mt-1">Gestiona los cortes y precios ofrecidos.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn-barber flex items-center justify-center gap-2 shadow-lg shadow-barber/20">
            <i class="bi bi-plus-lg"></i> Nuevo Servicio
        </a>
    </div>

    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-black/40 text-gray-400 text-xs uppercase font-semibold tracking-wider border-b border-gray-700">
                        <th class="px-6 py-4">Servicio</th>
                        <th class="px-6 py-4">Descripción</th>
                        <th class="px-6 py-4">Detalles</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-sm">
                    @forelse($services as $service)
                    <tr class="group hover:bg-white/5 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 rounded-lg overflow-hidden border border-gray-700 bg-gray-800 flex-shrink-0">
                                    @if($service->image)
                                        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center text-gray-600">
                                            <i class="bi bi-scissors"></i>
                                        </div>
                                    @endif
                                </div>
                                <span class="font-bold text-white text-base font-display tracking-wide">
                                    {{ $service->name }}
                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <p class="text-gray-400 text-xs line-clamp-2 max-w-[250px]">
                                {{ $service->description ?? 'Sin descripción' }}
                            </p>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-barber-gold font-bold text-lg">
                                    ${{ number_format($service->price, 0) }}
                                </span>
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <i class="bi bi-clock"></i> {{ $service->duration_min }} min
                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-center">
                            @if($service->active || $service->activo) {{-- Verificando ambos nombres de columna por si acaso --}}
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
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="p-2 rounded-lg text-blue-400 hover:text-white hover:bg-blue-900/30 transition-colors" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar este servicio?');">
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
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="bi bi-inbox text-4xl mb-2 opacity-30"></i>
                                <p>No hay servicios registrados aún.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection