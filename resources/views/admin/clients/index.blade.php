@extends('layouts.admin')

@section('title', 'Gestión de Clientes')
@section('header-title', 'Cartera de Clientes')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h3 class="text-2xl font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-people-fill text-barber-gold mr-2"></i> Clientes
            </h3>
            <p class="text-gray-400 text-sm mt-1">Administra la información de tus clientes.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <div class="relative w-full sm:w-64">
                <input type="text" id="searchInput" placeholder="Buscar por nombre, email..." 
                    class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-2.5 focus:ring-barber-gold focus:border-barber-gold placeholder-gray-500">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="bi bi-search text-gray-500"></i>
                </div>
            </div>

            <a href="{{ route('admin.clients.create') }}" class="btn-barber flex items-center justify-center gap-2 shadow-lg shadow-barber/20">
                <i class="bi bi-person-plus-fill"></i> Nuevo
            </a>
        </div>
    </div>

    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="clientsTable">
                <thead>
                    <tr class="bg-black/40 text-gray-400 text-xs uppercase font-semibold tracking-wider border-b border-gray-700">
                        <th class="px-6 py-4">Cliente</th>
                        <th class="px-6 py-4">Contacto</th>
                        <th class="px-6 py-4">Notas</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-sm">
                    @forelse($clients as $client)
                    <tr class="group hover:bg-white/5 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-full bg-gray-700 flex items-center justify-center text-white font-bold text-sm border border-gray-600">
                                    {{ substr($client->name, 0, 1) }}
                                </div>
                                <div class="font-medium text-white search-target">{{ $client->name }}</div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-gray-300 search-target">{{ $client->email }}</span>
                                <span class="text-xs text-gray-500 flex items-center gap-1 mt-1">
                                    <i class="bi bi-telephone"></i> {{ $client->phone ?? 'Sin teléfono' }}
                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <p class="text-gray-500 text-xs italic max-w-[200px] truncate">
                                {{ $client->notes ?? 'Sin notas adicionales' }}
                            </p>
                        </td>

                        <td class="px-6 py-4 text-center">
                            @if($client->activo)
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
                                <a href="{{ route('admin.clients.edit', $client->id) }}" class="p-2 rounded-lg text-blue-400 hover:text-white hover:bg-blue-900/30 transition-colors" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                <form action="{{ route('admin.clients.destroy', $client->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este cliente? También se borrará su historial.');">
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
                    <tr id="no-results">
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="bi bi-people text-4xl mb-2 opacity-30 block"></i>
                            No hay clientes registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Búsqueda en vivo (Mantenemos tu lógica pero simplificada sin modales)
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const value = this.value.toLowerCase();
        const rows = document.querySelectorAll('#clientsTable tbody tr:not(#no-results)');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const targets = row.querySelectorAll('.search-target');
            let match = false;
            targets.forEach(t => {
                if(t.textContent.toLowerCase().includes(value)) match = true;
            });
            
            if (match) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Opcional: Mostrar mensaje si no hay resultados de búsqueda
        const noResultsRow = document.getElementById('no-results');
        if (noResultsRow) {
            // Solo mostrar si no hay filas visibles y tenemos clientes en la base
            if (visibleCount === 0 && rows.length > 0) {
                // Podrías crear una fila temporal aquí si quisieras
            }
        }
    });
</script>
@endpush