@extends('layouts.admin')

@section('title', 'Editar Servicio')
@section('header-title', 'Editar Servicio')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        
        <div class="p-6 border-b border-gray-800 bg-black/20">
            <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-pencil-square text-barber-gold mr-2"></i> Editando: {{ $service->name }}
            </h3>
        </div>

        <div class="p-8">
            <form method="POST" action="{{ route('admin.services.update', $service->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nombre del Servicio</label>
                    <input type="text" name="name" id="name" value="{{ $service->name }}" required
                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Descripción</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3">{{ $service->description }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-300 mb-2">Precio ($)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">$</span>
                            </div>
                            <input type="number" name="price" id="price" step="0.01" value="{{ $service->price }}" required
                                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold pl-7 p-3">
                        </div>
                    </div>

                    <div>
                        <label for="duration_min" class="block text-sm font-medium text-gray-300 mb-2">Duración (minutos)</label>
                        <div class="relative">
                            <input type="number" name="duration_min" id="duration_min" value="{{ $service->duration_min }}" required
                                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-sm text-gray-500">
                                min
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Imagen del Servicio</label>
                    
                    <div class="flex items-start gap-4">
                        <div class="flex-1">
                            <input type="file" name="image" id="image" accept="image/*"
                                class="block w-full text-sm text-gray-400
                                file:mr-4 file:py-2.5 file:px-4
                                file:rounded-full file:border-0
                                file:text-xs file:font-semibold
                                file:bg-barber-gold/10 file:text-barber-gold
                                hover:file:bg-barber-gold/20 cursor-pointer
                                bg-barber-dark rounded-lg border border-gray-700 mb-1">
                            <p class="text-xs text-gray-500">Deja vacío si quieres mantener la imagen actual.</p>
                        </div>

                        @if($service->image)
                            <div class="flex flex-col items-center">
                                <p class="text-xs text-gray-500 mb-1">Actual:</p>
                                <div class="h-16 w-16 rounded-lg border border-gray-700 overflow-hidden">
                                    <img src="{{ asset('storage/' . $service->image) }}" alt="Imagen actual" class="w-full h-full object-cover">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center bg-barber-dark p-3 rounded-lg border border-gray-700">
                    <input type="hidden" name="activo" value="0">
                    <input type="checkbox" name="activo" value="1" id="activo" {{ ($service->active || $service->activo) ? 'checked' : '' }}
                        class="rounded border-gray-600 bg-gray-800 text-barber-gold focus:ring-offset-gray-900 focus:ring-barber-gold h-5 w-5">
                    <label for="activo" class="ml-3 text-sm text-white font-medium select-none cursor-pointer">Servicio Activo (Visible para clientes)</label>
                </div>

                <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-800 mt-6">
                    <a href="{{ route('admin.services.index') }}" class="text-gray-400 hover:text-white text-sm font-medium transition-colors px-4 py-2">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-barber hover:bg-barber-hover text-white font-bold py-3 px-6 rounded-lg shadow-lg shadow-barber/20 transition-all duration-200 transform hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="bi bi-check-lg"></i> Actualizar Servicio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection