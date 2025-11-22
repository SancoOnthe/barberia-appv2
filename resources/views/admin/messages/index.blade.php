@extends('layouts.admin')

@section('title', 'Mensajes')
@section('header-title', 'Bandeja de Entrada')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h3 class="text-2xl font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-envelope-paper-fill text-barber-gold mr-2"></i> Mensajes
            </h3>
            <p class="text-gray-400 text-sm mt-1">Gestiona las consultas recibidas desde el sitio web.</p>
        </div>
        
        <a href="{{ route('admin.messages.index') }}" class="btn-barber flex items-center justify-center gap-2 shadow-lg shadow-barber/20">
            <i class="bi bi-arrow-clockwise"></i> Actualizar
        </a>
    </div>

    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-black/40 text-gray-400 text-xs uppercase font-semibold tracking-wider border-b border-gray-700">
                        <th class="px-6 py-4">Remitente</th>
                        <th class="px-6 py-4">Asunto</th>
                        <th class="px-6 py-4">Mensaje</th>
                        <th class="px-6 py-4">Fecha</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800 text-sm">
                    @forelse($messages as $msg)
                    <tr class="group hover:bg-white/5 transition-colors duration-200 {{ !$msg->read ? 'bg-barber-gold/5' : '' }}">
                        
                        <td class="px-6 py-4">
                            <div class="font-bold text-white text-base">{{ $msg->name }}</div>
                            <a href="mailto:{{ $msg->email }}" class="text-xs text-barber-gold hover:underline flex items-center gap-1 mt-1">
                                <i class="bi bi-envelope"></i> {{ $msg->email }}
                            </a>
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-gray-300 font-medium">{{ $msg->subject }}</span>
                        </td>

                        <td class="px-6 py-4">
                            <p class="text-gray-500 text-xs line-clamp-2 max-w-[300px]" title="{{ $msg->body }}">
                                {{ Str::limit($msg->body, 60) }}
                            </p>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-gray-400 text-xs">
                                <i class="bi bi-calendar3 mr-1"></i> {{ $msg->created_at->format('d/m/Y') }}
                            </div>
                            <div class="text-gray-600 text-[10px] mt-1 ml-4">
                                {{ $msg->created_at->diffForHumans() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 text-center">
                            @if($msg->read)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-700 text-gray-400 border border-gray-600">
                                    Leído
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20 animate-pulse">
                                    <i class="bi bi-circle-fill text-[6px] mr-1"></i> Nuevo
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <form action="{{ route('admin.messages.toggle', $msg->id) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-2 rounded-lg transition-colors {{ $msg->read ? 'text-gray-500 hover:text-yellow-500 hover:bg-yellow-500/10' : 'text-green-400 hover:text-green-300 hover:bg-green-500/20' }}" 
                                        title="{{ $msg->read ? 'Marcar como No Leído' : 'Marcar como Leído' }}">
                                        <i class="bi bi-envelope{{ $msg->read ? '' : '-open' }} text-lg"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este mensaje permanentemente?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-red-500 hover:text-white hover:bg-red-900/30 transition-colors" title="Eliminar">
                                        <i class="bi bi-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-gray-500">
                            <i class="bi bi-inbox text-5xl mb-3 block opacity-20"></i>
                            <p>La bandeja de entrada está vacía.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-gray-700 bg-black/20">
            {{ $messages->links() }}
        </div>
    </div>
</div>
@endsection